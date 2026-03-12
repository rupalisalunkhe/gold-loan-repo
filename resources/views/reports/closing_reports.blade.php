@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-check-circle"></i> Loan Closing Reports</h3>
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
            <form method="GET" action="{{ route('admin.reports.closing') }}">
                <div class="row">
                    <div class="col-md-4">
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
                    <div class="col-md-4 d-flex align-items-end">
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
        <div class="col-md-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Closings</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $closings->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Principal Recovered</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($closings->sum('principal_paid_amount'), 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Amount Collected</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($closings->sum('total_amount_paid'), 2) }}</div>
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
            <h6 class="m-0 font-weight-bold text-primary">Loan Closing Details</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="reportTable" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>SR NO</th>
                            <th>LOAN DATE</th>
                            <th>CUSTOMER NAME</th>
                            <th>LOAN NO</th>
                            <th>KYC ID</th>
                            <th>SALES PERSON</th>
                            <th>BRANCH NAME</th>
                            <th>GROSS WEIGHT</th>
                            <th>STONE WEIGHT</th>
                            <th>IMPURITY DEDUCTION</th>
                            <th>NET WEIGHT</th>
                            <th>NO OF ITEMS</th>
                            <th>ROI</th>
                            <th>LOAN AMT</th>
                            <th>PF/ OTHERS</th>
                            <th>NET LOAN AMT</th>
                            <th>CASH</th>
                            <th>BANK</th>
                            <th>OTHERS</th>
                            <th>REMARK</th>
                            <th>CLOSING</th>
                            <th>LOAN</th>
                            <th>BALANCE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($closings as $index => $closing)
                        @php
                            $loan = $closing->loan;
                            $items = json_decode($loan->goldPacket->description ?? '[]', true) ?? [];
                            $stoneWeight = collect($items)->sum(fn($i) => (float)($i['stone_deduction'] ?? 0));
                            $impurityDeduction = collect($items)->sum(fn($i) => (float)($i['impurity'] ?? 0));
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}</td>
                            <td>{{ $loan->customer->name ?? '-' }}</td>
                            <td>{{ $loan->loan_no }}</td>
                            <td>{{ $loan->customer->kyc_id ?? $loan->customer->customer_id ?? '-' }}</td>
                            <td>{{ $loan->employee->name ?? '-' }}</td>
                            <td>{{ $loan->branch->name ?? '-' }}</td>
                            <td>{{ number_format($loan->goldPacket->gross_weight ?? 0, 3) }}g</td>
                            <td>{{ number_format($stoneWeight, 3) }}g</td>
                            <td>{{ number_format($impurityDeduction, 3) }}g</td>
                            <td>{{ number_format($loan->goldPacket->net_weight ?? 0, 3) }}g</td>
                            <td>{{ $loan->goldPacket->no_of_items ?? 0 }}</td>
                            <td>{{ $loan->interest_rate }}%</td>
                            <td>₹{{ number_format($loan->loan_amount, 2) }}</td>
                            <td>₹{{ number_format($loan->processing_fee, 2) }}</td>
                            <td>₹{{ number_format($closing->principal_paid_amount > 0 ? $closing->principal_paid_amount : $loan->loan_amount, 2) }}</td>
                            <td>₹{{ number_format($closing->payment_cash, 2) }}</td>
                            <td>₹{{ number_format($closing->payment_bank, 2) }}</td>
                            <td>₹{{ number_format($closing->payment_others, 2) }}</td>
                            <td><small>{{ $closing->remarks }}</small></td>
                            <td>₹{{ number_format($closing->total_amount_paid, 2) }}</td>
                            <td>₹{{ number_format($closing->principal_paid_amount > 0 ? $closing->principal_paid_amount : $loan->loan_amount, 2) }}</td>
                            <td>₹{{ number_format($closing->remaining_principal, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="23" class="text-center">No records found.</td>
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
