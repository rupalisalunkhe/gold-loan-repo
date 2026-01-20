<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\GoldLoanScheme;
use App\Models\GoldPacket;
use App\Models\GoldRate;
use App\Models\Loan;
use App\Models\InterestPayment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');

        // 1. Gold Rates
        $goldRates = GoldRate::where('is_active', 1)
            ->where('rate_date', '<=', $today)
            ->whereIn('caret', [18, 20, 21, 22, 24])
            ->orderByDesc('rate_date')
            ->distinct()
            ->pluck('rate_per_gram', 'caret')
            ->toArray();

        // 2. Counts
        $counts = [
            'customers' => Customer::count(),
            'loans' => Loan::count(),
            'active_loans' => Loan::where('loans.status', 'disbursed')->count(),
            // sum net weight of gold packets related to disbursed loans
            'gold_weight' => Loan::where('loans.status', 'disbursed')
                ->join('gold_packets', 'loans.gold_packet_id', '=', 'gold_packets.id')
                ->sum('gold_packets.net_weight'),
            'total_disbursed' => Loan::where('status', 'disbursed')->sum('loan_amount'),
            'interest_collected' => InterestPayment::sum('total_amount_paid'),
        ];
        
        // Format values
        $counts['gold_weight'] = number_format($counts['gold_weight'] ?? 0, 2);
        $counts['total_disbursed_fmt'] = number_format($counts['total_disbursed'] ?? 0, 2);
        $counts['interest_collected_fmt'] = number_format($counts['interest_collected'] ?? 0, 2);

        // 3. Recent Activity
        $recentLoans = Loan::with('customer')->latest()->take(5)->get();
        $recentPayments = InterestPayment::with('loan.customer')->latest()->take(5)->get();

        // 3. Chart Data (Last 6 months)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $monthLabel = $monthDate->format('M');
            $count = Loan::whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->count();
            
            $chartData['labels'][] = $monthLabel;
            $chartData['data'][] = $count;
        }

        return view('dashboard', compact('goldRates', 'counts', 'chartData', 'recentLoans', 'recentPayments'));
    }
}
