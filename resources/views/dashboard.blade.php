@extends('layouts.master')

@section('content')
<style>
    .text-warning {
        color: rgb(199 155 93) !important;
        opacity: 1;
    }
</style>
<div class="container-fluid py-4">

    <!-- Welcome -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="p-4 rounded shadow-sm"
                style="background: linear-gradient(100deg, #e4a43342, #e9ba4e73); color:#fff;">
                <h3 class="mb-1">Welcome, {{ Auth::user()->name }}</h3>
                <!-- <p class="mb-0">Role: {{-- ucfirst(Auth::user()->role ?? 'Base User') --}}</p> -->
            </div>
        </div>
    </div>

    <!-- Gold Rate Cards -->
    <div class="row mb-2">

        @forelse($goldRates as $caret => $rate)
        <div class="col-md-2 mb-2 ml-2" >
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">{{ $caret }} Carat Gold</h6>
                    <h4 class="fw-bold text-warning">₹ {{ number_format($rate) }}/gm</h4>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No Gold Rates Available</div>
        </div>
        @endforelse

    </div>


    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Customers</h6>
                        <h3 class="fw-bold">{{ $counts['customers'] ?? 120 }}</h3>
                    </div>
                    <i class="fas fa-users fa-2x text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Loans</h6>
                        <h3 class="fw-bold">{{ $counts['loans'] ?? 85 }}</h3>
                    </div>
                    <i class="fas fa-gem fa-2x text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Active Loans</h6>
                        <h3 class="fw-bold">{{ $counts['active_loans'] ?? '0' }}</h3>
                    </div>
                    <i class="fas fa-chart-line fa-2x text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Gold (gm)</h6>
                        <h3 class="fw-bold">{{ $counts['total_gold_weight'] ?? 0 }} </h3>
                        <!-- <small>(of all disbursed loans)</small> -->
                    </div>
                    <i class="fas fa-balance-scale fa-2x text-warning"></i>
                </div>
            </div>
        </div>

        <!-- Financial Stats -->
        <div class="col-md-3 mt-4 mt-md-0">
            <div class="alert alert-warning text-black">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-black-50">Total Disbursed</h6>
                        <h3 class="fw-bold">₹ {{ $counts['total_disbursed_fmt'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-hand-holding-usd fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-4 mt-md-0">
            <div class="alert alert-warning text-black">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-black-50">Total Disbursed Gold (gm)</h6>
                        <h3 class="fw-bold">{{ $counts['gold_weight'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-balance-scale fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-4 mt-md-0">
            <div class="alert alert-warning text-black">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-black-50">Interest Collected</h6>
                        <h3 class="fw-bold">₹ {{ $counts['interest_collected_fmt'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-coins fa-2x"></i>
                </div>
            </div>
        </div>
    <!-- External Loan Stats -->

        <div class="col-md-3 mt-4 mt-md-0">
            <div class="alert alert-info text-black">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-black-50">External Loans</h6>
                        <h3 class="fw-bold">{{ $counts['external_loans'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-file-contract fa-2x"></i>
                </div>
            </div>
        </div>
      
        <div class="col-md-3 mt-4 mb-4">
            <div class="alert alert-info text-black">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6 class="text-black-50">Ext. Interest Paid</h6>
                        <h3 class="fw-bold">₹ {{ $counts['external_interest_collected_fmt'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                </div>
            </div>
        </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span>Monthly Loan Disbursement Trend</span>
                    <small class="text-muted">Count of loans created per month</small>
                </div>
                <div class="card-body">
                    <canvas id="loanChart" height="90"></canvas>
    </div>

    <!-- Recent Activity Section -->
    <div class="row mt-4">
        <!-- Recent Loans -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-file-invoice-dollar text-warning me-2"></i>Recent Loans</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Loan No</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentLoans as $loan)
                                <tr>
                                    <td><span class="fw-bold">{{ $loan->loan_no }}</span></td>
                                    <td>{{ $loan->customer->name ?? 'N/A' }}</td>
                                    <td>₹ {{ number_format($loan->loan_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $loan->status == 'disbursed' ? 'success' : ($loan->status == 'closed' ? 'secondary' : 'warning') }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No recent loans found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center border-0">
                    <a href="{{ route('admin.loans.index') }}" class="btn btn-sm btn-link text-warning">View All Loans</a>
                </div>
            </div>
        </div>

        <!-- Recent Interest Payments -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-receipt text-warning me-2"></i>Recent Payments</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Receipt</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPayments as $payment)
                                <tr>
                                    <td><span class="fw-bold">{{ $payment->receipt_no }}</span></td>
                                    <td>{{ $payment->loan->customer->name ?? 'N/A' }}</td>
                                    <td>₹ {{ number_format($payment->total_amount_paid, 2) }}</td>
                                    <td>{{ $payment->payment_date ? date('d M Y', strtotime($payment->payment_date)) : '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No recent payments found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center border-0">
                    <a href="{{ route('admin.loans.interest_payment.index') }}" class="btn btn-sm btn-link text-warning">View All Payments</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('loanChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'Loans Issued',
                data: @json($chartData['data']),
                borderColor: '#d4af37',
                backgroundColor: 'rgba(212, 175, 55, 0.2)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection