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
                             <button type="submit" name="export" value="1" class="btn btn-success btn-block"><i class="fa fa-file-excel"></i> Export Excel</button>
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
                <table class="table table-bordered table-striped" id="reportTable" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>SR NO</th>
                            <th>LOAN DATE</th>
                            <th>CUSTOMER NAME</th>
                            <th>TGK LOAN NO</th>
                            <th>GROSS WEIGHT</th>
                            <th>NET WEIGHT</th>
                            <th>ROI (TGK)</th>
                            <th>TGK LOAN AMT</th>
                            <th>BANK LOAN DATE</th>
                            <th>BANK NAME</th>
                            <th>BANK LOAN NO</th>
                            <th>GOSS WEIGHT</th>
                            <th>NET WEIGHT</th>
                            <th>ROI (BANK)</th>
                            <th>EMPLOYEE NAME</th>
                            <th>LOAN AMOUNT</th>
                            <th>DIFFRENCE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $srNo = 1; @endphp
                        @foreach($loans as $externalLoan)
                            @foreach($externalLoan->packets as $packet)
                                @php 
                                    $loan = $packet->loan;
                                    if(!$loan) continue;
                                    $packetCount = count($externalLoan->packets);
                                    $proportionalExtAmt = $externalLoan->loan_amount / ($packetCount ?: 1);
                                @endphp
                                <tr>
                                    <td>{{ $srNo++ }}</td>
                                    <td>{{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $loan->customer->name ?? '-' }}</td>
                                    <td>{{ $loan->loan_no }}</td>
                                    <td>{{ number_format($packet->gross_weight, 3) }}</td>
                                    <td>{{ number_format($packet->net_weight, 3) }}</td>
                                    <td>{{ $loan->interest_rate }}%</td>
                                    <td>₹{{ number_format($loan->loan_amount, 2) }}</td>
                                    <td>{{ $externalLoan->loan_date ? $externalLoan->loan_date->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $externalLoan->bank_name }}</td>
                                    <td>{{ $externalLoan->external_loan_no }}</td>
                                    <td>{{ number_format($packet->gross_weight, 3) }}</td>
                                    <td>{{ number_format($packet->net_weight, 3) }}</td>
                                    <td>{{ $externalLoan->interest_rate }}%</td>
                                    <td>{{ $loan->employee->name ?? '-' }}</td>
                                    <td>₹{{ number_format($externalLoan->loan_amount, 2) }}</td>
                                    <td>₹{{ number_format($proportionalExtAmt - $loan->loan_amount, 2) }}</td>
                                </tr>
                            @endforeach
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
