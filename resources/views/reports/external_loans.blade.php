@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3>External Loan Report</h3>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.external_loans') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" class="btn btn-primary btn-block mb-2"><i class="fa fa-filter"></i> Filter</button>
                            <button type="submit" name="export" value="1" class="btn btn-success btn-block"><i class="fa fa-file-excel"></i> Export CSV</button>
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
                            <th>Ext. Loan No</th>
                            <th>Bank Name</th>
                            <th>Amount</th>
                            <th>Total Int. Paid</th>
                            <th>Rate (%)</th>
                            <th>Date</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Packet Nos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loans as $loan)
                        <tr>
                            <td>
                                <strong>{{ $loan->external_loan_no }}</strong>
                            </td>
                            <td>{{ $loan->bank_name }}</td>
                            <td>₹{{ number_format($loan->loan_amount, 2) }}</td>
                            <td class="text-success font-weight-bold">
                                ₹{{ number_format($loan->interestPayments->sum('amount'), 2) }}
                            </td>
                            <td>{{ $loan->interest_rate }}%</td>
                            <td>{{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}</td>
                            <td>{{ $loan->duration_months }} Months</td>
                            <td>{{ ucfirst($loan->status) }}</td>
                            <td>
                                @if($loan->packets->count() > 0)
                                    <div style="max-width: 200px; word-wrap: break-word;">
                                        @foreach($loan->packets as $packet)
                                            {{ $packet->packet_no }}
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small">No Packets</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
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
