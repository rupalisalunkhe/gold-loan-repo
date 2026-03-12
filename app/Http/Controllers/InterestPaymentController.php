<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\InterestPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
class InterestPaymentController extends Controller
{
    public function index(Request $request)
    {
        $customers = \App\Models\Customer::orderBy('name')->get();
        // Disbursed loans for filter only
        $loans = Loan::where('status', 'disbursed')->get();
            
        $query = InterestPayment::with(['loan.customer', 'loan.interestPayments'])->latest();

        if ($request->filled('customer_id')) {
            $query->whereHas('loan', function($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            });
        }

        if ($request->filled('loan_id')) {
            $query->where('loan_id', $request->loan_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('payment_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('payment_date', '<=', $request->end_date);
        }

        $recentPayments = $query->paginate(20)->withQueryString();
            
        return view('loans.interest_payment.index', compact('recentPayments', 'customers', 'loans'));
    }

    public function selectLoan()
    {
        $loans = Loan::with('customer')
            ->where('status', 'disbursed')
            ->get();
            
        return view('loans.interest_payment.select', compact('loans'));
    }

    public function create(Loan $loan)
    {
        $loan->load(['customer', 'branch']);

        /* ---------------------------------
        | 1. Last Interest Payment Date
        ----------------------------------*/
        $lastPayment = $loan->interestPayments()
            ->latest('payment_date')
            ->first();

        $startDate = Carbon::parse($loan->loan_date)->startOfDay();

        $paymentDateStr = request('payment_date', now()->format('Y-m-d'));
        $today = Carbon::parse($paymentDateStr)->startOfDay();

        /* ---------------------------------
        | 2. Total Days Since Start
        ----------------------------------*/
        $totalDaysDue = $startDate->diffInDays($today);

        /* ---------------------------------
        | 3. Total Days Already Paid
        ----------------------------------*/
        $totalDaysPaid = (int) $loan->interestPayments()->sum('days_paid');

        /* ---------------------------------
        | 4. Pending Days (VERY IMPORTANT)
        ----------------------------------*/
        $pendingDays = max($totalDaysDue - $totalDaysPaid, 0);

        /* ---------------------------------
        | 5. Fetch Scheme & Slabs
        ----------------------------------*/
        $scheme = \App\Models\GoldLoanScheme::where('scheme_name', $loan->scheme)->first();
        $slabs  = $scheme
            ? $scheme->interestSlabs()->orderBy('days_from')->get()
            : collect();

        $interestRatePM = $loan->interest_rate; // % per month
        $penaltyRatePA  = 0;                    // % per annum
        $graceDays      = 0;

        foreach ($slabs as $slab) {
            if (
                $totalDaysDue >= $slab->days_from &&
                ($slab->days_to == 0 || $totalDaysDue <= $slab->days_to)
            ) {
                $interestRatePM = $slab->interest_pm;
                $penaltyRatePA  = $slab->penalty_percent;
                $graceDays      = $slab->days_from - 1; // usually 30
                break;
            }
        }

        /* ---------------------------------
        | 6. If Nothing Pending → Stop
        ----------------------------------*/
        if ($pendingDays <= 0 && $loan->loan_amount > 0) {
            return redirect()
                ->route('admin.loans.interest_payment.index')
                ->with('error', 'Interest is already paid up to date.');
        }

        if ($loan->loan_amount <= 0) {
            return redirect()
                ->route('admin.loans.interest_payment.index')
                ->with('error', 'Loan already closed.');
        }

        /* ---------------------------------
        | 7. Base Interest (Pending Days)
        | Formula: P × R × Days / 30
        ----------------------------------*/
        $dailyInterestRate = $interestRatePM / 30;

        $baseInterest = round(
            ($loan->loan_amount * $dailyInterestRate * $pendingDays) / 100,
            2
        );

        /* ---------------------------------
        | 8. Penalty Calculation
        | Only overdue pending days
        ----------------------------------*/
        $penaltyDays   = 0;
        $penaltyAmount = 0;

        if ($penaltyRatePA > 0 && $totalDaysDue > $graceDays) {
            $overdueTotalDays = max($totalDaysDue - $graceDays, 0);
            $penaltyDays = max($overdueTotalDays - $totalDaysPaid, 0);

            if ($penaltyDays > 0) {
                $penaltyDailyRate = $penaltyRatePA / 365;

                $penaltyAmount = round(
                    ($loan->loan_amount * $penaltyDailyRate * $penaltyDays) / 100,
                    2
                );
            }
        }

        /* ---------------------------------
        | 9. Total Interest Payable
        ----------------------------------*/
        $estimatedInterest = round($baseInterest + $penaltyAmount, 2);

        /* ---------------------------------
        | 10. Send to View
        ----------------------------------*/
        return view('loans.interest_payment.create', compact(
            'loan',
            'lastPayment',
            'totalDaysDue',
            'totalDaysPaid',
            'pendingDays',
            'interestRatePM',
            'penaltyRatePA',
            'graceDays',
            'baseInterest',
            'penaltyDays',
            'penaltyAmount',
            'estimatedInterest',
            'paymentDateStr'
        ));
    }


    public function store(Request $request, Loan $loan)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'payment_mode' => 'nullable|string',
            'interest_amount' => 'required|numeric|min:0',
            'pre_closing_amount' => 'nullable|numeric|min:0',
            'principal_paid_amount' => 'nullable|numeric|min:0',
            'renewal_amount' => 'nullable|numeric|min:0',
            'waiver_amount' => 'nullable|numeric|min:0',
            'total_amount_paid' => 'required|numeric|min:0',
            'net_amount_paid' => 'required|numeric|min:0',
            'pending_interest_amount' => 'nullable|numeric|min:0',
            'bank_name' => 'nullable|string',
            'transaction_ref' => 'nullable|string',
            'days_paid' => 'required|integer|min:0',
            'total_days_due' => 'required|integer|min:0',
            'remarks' => 'nullable|string',
            'attachment' => 'nullable|file|max:5120',
            'payment_cash' => 'nullable|numeric|min:0',
            'payment_bank' => 'nullable|numeric|min:0',
            'payment_others' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($request, $loan) {
            // Generate Receipt Number: IR-00XXXX
            $count = InterestPayment::count() + 1;
            $receiptNo = 'IR-' . str_pad($count, 6, '0', STR_PAD_LEFT);

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('interest_attachments', 'public');
            }

            $remainingPrincipal = $loan->loan_amount - ($request->principal_paid_amount ?? 0);
            $transactionType = ($request->pre_closing_amount > 0 || $remainingPrincipal <= 0) ? 'closing' : 'interest';

            $paymentMode = $request->payment_mode;
            if (!$paymentMode) {
                if (($request->payment_cash > 0) && ($request->payment_bank > 0)) {
                    $paymentMode = 'Split';
                } elseif ($request->payment_bank > 0) {
                    $paymentMode = 'Bank';
                } elseif ($request->payment_others > 0) {
                    $paymentMode = 'Other';
                } else {
                    $paymentMode = 'Cash';
                }
            }

            $payment = InterestPayment::create([
                'loan_id' => $loan->id,
                'transaction_type' => $transactionType,
                'receipt_no' => $receiptNo,
                'payment_date' => $request->payment_date,
                'payment_mode' => $paymentMode,
                'interest_amount' => $request->interest_amount,
                'penalty_amount' => $request->penalty_amount ?? 0,
                'pre_closing_amount' => $request->pre_closing_amount ?? 0,
                'principal_paid_amount' => $request->principal_paid_amount ?? 0,
                'renewal_amount' => $request->renewal_amount ?? 0,
                'waiver_amount' => $request->waiver_amount ?? 0,
                'total_amount_paid' => $request->total_amount_paid,
                'net_amount_paid' => $request->net_amount_paid,
                'pending_interest_amount' => $request->pending_interest_amount ?? 0,
                'bank_name' => $request->bank_name,
                'transaction_ref' => $request->transaction_ref,
                'days_paid' => $request->days_paid,
                'total_days_due' => $request->total_days_due,
                'remaining_principal' => $remainingPrincipal,
                'remarks' => $request->remarks,
                'created_by_user_id' => Auth::id(),
                'attachment' => $attachmentPath,
                'payment_cash' => $request->payment_cash ?? 0,
                'payment_bank' => $request->payment_bank ?? 0,
                'payment_others' => $request->payment_others ?? 0,
            ]);

            // Update Loan table principal if paid
            if ($request->principal_paid_amount > 0) {
                $loan->decrement('loan_amount', $request->principal_paid_amount);
            }

            // Check for Loan Closure
            if ($loan->loan_amount <= 0) {
                $loan->update([
                    'status' => 'closed',
                    'closed_date' => $request->payment_date,
                    'closed_at' => now(), // Ensure you have this column or just rely on updated_at
                ]);
                
                // Release the Gold Packet
                $loan->goldPacket->update(['status' => 'released']);
            }

            return redirect()->route('admin.loans.interest_payment.index')
                ->with('success', 'Payment recorded successfully. Receipt No: ' . $receiptNo);
        });
    }

    public function printReceipt(InterestPayment $payment)
    {
        $payment->load(['loan.customer', 'loan.branch', 'loan.goldPacket']);
        
        // Check if this payment closed the loan (remaining principal is 0)
        // Or if it was a "closing" payment. 
        // We can infer it if remaining_principal on the payment record is 0 (assuming full closure).
        
        if ($payment->transaction_type === 'closing') {
             // Load Closing Receipt
             // Get Gold Items for the receipt
             $items = json_decode($payment->loan->goldPacket->description, true) ?? [];
             $pdf = Pdf::loadView('pdf.closing_receipt', compact('payment', 'items'));
             return $pdf->stream('closing_receipt_' . $payment->receipt_no . '.pdf');
        }

        $pdf = Pdf::loadView('pdf.interest_receipt', compact('payment'));
        return $pdf->stream('interest_receipt_' . $payment->receipt_no . '.pdf');
    }
}
