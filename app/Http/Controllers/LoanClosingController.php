<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Customer;
use App\Models\InterestPayment;
use App\Models\GoldPacket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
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

    /**
     * DataTables for the closing list.
     */
    public function datatable(Request $request)
    {
        // Only fetch disbursed loans
        $loans = Loan::with(['customer', 'goldPacket', 'branch'])
            ->where('status', 'disbursed') // Only disbursed loans can be closed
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
             ->addColumn('action', function ($row) {
                $closeUrl = route('admin.loan-closing.create', $row->id);
                return '<a href="' . $closeUrl . '" class="btn btn-sm btn-danger">
                            <i class="fa fa-times-circle"></i> Close Loan
                        </a>';
            })
            ->rawColumns(['loan_no', 'action'])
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

        $loan->load(['customer', 'goldPacket', 'interestPayments']);

        // Calculate Days Due
        $lastPayment = $loan->interestPayments()->latest('payment_date')->first();
        $startDate = $lastPayment ? $lastPayment->payment_date : $loan->loan_date;
        $today = now();
        $daysDueActual = $startDate ? $today->diffInDays($startDate) : 0;
        
        // Round Days Logic: Any partial days > 0 round up to 30 (1 month)
        // If 100 days due, paid 90, 10 remaining => charge 30 days.
        // Formula: ceil(days / 30) * 30
        // BUT, usually we care about the "current unpaid block".
        // If I am at day 35. I pay for 60 days.
        // If I am at day 10. I pay for 30 days.
        $chargedDays = ceil($daysDueActual / 30) * 30;
        
        // Scheme Logic for Rate
        $scheme = \App\Models\GoldLoanScheme::where('scheme_name', $loan->scheme)->first();
        $slabs = $scheme ? $scheme->interestSlabs()->orderBy('days_from')->get() : collect();

        $applicableRate = $loan->interest_rate;
        $penaltyPercent = 0;
        
        // Check penalty based on TOTAL LOAN DURATION (or days since start)? 
        // User scenario: "if user pending interest is of 100 days... paid 90... due 10... add penalty for next month"
        // This implies penalty is triggered by the "Total Due Days" or "Current Age".
        // We will stick to Total Age for identifying appropriate Slab/Rate.
        $totalDaysSinceLoan = now()->diffInDays($loan->loan_date);

        foreach($slabs as $slab) {
             if ($totalDaysSinceLoan >= $slab->days_from && ($slab->days_to == 0 || $totalDaysSinceLoan <= $slab->days_to)) {
                if ($slab->interest_pm > 0) {
                    $applicableRate = $slab->interest_pm;
                }
                $penaltyPercent = $slab->penalty_percent;
                break;
            }
        }

        // Interest Calculation on CHARGED DAYS
        // (Principal * Rate * ChargedDays) / (100 * 30)
        $dailyRate = ($applicableRate) / 30;
        $interestAmount = round(($loan->loan_amount * $dailyRate * $chargedDays) / 100);

        // Penalty Calculation
        // Rule: "for 10 days add penalty for next month". 
        // Interpreted as: Apply penalty on the Full Charged Duration (next month included).
        $penaltyAmount = 0;
        if ($penaltyPercent > 0) {
             $penaltyDailyRate = $penaltyPercent / 30;
             $penaltyAmount = round(($loan->loan_amount * $penaltyDailyRate * $chargedDays) / 100);
        }

        $totalPayable = $loan->loan_amount + $interestAmount + $penaltyAmount;

        return view('loan_closing.create', compact(
            'loan', 'daysDueActual', 'chargedDays', 'interestAmount', 'penaltyAmount', 
            'penaltyPercent', 'applicableRate', 'totalPayable', 'lastPayment'
        ));
    }

    /**
     * Store the closing transaction.
     */
    public function store(Request $request, Loan $loan)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'payment_mode' => 'required|in:Cash,Bank,Renewal', // Added Renewal
            'interest_amount' => 'required|numeric|min:0',
            'penalty_amount' => 'required|numeric|min:0',
            'principal_amount' => 'required|numeric|min:0', // Should match loan_amount
            'waiver_amount' => 'nullable|numeric|min:0',
            'total_paid' => 'required|numeric|min:0',
            'bank_name' => 'nullable|required_if:payment_mode,Bank|string',
            'transaction_ref' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $loan) {
            
            // 1. Create Closing Interest Payment Record
            // Even for Renewal, we theoretically "close" this loan.
            
            $count = InterestPayment::count() + 1;
            $receiptNo = 'CLR-' . str_pad($count, 6, '0', STR_PAD_LEFT); // CLR for Closing Receipt
            
            $payment = InterestPayment::create([
                'loan_id' => $loan->id,
                'receipt_no' => $receiptNo,
                'payment_date' => $request->payment_date,
                'payment_mode' => $request->payment_mode === 'Renewal' ? 'Transfer' : $request->payment_mode, // Mark as Transfer if Renewal? Or 'Renewal'?
                // Let's stick to 'Renewal' if user wants to see it, or 'Transfer'. 
                // Image shows "Payment Mode: BANK".
                // We'll use the request value for flexibility.
                'interest_amount' => $request->interest_amount,
                'penalty_amount' => $request->penalty_amount,
                'principal_paid_amount' => $request->principal_amount,
                'waiver_amount' => $request->waiver_amount ?? 0,
                'total_amount_paid' => $request->total_paid,
                'net_amount_paid' => $request->total_paid, // Assuming net = total for now
                'remarks' => $request->remarks . ($request->payment_mode === 'Renewal' ? ' (Loan Renewed)' : ''),
                'created_by_user_id' => Auth::id(),
                'remaining_principal' => 0, // Closing
                'pre_closing_amount' => 0, // Charges could be added here if needed
                'days_paid' => $request->days_due ?? 0,
                'total_days_due' => $request->days_due ?? 0,
            ]);

            // 2. Update Loan Status
            $loan->update([
                'status' => 'closed',
                'closed_at' => now(),
                'loan_amount' => 0, // Principal cleared
            ]);

            // 3. Release Gold Packet
            // If Renewal, maybe we keep it 'in_office' or 'pledged' for new loan?
            // "means if user wants topup then close first and create another loan"
            // Usually, physical packet changes or just ID ref changes. 
            // We will set to 'released' here, and if Renewal, new loan creation will pick it up or create new.
            // Actually, if we want to "copy" details, we might need to NOT release it fully if we want to re-use?
            // Safer: Release it. New loan will create NEW packet with same items (pre-filled).
            $loan->goldPacket->update(['status' => 'released']);

            // 4. Handle Renewal Redirect
            if ($request->payment_mode === 'Renewal') {
                return redirect()->route('admin.loans.create', [
                    'renew_customer_id' => $loan->customer_id,
                    'renew_old_loan_no' => $loan->loan_no, 
                    // We could implement pre-fill logic in LoanController::create using these params
                ])->with('success', 'Previous Loan Closed. Please create the new Renewal Loan.');
            }

            // 5. Normal Close - Redirect to print receipt
            return redirect()->route('admin.loan-closing.print-receipt', $payment->id);
        });
    }

    public function printReceipt(InterestPayment $payment)
    {
        $payment->load(['loan.customer', 'loan.branch', 'loan.goldPacket']);
        $items = json_decode($payment->loan->goldPacket->description, true) ?? [];
        
        $pdf = Pdf::loadView('pdf.closing_receipt', compact('payment', 'items'));
        return $pdf->stream('closing_receipt_' . $payment->receipt_no . '.pdf');
    }
}
