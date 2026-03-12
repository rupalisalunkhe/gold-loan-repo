<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ExternalLoan;
use App\Models\Loan;
use App\Models\InterestPayment;
use App\Models\LoanClosing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    /* -------------------------------------------------------------------------- */
    /*                               1. KYC REPORTS                               */
    /* -------------------------------------------------------------------------- */
    public function kycReports(Request $request)
    {
        $query = Customer::query();

        // Filters
        if ($request->filled('start_date')) {
            $query->whereDate('kyc_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('kyc_date', '<=', $request->end_date);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('customer_id', 'like', "%{$search}%")
                  ->orWhere('kyc_id', 'like', "%{$search}%")
                  ->orWhere('mobile_number', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->get();

        if ($request->has('export')) {
            return $this->exportKycToExcel($customers);
        }

        return view('reports.kyc_reports', compact('customers'));
    }

    /* -------------------------------------------------------------------------- */
    /*                               2. LOAN REPORTS                              */
    /* -------------------------------------------------------------------------- */
    public function loans(Request $request)
    {
        $query = Loan::with(['customer', 'goldPacket', 'branch', 'employee']);

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('loan_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('loan_date', '<=', $request->end_date);
        }

        $loans = $query->latest('loan_date')->get();

        if ($request->has('export')) {
            return $this->exportLoansToExcel($loans);
        }

        $customers = Customer::orderBy('name')->get();
        return view('reports.loans', compact('loans', 'customers'));
    }

    /* -------------------------------------------------------------------------- */
    /*                             3. INTEREST REPORTS                            */
    /* -------------------------------------------------------------------------- */
    public function interestReports(Request $request)
    {
        $query = InterestPayment::with(['loan.customer', 'loan.branch', 'loan.employee']);

        if ($request->filled('customer_id')) {
            $query->whereHas('loan', function($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            });
        }
        if ($request->filled('start_date')) {
            $query->whereDate('payment_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('payment_date', '<=', $request->end_date);
        }
        if ($request->filled('payment_mode')) {
            $query->where('payment_mode', $request->payment_mode);
        }

        $payments = $query->latest('payment_date')->get();

        if ($request->has('export')) {
            return $this->exportInterestToExcel($payments);
        }

        $customers = Customer::orderBy('name')->get();
        return view('reports.interest_reports', compact('payments', 'customers'));
    }

    /* -------------------------------------------------------------------------- */
    /*                            4. CLOSING REPORTS                              */
    /* -------------------------------------------------------------------------- */
    public function closingReports(Request $request)
    {
        $query = InterestPayment::with(['loan.customer', 'loan.goldPacket', 'loan.branch', 'loan.employee'])
            ->where(function($q) {
                $q->whereIn('transaction_type', ['closing', 'closeing'])
                  ->orWhere('pre_closing_amount', '>', 0);
            });

        if ($request->filled('customer_id')) {
            $query->whereHas('loan', function($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            });
        }
        if ($request->filled('start_date')) {
            $query->whereDate('payment_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('payment_date', '<=', $request->end_date);
        }

        $closings = $query->latest('payment_date')->get();

        if ($request->has('export')) {
            return $this->exportClosingsToExcel($closings);
        }

        $customers = Customer::orderBy('name')->get();
        return view('reports.closing_reports', compact('closings', 'customers'));
    }

    /* -------------------------------------------------------------------------- */
    /*                           5. EXTERNAL REPORTS                              */
    /* -------------------------------------------------------------------------- */
    public function externalLoans(Request $request)
    {
        $query = ExternalLoan::with(['packets.loan.customer', 'packets.loan.employee', 'interestPayments']);

        if ($request->filled('start_date')) {
            $query->whereDate('loan_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('loan_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->latest('loan_date')->get();

        if ($request->has('export')) {
            return $this->exportExternalLoansToExcel($loans);
        }

        return view('reports.external_loans', compact('loans'));
    }

    /* -------------------------------------------------------------------------- */
    /*                      6. DAILY TRANSACTION REPORT                           */
    /* -------------------------------------------------------------------------- */
    public function dailyTransactions(Request $request)
    {
        $date = $request->filled('date') ? $request->date : now()->format('Y-m-d');
        $transactions = $this->getUnifiedTransactions($date);

        if ($request->has('export')) {
            return $this->exportDailyTransactionsToExcel($date, $transactions);
        }

        return view('reports.daily_transactions', compact('transactions', 'date'));
    }

    private function getUnifiedTransactions($date)
    {
        // 1. Loans Disbursed
        $loans = Loan::with(['customer', 'goldPacket', 'employee', 'branch'])
            ->whereDate('loan_date', $date)
            ->where('status', '!=', 'rejected')
            ->get();

        // 2. Interest Payments & Closings
        $payments = InterestPayment::with(['loan.customer', 'loan.goldPacket'])
            ->whereDate('payment_date', $date)
            ->get();

        $transactions = collect();

        // Add Loans
        foreach ($loans as $loan) {
            $transactions->push((object)[
                'date' => $loan->loan_date,
                'customer_name' => $loan->customer->name ?? '-',
                'remark' => 'LOAN',
                'loan_no' => $loan->loan_no,
                'kyc_id' => $loan->customer->kyc_id ?? '-',
                'interest_receipt_no' => '-',
                'closing_receipt_no' => '-',
                'loan_amount' => $loan->loan_amount,
                'top_up_amount' => 0,
                'principal_amount' => 0,
                'interest_received' => 0,
                'pending_interest' => 0,
                'penalty_amount' => 0,
                'renewal_received' => 0,
                'renewal_given' => 0,
                'notice_charge' => 0,
            ]);
        }

        // Add Interest and Closings
        foreach ($payments as $p) {
            $isClosing = $p->transaction_type === 'closing';
            
            $transactions->push((object)[
                'date' => $p->payment_date,
                'customer_name' => $p->loan->customer->name ?? '-',
                'remark' => $isClosing ? 'CLOSING' : 'INTEREST',
                'loan_no' => $p->loan->loan_no ?? '-',
                'kyc_id' => $p->loan->customer->kyc_id ?? '-',
                'interest_receipt_no' => !$isClosing ? $p->receipt_no : '-',
                'closing_receipt_no' => $isClosing ? $p->receipt_no : '-',
                'loan_amount' => 0, // In the user image, loan amount is usually for the loan disbursement
                'top_up_amount' => 0,
                'principal_amount' => $isClosing ? ($p->pre_closing_amount > 0 ? $p->pre_closing_amount : $p->principal_paid_amount) : $p->principal_paid_amount,
                'interest_received' => $p->interest_amount,
                'pending_interest' => $p->pending_interest_amount ?? 0,
                'penalty_amount' => $p->penalty_amount ?? 0,
                'renewal_received' => $p->renewal_amount ?? 0,
                'renewal_given' => 0,
                'notice_charge' => 0,
            ]);
        }

        return $transactions->sortBy('date');
    }

    /**
     * Print view for daily transactions
     */
    public function dailyTransactionsPrint(Request $request)
    {
        $date = $request->filled('date') ? $request->date : now()->format('Y-m-d');
        $loans = Loan::with(['customer', 'goldPacket', 'employee', 'branch'])
            ->whereDate('loan_date', $date)
            ->where('status', 'disbursed')
            ->get();

        $interestPayments = InterestPayment::with(['loan.customer'])
            ->whereDate('payment_date', $date)
            ->get();

        $closings = InterestPayment::with(['loan.customer', 'loan.goldPacket'])
            ->whereDate('payment_date', $date)
            ->where('transaction_type', 'closing')
            ->get();

        // Calculate OPENING BALANCES
        $cashInBefore = InterestPayment::where('payment_mode', 'cash')
            ->whereDate('payment_date', '<', $date)
            ->sum('total_amount_paid');
        $cashOutBefore = Loan::where('status', 'disbursed')
            ->whereDate('loan_date', '<', $date)
            ->sum('loan_amount');
        $cashOpeningBalance = $cashInBefore - $cashOutBefore;

        $bankInBefore = InterestPayment::whereIn('payment_mode', ['bank', 'upi', 'cheque'])
            ->whereDate('payment_date', '<', $date)
            ->sum('total_amount_paid');
        $bankOpeningBalance = $bankInBefore;

        $packetsInBefore = Loan::with('goldPacket')->where('status', 'disbursed')->whereDate('loan_date', '<', $date)->get();
        $packetsOutBefore = Loan::with('goldPacket')->where('status', 'closed')->whereDate('closed_date', '<', $date)->get();
      
        $openingPackets = $packetsInBefore->count() - $packetsOutBefore->count();
        $openingGrams = $packetsInBefore->sum(function($loan) { return $loan->goldPacket->gross_weight ?? 0; }) - 
                        $packetsOutBefore->sum(function($closing) { return $closing->goldPacket->gross_weight ?? 0; });

        $cashReceived = $interestPayments->where('payment_mode', 'cash')->sum('total_amount_paid');
        $cashGiven = $loans->sum('loan_amount');
        $cashDepositBank = 0;
        $cashWithdrawalBank = 0;
        $cashClosingBalance = $cashOpeningBalance + $cashReceived - $cashGiven - $cashDepositBank + $cashWithdrawalBank;

        $bankDeposit = $interestPayments->whereIn('payment_mode', ['bank', 'cheque'])->sum('total_amount_paid');
        $bankWithdrawal = 0;
        $bankOnlineIn = $interestPayments->where('payment_mode', 'upi')->sum('total_amount_paid');
        $bankOnlineOut = 0;
        $bankClosingBalance = $bankOpeningBalance + $bankDeposit - $bankWithdrawal + $bankOnlineIn - $bankOnlineOut;

        $receivedPackets = $loans->count();
        $receivedGrams = $loans->sum(function($loan) { return $loan->goldPacket->gross_weight ?? 0; });
        $givenPackets = $closings->count();
        $givenGrams = $closings->sum(function($closing) { return $closing->loan->goldPacket->gross_weight ?? 0; });
        $closingPackets = $openingPackets + $receivedPackets - $givenPackets;
        $closingGrams = $openingGrams + $receivedGrams - $givenGrams;

        return view('reports.daily_transactions_print', compact(
            'date',
            'cashOpeningBalance', 'cashReceived', 'cashGiven', 'cashDepositBank', 
            'cashWithdrawalBank', 'cashClosingBalance',
            'bankOpeningBalance', 'bankDeposit', 'bankWithdrawal', 'bankOnlineIn', 
            'bankOnlineOut', 'bankClosingBalance',
            'openingPackets', 'openingGrams', 'receivedPackets', 'receivedGrams',
            'givenPackets', 'givenGrams', 'closingPackets', 'closingGrams'
        ));
    }

    public function dailyReport(Request $request)
    {
        $date = $request->filled('date') ? $request->date : now()->format('Y-m-d');
        
        // Get all transactions for the selected day for the flow report
        $loans = Loan::with(['customer', 'goldPacket', 'employee', 'branch'])
            ->whereDate('loan_date', $date)
            ->where('status', 'disbursed')
            ->get();

        $interestPayments = InterestPayment::with(['loan.customer'])
            ->whereDate('payment_date', $date)
            ->get();

        $closings = InterestPayment::with(['loan.customer', 'loan.goldPacket'])
            ->whereDate('payment_date', $date)
            ->where('transaction_type', 'closing')
            ->get();

        // Get unified transactions for the DataTable
        $transactions = $this->getUnifiedTransactions($date);


        // Get settings for override
        $dailySettings = \App\Models\DailyReportSetting::where('report_date', $date)->first();

        // CASH OPENING BALANCE
        $cashInBefore = InterestPayment::where('payment_mode', 'cash')
            ->whereDate('payment_date', '<', $date)
            ->sum('total_amount_paid');
        $cashOutBefore = Loan::where('status', 'disbursed')
            ->whereDate('loan_date', '<', $date)
            ->sum('loan_amount');
        
        $calculatedCashOpeningBalance = $cashInBefore - $cashOutBefore;
        $cashOpeningBalance = ($dailySettings && $dailySettings->cash_opening_balance !== null) 
            ? $dailySettings->cash_opening_balance 
            : $calculatedCashOpeningBalance;

        // BANK OPENING BALANCE
        $bankInBefore = InterestPayment::whereIn('payment_mode', ['Bank'])
            ->whereDate('payment_date', '<', $date)
            ->sum('total_amount_paid');
        
        $calculatedBankOpeningBalance = $bankInBefore;
        $bankOpeningBalance = ($dailySettings && $dailySettings->bank_opening_balance !== null) 
            ? $dailySettings->bank_opening_balance 
            : $calculatedBankOpeningBalance;

        $customNote = $dailySettings ? $dailySettings->custom_note : null;

        // PACKET OPENING BALANCE
        $packetsInBefore = Loan::with('goldPacket')
            ->where('status', 'disbursed')
            ->whereDate('loan_date', '<', $date)
            ->get();
        $packetsOutBefore = Loan::with('goldPacket')
            ->where('status', 'closed')
            ->whereDate('closed_date', '<', $date)
            ->get();
        
        $openingPackets = $packetsInBefore->count() - $packetsOutBefore->count();
        $openingGrams = $packetsInBefore->sum(function($loan) { 
            return $loan->goldPacket->gross_weight ?? 0; 
        }) - $packetsOutBefore->sum(function($closing) { 
            return $closing->loan->goldPacket->gross_weight ?? 0; 
        });

        // TODAY'S TRANSACTIONS
        $cashReceived = $interestPayments->where('payment_mode', 'cash')->sum('total_amount_paid');
        $cashGiven = $loans->sum('loan_amount');
        $cashDepositBank = 0;
        $cashWithdrawalBank = 0;
        $cashClosingBalance = $cashOpeningBalance + $cashReceived - $cashGiven - $cashDepositBank + $cashWithdrawalBank;

        $bankDeposit = $interestPayments->whereIn('payment_mode', ['bank', 'other'])->sum('total_amount_paid');
        $bankWithdrawal = 0;
        $bankOnlineIn = $interestPayments->where('payment_mode', 'upi')->sum('total_amount_paid');
        $bankOnlineOut = 0;
        $bankClosingBalance = $bankOpeningBalance + $bankDeposit - $bankWithdrawal + $bankOnlineIn - $bankOnlineOut;

        $receivedPackets = $loans->count();
        $receivedGrams = $loans->sum(function($loan) { 
            return $loan->goldPacket->gross_weight ?? 0; 
        });
        $givenPackets = $closings->count();
        $givenGrams = $closings->sum(function($closing) { 
            return $closing->loan->goldPacket->gross_weight ?? 0; 
        });
        $closingPackets = $openingPackets + $receivedPackets - $givenPackets;
        $closingGrams = $openingGrams + $receivedGrams - $givenGrams;

        if ($request->has('export')) {
            $stats = [
                'new_customers' => Customer::whereDate('created_at', $date)->count(),
                'new_loans' => Loan::whereDate('loan_date', $date)->count(),
                'disbursed_loans' => Loan::whereDate('loan_date', $date)->where('status', 'disbursed')->count(),
                'disbursed_amount' => $cashGiven,
                'interest_collected' => $interestPayments->sum('interest_amount'),
                'interest_count' => $interestPayments->count(),
                'loans_closed' => $givenPackets,
                'closing_amount' => $closings->sum('principal_paid_amount'), // Use principal_paid_amount for closing amt
            ];
            $activeLoans = Loan::where('status', 'disbursed')->count();
            $activeLoanAmount = Loan::where('status', 'disbursed')->sum('loan_amount');
            return $this->exportDailyReportToExcel($date, $stats, $activeLoans, $activeLoanAmount);
        }

        return view('reports.daily_report', compact(
            'date', 'loans', 'interestPayments', 'closings', 'transactions', 'dailySettings', 'customNote',
            'cashOpeningBalance', 'cashReceived', 'cashGiven', 'cashDepositBank', 'cashWithdrawalBank', 'cashClosingBalance',
            'bankOpeningBalance', 'bankDeposit', 'bankWithdrawal', 'bankOnlineIn', 'bankOnlineOut', 'bankClosingBalance',
            'openingPackets', 'openingGrams', 'receivedPackets', 'receivedGrams', 'givenPackets', 'givenGrams', 'closingPackets', 'closingGrams',
            'calculatedCashOpeningBalance', 'calculatedBankOpeningBalance'
        ));
    }

    public function updateDailyReportSettings(Request $request)
    {
        $request->validate([
            'report_date' => 'required|date',
            'cash_opening_balance' => 'nullable|numeric',
            'bank_opening_balance' => 'nullable|numeric',
            'custom_note' => 'nullable|string',
        ]);

        \App\Models\DailyReportSetting::updateOrCreate(
            ['report_date' => $request->report_date],
            [
                'cash_opening_balance' => $request->cash_opening_balance,
                'bank_opening_balance' => $request->bank_opening_balance,
                'custom_note' => $request->custom_note,
            ]
        );

        return redirect()->back()->with('success', 'Daily report settings updated successfully.');
    }

    /* -------------------------------------------------------------------------- */
    /*                        8. OFFICE EXPENSES REPORT                           */
    /* -------------------------------------------------------------------------- */
    public function officeExpenses(Request $request)
    {
        // This is a placeholder - you'll need to create an expenses table/model
        // For now, we'll show a basic structure
        
        $query = DB::table('expenses')->select('*');

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $expenses = $query->latest('expense_date')->get();

        if ($request->has('export')) {
            return $this->exportExpensesToExcel($expenses);
        }

        return view('reports.office_expenses', compact('expenses'));
    }

    /* -------------------------------------------------------------------------- */
    /*                         UPCOMING INTEREST DUES                             */
    /* -------------------------------------------------------------------------- */
    public function upcomingDues(Request $request)
    {
        $query = Loan::with(['customer', 'interestPayments'])->where('status', 'disbursed');

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $allLoans = $query->get();
        $dues = collect();

        foreach ($allLoans as $loan) {
            $pendingDays = $loan->pendingDays();

            if ($pendingDays > 0) {
                $dailyRate = ($loan->interest_rate / 30);
                $estInterest = ($loan->loan_amount * $dailyRate * $pendingDays) / 100;

                $dues->push((object)[
                    'loan' => $loan,
                    'pending_days' => $pendingDays,
                    'est_interest' => round($estInterest, 2),
                ]);
            }
        }

        if ($request->has('export')) {
            return $this->exportUpcomingDuesToExcel($dues);
        }

        $customers = Customer::orderBy('name')->get();
        return view('reports.upcoming_dues', compact('dues', 'customers'));
    }

    /* -------------------------------------------------------------------------- */
    /*                            EXCEL EXPORT HELPERS                            */
    /* -------------------------------------------------------------------------- */

    private function exportKycToExcel($customers)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set headers
        $headers = [
            'No', 'KYC Date', 'KYC ID', 'Name', 'Father/Husband', 'Mother', 'DOB', 
            'Gender', 'Age', 'Marital Status', 'Occupation', 'Education', 'Religion', 
            'Mobile', 'Email', 'Aadhaar', 'PAN', 'Residential Status', 'Residential Since',
            'Permanent Address', 'Correspondence Address', 'Ref 1 Name', 'Ref 1 Contact',
            'Ref 2 Name', 'Ref 2 Contact', 'Registration Date'
        ];
        $sheet->fromArray($headers, null, 'A1');
        
        // Style headers
        $this->styleHeaders($sheet, 'A1:Z1');
        
        // Add data
        $row = 2;
        foreach ($customers as $index => $customer) {
            $sheet->fromArray([
                $index + 1,
                $customer->kyc_date ? date('d-m-Y', strtotime($customer->kyc_date)) : '-',
                $customer->kyc_id ?? '-',
                $customer->name,
                $customer->father_husband_name ?? '-',
                $customer->mother_name ?? '-',
                $customer->date_of_birth ?? '-',
                $customer->gender ?? '-',
                $customer->age ?? '-',
                $customer->marital_status ?? '-',
                $customer->occupation ?? '-',
                $customer->education ?? '-',
                $customer->religions ?? '-',
                $customer->mobile_number,
                $customer->email ?? '-',
                $customer->aadhaar_number ?? '-',
                $customer->pan_number ?? '-',
                $customer->residential_status ?? '-',
                $customer->residential_since ?? '-',
                $customer->permanent_address ?? '-',
                $customer->correspondence_address ?? '-',
                $customer->reference1_name ?? '-',
                $customer->reference1_contact ?? '-',
                $customer->reference2_name ?? '-',
                $customer->reference2_contact ?? '-',
                $customer->created_at ? $customer->created_at->format('d-m-Y') : '-',
            ], null, 'A' . $row);
            $row++;
        }
        
        // Auto-size columns
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'KYC_Report_Full_' . date('Y-m-d') . '.xlsx');
    }

    private function exportLoansToExcel($loans)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = [
            'SR NO', 'LOAN DATE', 'CUSTOMER NAME', 'LOAN NO', 'KYC ID', 
            'SALES PERSON', 'BRANCH NAME', 'GROSS WEIGHT', 'STONE WEIGHT', 'IMPURITY DEDUCTION', 
            'NET WEIGHT', 'NO OF ITEMS', 'ROI', 'LOAN AMT', 'PF/ OTHERS', 
            'NET LOAN AMT', 'CASH', 'BANK', 'OTHERS', 'REMARK', 
            'CLOSING', 'LOAN', 'BALANCE'
        ];
        
        $sheet->fromArray($headers, null, 'A1');
        $this->styleHeaders($sheet, 'A1:W1');
        
        $row = 2;
        foreach ($loans as $index => $loan) {
            $items = json_decode($loan->goldPacket->description ?? '[]', true) ?? [];
            $stoneWeight = collect($items)->sum(fn($i) => (float)($i['stone_deduction'] ?? 0));
            $impurityDeduction = collect($items)->sum(fn($i) => (float)($i['impurity'] ?? 0));
            
            $closingAmount = $loan->status === 'closed' ? $loan->requested_amount : 0;
            $balanceAmount = $loan->status === 'closed' ? 0 : $loan->loan_amount;

            $sheet->fromArray([
                $index + 1,
                $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-',
                $loan->customer->name ?? '-',
                $loan->loan_no,
                $loan->customer->kyc_id ?? $loan->customer->customer_id ?? '-',
                $loan->employee->name ?? '-',
                $loan->branch->name ?? '-',
                $loan->goldPacket->gross_weight ?? 0,
                $stoneWeight,
                $impurityDeduction,
                $loan->goldPacket->net_weight ?? 0,
                $loan->goldPacket->no_of_items ?? 0,
                $loan->interest_rate . '%',
                $loan->requested_amount,
                $loan->processing_fee,
                $loan->loan_amount,
                $loan->payment_cash,
                $loan->payment_bank,
                $loan->payment_others,
                $loan->status === 'rejected' ? $loan->rejection_reason : ($loan->purpose_of_loan ?? ''),
                $closingAmount,
                $loan->loan_amount,
                $balanceAmount
            ], null, 'A' . $row);
            $row++;
        }
        
        // Auto-size columns from A to W
        for ($i = 0; $i < 23; $i++) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'Loans_Report_' . date('Y-m-d') . '.xlsx');
    }

    private function exportInterestToExcel($payments)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Merged Header for Mode of Payment
        $sheet->mergeCells('Y1:Z1');
        $sheet->setCellValue('Y1', 'MODE OF PAYMENT');
        $sheet->getStyle('Y1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $headers = [
            'SR NO', 'LOAN DATE', 'CUSTOMER NAME', 'LOAN NO', 'RATE OF INTEREST', 
            'WITH PANELITY ROI', 'TOTAL ROI', 'LOAN AMT', 'BALANCE LOAN AMOUNT', 'CUSTOMER LAST PAYMENT DATE', 
            'DUE DATE', 'NO OF DAYS', 'ROI', 'PREVIOUS INTEREST BALANCE', 'TGK INTEREST AMT', 
            'TOTAL TGK INTEREST AMT', 'RECEIPT NO', 'CUSTOMER PAYMENT DATE', 'NO OF DAYS (PAID)', 
            'INTEREST AMOUNT RECEIVED', 'BALANCE PRINCIPLE AMOUNT', 'PENDING NO OF DAYS', 'PENDING AMT', 
            'REMARK', 'CASH', 'BANK'
        ];
        
        $sheet->fromArray($headers, null, 'A2');
        $this->styleHeaders($sheet, 'A2:Z2');
        $this->styleHeaders($sheet, 'Y1:Z1');
        
        $row = 3;
        foreach ($payments as $index => $payment) {
            $loan = $payment->loan;
            
            // Find previous payment for this loan to get last payment date and previous pending balance
            $previousPayment = InterestPayment::where('loan_id', $payment->loan_id)
                ->where('id', '<', $payment->id)
                ->latest()
                ->first();
            
            $lastPaymentDate = $previousPayment ? $previousPayment->payment_date->format('d-m-Y') : ($loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-');
            $prevInterestBalance = $previousPayment ? $previousPayment->pending_interest_amount : 0;
            
            $baseRate = $loan->interest_rate;
            $penaltyRate = 0; 
            // If penalty was charged, we can try to show a rate, but for now we'll show 0 or a flag
            if ($payment->penalty_amount > 0 && $payment->days_paid > 0 && $loan->loan_amount > 0) {
                 // Rough calculation of penalty rate if needed, or just leave as is
                 // $penaltyRate = ($payment->penalty_amount / $loan->loan_amount) * (365 / $payment->days_paid) * 100;
            }

            $currentInterestAmount = $payment->interest_amount;
            $totalInterestIncludingPenalty = $payment->interest_amount + ($payment->penalty_amount ?? 0);

            $sheet->fromArray([
                $index + 1,
                $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-',
                $loan->customer->name ?? '-',
                $loan->loan_no,
                $baseRate . '%',
                $penaltyRate . '%',
                ($baseRate + $penaltyRate) . '%',
                $loan->requested_amount,
                $payment->remaining_principal + $payment->principal_paid_amount,
                $lastPaymentDate,
                $payment->payment_date ? $payment->payment_date->format('d-m-Y') : '-',
                $payment->total_days_due,
                $currentInterestAmount, // ROI column in their sheet seems to be an amount
                $prevInterestBalance,
                $currentInterestAmount,
                $totalInterestIncludingPenalty,
                $payment->receipt_no,
                $payment->payment_date ? $payment->payment_date->format('d-m-Y') : '-',
                $payment->days_paid,
                $payment->total_amount_paid - ($payment->principal_paid_amount ?? 0),
                $payment->remaining_principal,
                max($payment->total_days_due - $payment->days_paid, 0),
                $payment->pending_interest_amount,
                $payment->remarks,
                $payment->payment_cash,
                $payment->payment_bank,
            ], null, 'A' . $row);
            $row++;
        }
        
        // Auto-size columns from A to Z
        for ($i = 0; $i < 26; $i++) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'Interest_Report_' . date('Y-m-d') . '.xlsx');
    }

    private function exportClosingsToExcel($closings)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = [
            'SR NO', 'LOAN DATE', 'CUSTOMER NAME', 'LOAN NO', 'KYC ID', 
            'SALES PERSON', 'BRANCH NAME', 'GROSS WEIGHT', 'STONE WEIGHT', 'IMPURITY DEDUCTION', 
            'NET WEIGHT', 'NO OF ITEMS', 'ROI', 'LOAN AMT', 'PF/ OTHERS', 
            'NET LOAN AMT', 'CASH', 'BANK', 'OTHERS', 'REMARK', 
            'CLOSING', 'LOAN', 'BALANCE'
        ];
        
        $sheet->fromArray($headers, null, 'A1');
        $this->styleHeaders($sheet, 'A1:W1');
        
        $row = 2;
        foreach ($closings as $index => $closing) {
            $loan = $closing->loan;
            $items = json_decode($loan->goldPacket->description ?? '[]', true) ?? [];
            $stoneWeight = collect($items)->sum(fn($i) => (float)($i['stone_deduction'] ?? 0));
            $impurityDeduction = collect($items)->sum(fn($i) => (float)($i['impurity'] ?? 0));
            
            $sheet->fromArray([
                $index + 1,
                $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-',
                $loan->customer->name ?? '-',
                $loan->loan_no,
                $loan->customer->kyc_id ?? $loan->customer->customer_id ?? '-',
                $loan->employee->name ?? '-',
                $loan->branch->name ?? '-',
                $loan->goldPacket->gross_weight ?? 0,
                $stoneWeight,
                $impurityDeduction,
                $loan->goldPacket->net_weight ?? 0,
                $loan->goldPacket->no_of_items ?? 0,
                $loan->interest_rate . '%',
                $loan->requested_amount,
                $loan->processing_fee,
                $closing->principal_paid_amount > 0 ? $closing->principal_paid_amount : $loan->requested_amount,
                $closing->payment_cash,
                $closing->payment_bank,
                $closing->payment_others,
                $closing->remarks,
                $closing->total_amount_paid,
                $closing->principal_paid_amount > 0 ? $closing->principal_paid_amount : $loan->requested_amount,
                $closing->remaining_principal
            ], null, 'A' . $row);
            $row++;
        }
        
        // Auto-size columns from A to W
        for ($i = 0; $i < 23; $i++) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'Closing_Reports_' . date('Y-m-d') . '.xlsx');
    }

    private function exportExternalLoansToExcel($loans)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = [
            'SR NO', 'LOAN DATE', 'CUSTOMER NAME', 'TGK LOAN NO', 'GROSS WEIGHT', 
            'NET WEIGHT', 'ROI', 'TGK LOAN AMT', 'BANK LOAN DATE', 'BANK NAME', 
            'BANK LOAN NO', 'GOSS WEIGHT', 'NET WEIGHT', 'ROI', 'EMPLOYEE NAME', 
            'LOAN AMOUNT', 'DIFFRENCE'
        ];
        
        $sheet->fromArray($headers, null, 'A1');
        $this->styleHeaders($sheet, 'A1:Q1');
        
        $row = 2;
        $srNo = 1;
        foreach ($loans as $externalLoan) {
            foreach ($externalLoan->packets as $packet) {
                $loan = $packet->loan;
                if (!$loan) continue;

                $sheet->fromArray([
                    $srNo++,
                    $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-',
                    $loan->customer->name ?? '-',
                    $loan->loan_no,
                    $packet->gross_weight,
                    $packet->net_weight,
                    $loan->interest_rate . '%',
                    $loan->requested_amount,
                    $externalLoan->loan_date ? $externalLoan->loan_date->format('d-m-Y') : '-',
                    $externalLoan->bank_name,
                    $externalLoan->external_loan_no,
                    $packet->gross_weight, // Placeholder for bank weight
                    $packet->net_weight,   // Placeholder for bank weight
                    $externalLoan->interest_rate . '%',
                    $loan->employee->name ?? '-',
                    $externalLoan->loan_amount,
                    $loan->requested_amount - ($externalLoan->loan_amount / count($externalLoan->packets)) // Proportional difference
                ], null, 'A' . $row);
                $row++;
            }
        }
        
        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'External_Loan_Report_' . date('Y-m-d') . '.xlsx');
    }

    private function exportDailyTransactionsToExcel($date, $transactions)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Title
        $sheet->setCellValue('A1', 'Daily Transaction Report - ' . date('d-m-Y', strtotime($date)));
        $sheet->mergeCells('A1:Q1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $row = 3;
        
        $headers = [
            'SR NO', 'DATE', 'CUSTOMER NAME', 'REMARK', 'LOAN NUMBER', 
            'KYC ID NO', 'INTEREST RECEIPT NO', 'CLOSING RECEIPT NO', 'LOAN AMT', 'TOP UP LOAN AMT', 
            'PRINCIPLE AMT', 'INTEREST RECEIVED', 'PENDING INTEREST RECEIPT', 'PENALITY AMT', 'RENEWAL/ OTHER AMT RECEIVED', 
            'RENEWAL/ OTHER AMT GIVEN', 'NOTICE CHARGE'
        ];
        $sheet->fromArray($headers, null, 'A' . $row);
        $this->styleHeaders($sheet, 'A' . $row . ':Q' . $row);
        $row++;
        
        foreach ($transactions as $index => $t) {
            $sheet->fromArray([
                $index + 1,
                $t->date ? $t->date->format('d-m-Y') : '-',
                $t->customer_name,
                $t->remark,
                $t->loan_no,
                $t->kyc_id,
                $t->interest_receipt_no,
                $t->closing_receipt_no,
                $t->loan_amount,
                $t->top_up_amount,
                $t->principal_amount,
                $t->interest_received,
                $t->pending_interest,
                $t->penalty_amount,
                $t->renewal_received,
                $t->renewal_given,
                $t->notice_charge
            ], null, 'A' . $row);
            $row++;
        }
        
        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'Daily_Transactions_' . $date . '.xlsx');
    }

    private function exportDailyReportToExcel($date, $stats, $activeLoans, $activeLoanAmount)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'Daily Summary Report - ' . date('d-m-Y', strtotime($date)));
        $sheet->mergeCells('A1:B1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        
        $row = 3;
        $sheet->fromArray(['Metric', 'Value'], null, 'A' . $row);
        $this->styleHeaders($sheet, 'A' . $row . ':B' . $row);
        $row++;
        
        $data = [
            ['New Customers', $stats['new_customers']],
            ['New Loans', $stats['new_loans']],
            ['Disbursed Loans', $stats['disbursed_loans']],
            ['Disbursed Amount', '₹' . number_format($stats['disbursed_amount'], 2)],
            ['Interest Collected', '₹' . number_format($stats['interest_collected'], 2)],
            ['Interest Transactions', $stats['interest_count']],
            ['Loans Closed', $stats['loans_closed']],
            ['Closing Amount', '₹' . number_format($stats['closing_amount'], 2)],
            ['', ''],
            ['Active Loans (Total)', $activeLoans],
            ['Active Loan Amount', '₹' . number_format($activeLoanAmount, 2)],
        ];
        
        foreach ($data as $rowData) {
            $sheet->fromArray($rowData, null, 'A' . $row);
            $row++;
        }
        
        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        
        return $this->downloadExcel($spreadsheet, 'Daily_Report_' . $date . '.xlsx');
    }

    private function exportExpensesToExcel($expenses)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = ['No', 'Date', 'Category', 'Description', 'Amount', 'Payment Mode', 'Remarks'];
        $sheet->fromArray($headers, null, 'A1');
        $this->styleHeaders($sheet, 'A1:G1');
        
        $row = 2;
        foreach ($expenses as $index => $expense) {
            $sheet->fromArray([
                $index + 1,
                date('d-m-Y', strtotime($expense->expense_date)),
                $expense->category,
                $expense->description,
                $expense->amount,
                $expense->payment_mode,
                $expense->remarks ?? '-',
            ], null, 'A' . $row);
            $row++;
        }
        
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'Office_Expenses_' . date('Y-m-d') . '.xlsx');
    }

    private function exportUpcomingDuesToExcel($dues)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = ['No', 'Loan No', 'Customer', 'Principal', 'Loan Date', 'Pending Days', 'Est. Interest', 'Contact'];
        $sheet->fromArray($headers, null, 'A1');
        $this->styleHeaders($sheet, 'A1:H1');
        
        $row = 2;
        foreach ($dues as $index => $item) {
            $sheet->fromArray([
                $index + 1,
                $item->loan->loan_no,
                $item->loan->customer->name ?? '-',
                $item->loan->loan_amount,
                $item->loan->loan_date ? $item->loan->loan_date->format('d-m-Y') : '-',
                $item->pending_days . ' Days',
                $item->est_interest,
                $item->loan->customer->mobile_number ?? '-'
            ], null, 'A' . $row);
            $row++;
        }
        
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        return $this->downloadExcel($spreadsheet, 'Upcoming_Dues_' . date('Y-m-d') . '.xlsx');
    }

    /* -------------------------------------------------------------------------- */
    /*                              HELPER METHODS                                */
    /* -------------------------------------------------------------------------- */

    private function styleHeaders($sheet, $range)
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
    }

    private function downloadExcel($spreadsheet, $filename)
    {
        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}
