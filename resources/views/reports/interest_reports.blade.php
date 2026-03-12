@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-percentage"></i> Interest Payment Reports</h3>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.interest') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Customer</label>
                            <select name="customer_id" class="form-control">
                                <option value="">All Customers</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->kyc_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Payment Mode</label>
                            <select name="payment_mode" class="form-control">
                                <option value="">All Modes</option>
                                <option value="cash" {{ request('payment_mode') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="bank" {{ request('payment_mode') == 'bank' ? 'selected' : '' }}>Bank</option>
                                <option value="other" {{ request('payment_mode') == 'other' ? 'selected' : '' }}>Other</option>
                                <!-- <option value="cheque" {{ request('payment_mode') == 'cheque' ? 'selected' : '' }}>Cheque</option> -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" class="btn btn-primary btn-block mb-2"><i class="fa fa-filter"></i> Filter</button>
                            <button type="submit" name="export" value="1" class="btn btn-success btn-block"><i class="fa fa-file-excel"></i> Export Excel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Payments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $payments->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Interest</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($payments->sum('interest_amount'), 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Principal Recovered</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($payments->sum('principal_paid_amount'), 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Collected</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($payments->sum('total_amount_paid'), 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Interest Payment Details</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="reportTable" style="font-size: 0.7rem;">
                    <thead>
                        <tr>
                            <th colspan="24"></th>
                            <th colspan="2" class="text-center">MODE OF PAYMENT</th>
                        </tr>
                        <tr>
                            <th>SR NO</th>
                            <th>LOAN DATE</th>
                            <th>CUSTOMER NAME</th>
                            <th>LOAN NO</th>
                            <th>RATE OF INTEREST</th>
                            <th>WITH PANELITY ROI</th>
                            <th>TOTAL ROI</th>
                            <th>LOAN AMT</th>
                            <th>BALANCE LOAN AMOUNT</th>
                            <th>CUSTOMER LAST PAYMENT DATE</th>
                            <th>DUE DATE</th>
                            <th>NO OF DAYS</th>
                            <th>ROI</th>
                            <th>PREVIOUS INTEREST BALANCE</th>
                            <th>TGK INTEREST AMT</th>
                            <th>TOTAL TGK INTEREST AMT</th>
                            <th>RECEIPT NO</th>
                            <th>CUSTOMER PAYMENT DATE</th>
                            <th>NO OF DAYS (PAID)</th>
                            <th>INTEREST RECEIVED</th>
                            <th>BALANCE PRINCIPLE</th>
                            <th>PENDING DAYS</th>
                            <th>PENDING AMT</th>
                            <th>REMARK</th>
                            <th>CASH</th>
                            <th>BANK</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $index => $payment)
                        @php
                            $loan = $payment->loan;
                            $previousPayment = \App\Models\InterestPayment::where('loan_id', $payment->loan_id)
                                ->where('id', '<', $payment->id)
                                ->latest()
                                ->first();
                            
                            $lastPaymentDate = $previousPayment ? $previousPayment->payment_date->format('d-m-Y') : ($loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-');
                            $prevInterestBalance = $previousPayment ? $previousPayment->pending_interest_amount : 0;
                            $totalInterestIncludingPenalty = $payment->interest_amount + ($payment->penalty_amount ?? 0);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}</td>
                            <td>{{ $loan->customer->name ?? '-' }}</td>
                            <td>{{ $loan->loan_no }}</td>
                            <td>{{ $loan->interest_rate }}%</td>
                            <td>0%</td>
                            <td>{{ $loan->interest_rate }}%</td>
                            <td>₹{{ number_format($loan->requested_amount, 2) }}</td>
                            <td>₹{{ number_format($payment->remaining_principal + $payment->principal_paid_amount, 2) }}</td>
                            <td>{{ $lastPaymentDate }}</td>
                            <td>{{ $payment->payment_date ? $payment->payment_date->format('d-m-Y') : '-' }}</td>
                            <td>{{ $payment->total_days_due }}</td>
                            <td>₹{{ number_format($payment->interest_amount, 2) }}</td>
                            <td>₹{{ number_format($prevInterestBalance, 2) }}</td>
                            <td>₹{{ number_format($payment->interest_amount, 2) }}</td>
                            <td>₹{{ number_format($totalInterestIncludingPenalty, 2) }}</td>
                            <td>{{ $payment->receipt_no }}</td>
                            <td>{{ $payment->payment_date ? $payment->payment_date->format('d-m-Y') : '-' }}</td>
                            <td>{{ $payment->days_paid }}</td>
                            <td>₹{{ number_format($payment->total_amount_paid - ($payment->principal_paid_amount ?? 0), 2) }}</td>
                            <td>₹{{ number_format($payment->remaining_principal, 2) }}</td>
                            <td>{{ max($payment->total_days_due - $payment->days_paid, 0) }}</td>
                            <td>₹{{ number_format($payment->pending_interest_amount, 2) }}</td>
                            <td><small>{{ $payment->remarks }}</small></td>
                            <td>₹{{ number_format($payment->payment_cash, 2) }}</td>
                            <td>₹{{ number_format($payment->payment_bank, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="26" class="text-center">No records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#reportTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
        });
    });
</script>
@endsection
