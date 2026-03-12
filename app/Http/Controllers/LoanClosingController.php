<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Customer;
use App\Models\InterestPayment;
use App\Models\GoldPacket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\DataTables;

class LoanClosingController extends Controller
{
    /**
     * Display a listing of disbursed loans for closing.
     */
    public function index()
    {
        $customers = Customer::select('id', 'name', 'kyc_id')->orderBy('name')->get();
        return view('loan_closing.index', compact('customers'));
    }

    public function selectLoan()
    {
        $loans = Loan::with('customer')
            ->where('status', 'disbursed')
            ->get();
            
        return view('loan_closing.select', compact('loans'));
    }

    /**
     * DataTables for the closing list.
     */
    public function datatable(Request $request)
    {
        // Fetch disbursed and closed loans
        $loans = Loan::with(['customer', 'goldPacket', 'branch'])
            ->whereIn('status', ['disbursed', 'closed']) // Show both active and closed loans here
            ->select([
                'id', 'application_no', 'loan_no', 'customer_id', 'gold_packet_id',
                'loan_amount', 'status', 'application_date', 'loan_date', 'branch_id'
            ])
            ->when($request->customer_id, function ($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            })
            ->when($request->start_date, function ($q) use ($request) {
                $q->whereDate('loan_date', '>=', $request->start_date);
            })
            ->when($request->end_date, function ($q) use ($request) {
                $q->whereDate('loan_date', '<=', $request->end_date);
            })
            ->latest('loan_date');

        return DataTables::of($loans)
            ->addIndexColumn()
            ->editColumn('loan_no', function ($row) {
                 return '<strong>' . $row->loan_no . '</strong><br>' .
                        '<small class="text-muted">' . $row->application_no . '</small>';
            })
            ->addColumn('customer_details', function ($row) {
                return $row->customer ? $row->customer->name . ' (' . $row->customer->kyc_id . ')' : '-';
            })
            ->editColumn('loan_amount', function ($row) {
                return '₹' . number_format($row->loan_amount);
            })
            ->editColumn('loan_date', function ($row) {
                return $row->loan_date ? $row->loan_date->format('d-m-Y') : '-';
            })
            ->addColumn('status_badge', function ($row) {
                $color = $row->status === 'disbursed' ? 'success' : 'dark';
                return '<span class="badge bg-' . $color . '">' . ucfirst($row->status) . '</span>';
            })
             ->addColumn('action', function ($row) {
                if ($row->status === 'disbursed') {
                    $closeUrl = route('admin.loan-closing.create', $row->id);
                    return '<a href="' . $closeUrl . '" class="btn btn-sm btn-danger">
                                <i class="fa fa-times-circle"></i> Close Loan
                            </a>';
                } else {
                    // Fetch the latest interaction for receipt? Or link to loan show?
                    // The print receipt in this controller takes InterestPayment, not Loan.
                    // But we can link to the closing receipt route if we find the payment.
                    $payment = \App\Models\InterestPayment::where('loan_id', $row->id)
                        ->where('transaction_type', 'closing')
                        ->latest()
                        ->first();
                    
                    if ($payment) {
                        $closeUrl = route('admin.loan-closing.print-receipt', $payment->id);
                        return '<a href="' . $closeUrl . '" class="btn btn-sm btn-dark" target="_blank">
                                    <i class="fa fa-file-pdf"></i> Receipt
                                </a>';
                    }
                    return '-';
                }
            })
            ->rawColumns(['loan_no', 'status_badge', 'action'])
            ->make(true);
    }

    /**
     * Show the form for closing a specific loan.
     */
    public function create(Loan $loan)
    {
        if ($loan->status !== 'disbursed') {
            return redirect()->route('admin.loan-closing.index')
                ->with('error', 'Only active disbursed loans can be closed.');
        }

        $loan->load(['customer', 'goldPacket.photos', 'interestPayments']);

        $paymentDateStr = request('payment_date', now()->format('Y-m-d'));
        $closingDate = \Carbon\Carbon::parse($paymentDateStr)->startOfDay();

        $lastPayment = $loan->interestPayments()->latest('payment_date')->first();
        $startDate = \Carbon\Carbon::parse($loan->loan_date)->startOfDay();

        $totalDaysDue = $startDate->diffInDays($closingDate);
        $totalDaysPaid = (int) $loan->interestPayments()->sum('days_paid');
        $pendingDays = max($totalDaysDue - $totalDaysPaid, 0);

        $scheme = \App\Models\GoldLoanScheme::where('scheme_name', $loan->scheme)->first();
        $slabs = $scheme ? $scheme->interestSlabs()->orderBy('days_from')->get() : collect();

        $interestRatePM = $loan->interest_rate;
        $penaltyPercent = 0;
        $graceDays = 0;

        foreach ($slabs as $slab) {
            if ($totalDaysDue >= $slab->days_from && ($slab->days_to == 0 || $totalDaysDue <= $slab->days_to)) {
                $interestRatePM = $slab->interest_pm;
                $penaltyPercent = $slab->penalty_percent;
                $graceDays = $slab->days_from - 1;
                break;
            }
        }

        $dailyInterestRate = $interestRatePM / 30;
        $interestAmount = round(($loan->loan_amount * $dailyInterestRate * $pendingDays) / 100, 2);

        $penaltyDays = 0;
        $penaltyAmount = 0;

        if ($penaltyPercent > 0 && $totalDaysDue > $graceDays) {
            $overdueTotalDays = max($totalDaysDue - $graceDays, 0);
            $penaltyDays = max($overdueTotalDays - $totalDaysPaid, 0);

            if ($penaltyDays > 0) {
                // In interest calculation, interest was calculated on % PA or % PM? Original LoanClosingController said: $penaltyDailyRate = $penaltyPercent / 30; Let's use InterestPayment logic: $penaltyPercent / 365
                // Wait, Interest payment has PA. Let's use InterestPayment mechanism:
                $penaltyDailyRate = $penaltyPercent / 365;
                $penaltyAmount = round(($loan->loan_amount * $penaltyDailyRate * $penaltyDays) / 100, 2);
            }
        }

        $totalPayable = $loan->loan_amount + $interestAmount + $penaltyAmount;

        return view('loan_closing.create', compact(
            'loan', 'lastPayment', 'paymentDateStr', 
            'totalDaysDue', 'totalDaysPaid', 'pendingDays',
            'interestAmount', 'penaltyAmount', 'penaltyPercent', 
            'interestRatePM', 'totalPayable', 'scheme'
        ));
    }

    /**
     * Store the closing transaction.
     */
    public function store(Request $request, Loan $loan)
    {
        $request->validate([
            'payment_date' => 'required|date',
            //'payment_mode' => 'required|in:Cash,Bank,Renewal', // Removed single mode validation
            'interest_amount' => 'required|numeric|min:0',
            'penalty_amount' => 'required|numeric|min:0',
            'principal_amount' => 'required|numeric|min:0', // Should match loan_amount
            'waiver_amount' => 'nullable|numeric|min:0',
            'total_paid' => 'required|numeric|min:0',
            'payment_cash' => 'nullable|numeric|min:0',
            'payment_bank' => 'nullable|numeric|min:0',
            'payment_others' => 'nullable|numeric|min:0',
            'bank_name' => 'nullable|required_if:payment_bank,gt:0|string', // Required if payment_bank > 0
            'transaction_ref' => 'nullable|string',
            'remarks' => 'nullable|string',
            'customer_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'customer_photo_captured' => 'nullable|string',
            'gold_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gold_photo_captured' => 'nullable|string',
        ]);

        // Validate Split Sum
        $cash = $request->payment_cash ?? 0;
        $bank = $request->payment_bank ?? 0;
        $others = $request->payment_others ?? 0;
        $splitSum = $cash + $bank + $others;
        
        // Allow tiny float difference
        if (abs($splitSum - $request->total_paid) > 1) {
             return back()->withInput()->with('error', 'Payment split (Cash+Bank+Other) does not match Total Paid amount.');
        }

        // Determine Payment Mode
        $paymentMode = 'Cash';
        $types = [];
        if ($cash > 0) $types[] = 'Cash';
        if ($bank > 0) $types[] = 'Bank';
        if ($others > 0) $types[] = 'Transfer';
        
        if (count($types) === 1) {
            $paymentMode = $types[0];
        } elseif (count($types) > 1) {
            $paymentMode = 'Multiple'; 
        } else {
            // If all 0 (e.g. 100% waiver?), default to Cash
            $paymentMode = 'Cash';
        }

        return DB::transaction(function () use ($request, $loan, $paymentMode, $cash, $bank, $others) {
            
            // 1. Create Closing Interest Payment Record
            
            $count = InterestPayment::count() + 1;
            $receiptNo = 'CLR-' . str_pad($count, 6, '0', STR_PAD_LEFT); // CLR for Closing Receipt
            
            $payment = InterestPayment::create([
                'loan_id' => $loan->id,
                'transaction_type' => 'closing',
                'receipt_no' => $receiptNo,
                'payment_date' => $request->payment_date,
                'payment_mode' => $paymentMode,
                'payment_cash' => $cash,
                'payment_bank' => $bank,
                'payment_others' => $others,
                'interest_amount' => $request->interest_amount,
                'penalty_amount' => $request->penalty_amount,
                'principal_paid_amount' => $request->principal_amount,
                'waiver_amount' => $request->waiver_amount ?? 0,
                'total_amount_paid' => $request->total_paid,
                'net_amount_paid' => $request->total_paid, 
                'remarks' => $request->remarks . ($paymentMode === 'Renewal' ? ' (Loan Renewed)' : ''),
                'created_by_user_id' => Auth::id(),
                'remaining_principal' => 0, // Closing
                'pre_closing_amount' => 0, 
                'days_paid' => $request->days_paid ?? 0,
                'total_days_due' => $request->total_days_due ?? 0,
                'bank_name' => $request->bank_name,
                'transaction_ref' => $request->transaction_ref,
            ]);

            // Save Customer Photo at Closing
            if ($request->hasFile('customer_photo')) {
                $path = $request->file('customer_photo')->store('closing/photos', 'public');
                $payment->update(['customer_photo_at_closing' => $path]);
            } elseif ($request->filled('customer_photo_captured')) {
                $path = $this->saveCapturedImage($request->customer_photo_captured, 'customer_closing_');
                $payment->update(['customer_photo_at_closing' => $path]);
            }

            // Save Gold Photo at Closing
            if ($request->hasFile('gold_photo')) {
                $path = $request->file('gold_photo')->store('closing/photos', 'public');
                $payment->update(['gold_photo_at_closing' => $path]);
            } elseif ($request->filled('gold_photo_captured')) {
                $path = $this->saveCapturedImage($request->gold_photo_captured, 'gold_closing_');
                $payment->update(['gold_photo_at_closing' => $path]);
            }

            // 2. Update Loan Status
            $loan->update([
                'status' => 'closed',
                'closed_date' => $request->payment_date,
                'closed_at' => now(),
                'loan_amount' => 0, // Principal cleared
            ]);

            // 3. Release Gold Packet
            $loan->goldPacket->update(['status' => 'released']);

            // 4. Redirect to index with success message
            return redirect()->route('admin.loan-closing.index')->with('success', 'Loan Closed Successfully.');
        });
    }

    public function printReceipt(InterestPayment $payment)
    {
        $payment->load(['loan.customer', 'loan.branch', 'loan.goldPacket']);
        $items = json_decode($payment->loan->goldPacket->description, true) ?? [];
        
        $pdf = Pdf::loadView('pdf.closing_receipt', compact('payment', 'items'));
        return $pdf->stream('closing_receipt_' . $payment->receipt_no . '.pdf');
    }

    /**
     * Helper to save captured base64 image
     */
    private function saveCapturedImage($base64Data, $prefix)
    {
        $imageData = str_replace('data:image/png;base64,', '', $base64Data);
        $imageData = str_replace(' ', '+', $imageData);
        $imageBinary = base64_decode($imageData);
        
        $fileName = $prefix . time() . '_' . uniqid() . '.png';
        $path = 'closing/photos/' . $fileName;
        Storage::disk('public')->put($path, $imageBinary);
        
        return $path;
    }
}
