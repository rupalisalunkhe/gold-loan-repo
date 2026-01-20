@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3>Upcoming Interest Dues Report</h3>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.upcoming_dues') }}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Customer</label>
                            <select name="customer_id" class="form-control">
                                <option value="">All Customers</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->customer_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" class="btn btn-primary btn-block mb-3"><i class="fa fa-filter"></i> Filter</button>
                        </div>
                    </div>
                     <div class="col-md-3 d-flex align-items-end">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" name="export" value="1" class="btn btn-success btn-block mb-3"><i class="fa fa-file-excel"></i> Export CSV</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Table -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="reportTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Loan No</th>
                            <th>App No</th>
                            <th>Customer</th>
                            <th>Mobile</th>
                            <th>Principal</th>
                            <th>Loan Date</th>
                            <th>Pending Days</th>
                            <th>Est. Interest</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dues as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $item->loan->loan_no }}</strong></td>
                            <td>{{ $item->loan->application_no }}</td>
                            <td>{{ $item->loan->customer->name ?? '-' }}</td>
                            <td>{{ $item->loan->customer->mobile_number ?? '-' }}</td>
                            <td>₹{{ number_format($item->loan->loan_amount, 2) }}</td>
                            <td>{{ $item->loan->loan_date ? $item->loan->loan_date->format('d-m-Y') : '-' }}</td>
                            <td class="text-danger font-weight-bold">{{ $item->pending_days }}</td>
                            <td class="text-danger font-weight-bold">₹{{ number_format($item->est_interest, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.loans.interest_payment.create', $item->loan->id) }}" class="btn btn-sm btn-primary" target="_blank">Collect</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">No upcoming dues found.</td>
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
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "pageLength": 25
        });
    });
</script>
@endsection
