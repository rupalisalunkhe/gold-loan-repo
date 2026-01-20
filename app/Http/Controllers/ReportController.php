<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ExternalLoan;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    /* -------------------------------------------------------------------------- */
    /*                               Loan Reports                                 */
    /* -------------------------------------------------------------------------- */
    public function loans(Request $request)
    {
        $query = Loan::with(['customer', 'goldPacket', 'branch']);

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
            $headers = [
                'No', 
                'App No', 
                'Loan No', 
                'Packet No', 
                'Customer Name', 
                'KYC ID', 
                'Mobile', 
                'Aadhaar', 
                'PAN', 
                'Amount', 
                'Date', 
                'Status', 
                'Gold Weight (Net)', 
                'Scheme', 
                'Rate (%)', 
                'Duration (Months)'
            ];
            
            $data = $loans->map(function ($loan, $index) {
                return [
                    $index + 1,
                    $loan->application_no,
                    $loan->loan_no,
                    $loan->goldPacket->packet_no ?? '-',
                    $loan->customer->name ?? '-',
                    $loan->customer->kyc_id ?? $loan->customer->customer_id ?? '-', // Fallback to customer_id if kyc_id is null
                    $loan->customer->mobile_number ?? '-',
                    $loan->customer->aadhaar_number ?? '-',
                    $loan->customer->pan_number ?? '-',
                    $loan->loan_amount,
                    $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-',
                    ucfirst($loan->status),
                    $loan->goldPacket->net_weight ?? 0,
                    $loan->scheme,
                    $loan->interest_rate,
                    $loan->duration_months
                ];
            })->toArray();
            return $this->exportCsv($headers, $data, 'loans_report.csv');
        }

        $customers = Customer::orderBy('name')->get();
        return view('reports.loans', compact('loans', 'customers'));
    }

    /* -------------------------------------------------------------------------- */
    /*                           External Loan Reports                            */
    /* -------------------------------------------------------------------------- */
    public function externalLoans(Request $request)
    {
        // Eager load interest payments and packets
        $query = ExternalLoan::with(['packets', 'interestPayments']);

        if ($request->filled('start_date')) {
            $query->whereDate('loan_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('loan_date', '<=', $request->end_date);
        }

        $loans = $query->latest('loan_date')->get();

        if ($request->has('export')) {
            $headers = ['Ext. Loan No', 'Bank Name', 'Amount', 'Total Interest Paid', 'Date', 'Status', 'Rate (%)', 'Duration', 'Packet Nos'];
            $data = $loans->map(function ($loan) {
                $totalInterestPaid = $loan->interestPayments->sum('amount');
                $packetNos = $loan->packets->pluck('packet_no')->implode(', ');
                
                return [
                    $loan->external_loan_no,
                    $loan->bank_name,
                    $loan->loan_amount,
                    $totalInterestPaid,
                    $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-',
                    ucfirst($loan->status),
                    $loan->interest_rate,
                    $loan->duration_months,
                    $packetNos
                ];
            })->toArray();
            return $this->exportCsv($headers, $data, 'external_loans_report.csv');
        }

        return view('reports.external_loans', compact('loans'));
    }

    /* -------------------------------------------------------------------------- */
    /*                         Upcoming Interest Dues                             */
    /* -------------------------------------------------------------------------- */
    public function upcomingDues(Request $request)
    {
        // Fetch only disbursed loans
        $query = Loan::with(['customer', 'interestPayments'])->where('status', 'disbursed');

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $allLoans = $query->get();
        $dues = collect();

        foreach ($allLoans as $loan) {
            $pendingDays = $loan->pendingDays();

            if ($pendingDays > 0) {
                // Calculate estimated interest using simple interest for report performance
                // Note: Actual collection uses slab-based logic which is heavier to calculate for all loans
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
            $headers = ['Loan No', 'Customer', 'Principal', 'Loan Date', 'Pending Days', 'Est. Interest', 'Contact'];
            $data = $dues->map(function ($item) {
                return [
                    $item->loan->loan_no,
                    $item->loan->customer->name ?? '-',
                    $item->loan->loan_amount,
                    $item->loan->loan_date ? $item->loan->loan_date->format('d-m-Y') : '-',
                    $item->pending_days . ' Days',
                    $item->est_interest,
                    $item->loan->customer->mobile_no ?? '-'
                ];
            })->toArray();
            return $this->exportCsv($headers, $data, 'upcoming_dues_report.csv');
        }

        $customers = Customer::orderBy('name')->get();
        return view('reports.upcoming_dues', compact('dues', 'customers'));
    }

    /* -------------------------------------------------------------------------- */
    /*                                  Helpers                                   */
    /* -------------------------------------------------------------------------- */
    private function exportCsv($headers, $data, $filename)
    {
        $callback = function () use ($headers, $data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ]);
    }
}
