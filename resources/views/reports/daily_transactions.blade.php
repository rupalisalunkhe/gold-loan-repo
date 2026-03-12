@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-list"></i> Daily Transaction Report</h3>
                <div>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Reports
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Select Date</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.daily_transactions') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="date" name="date" class="form-control" value="{{ $date }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> View Transactions</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" name="export" value="1" class="btn btn-success btn-block"><i class="fa fa-file-excel"></i> Export Excel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Daily Transaction Report Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Transactions for {{ date('d/m/Y', strtotime($date)) }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="transactionsTable" width="100%" cellspacing="0" style="font-size: 0.75rem;">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>SR NO</th>
                            <th>DATE</th>
                            <th>CUSTOMER NAME</th>
                            <th>REMARK</th>
                            <th>LOAN NUMBER</th>
                            <th>KYC ID NO</th>
                            <th>INT RECEIPT NO</th>
                            <th>CLOSING RECEIPT NO</th>
                            <th>LOAN AMT</th>
                            <th>TOP UP AMT</th>
                            <th>PRINCIPLE AMT</th>
                            <th>INT RECEIVED</th>
                            <th>PENDING INT</th>
                            <th>PENALTY</th>
                            <th>RENEWAL RECV</th>
                            <th>RENEWAL GIVEN</th>
                            <th>NOTICE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $index => $t)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $t->date ? date('d-m-Y', strtotime($t->date)) : '-' }}</td>
                            <td>{{ $t->customer_name }}</td>
                            <td>
                                @if($t->remark == 'LOAN')
                                    <span>LOAN</span>
                                @elseif($t->remark == 'INTEREST')
                                    <span>INTEREST</span>
                                @elseif($t->remark == 'CLOSING')
                                    <span>CLOSING</span>
                                @else
                                    {{ $t->remark }}
                                @endif
                            </td>
                            <td>{{ $t->loan_no }}</td>
                            <td>{{ $t->kyc_id }}</td>
                            <td>{{ $t->interest_receipt_no }}</td>
                            <td>{{ $t->closing_receipt_no }}</td>
                            <td class="text-right">{{ number_format($t->loan_amount, 2) }}</td>
                            <td class="text-right">{{ number_format($t->top_up_amount, 2) }}</td>
                            <td class="text-right">{{ number_format($t->principal_amount, 2) }}</td>
                            <td class="text-right">{{ number_format($t->interest_received, 2) }}</td>
                            <td class="text-right">{{ number_format($t->pending_interest, 2) }}</td>
                            <td class="text-right">{{ number_format($t->penalty_amount, 2) }}</td>
                            <td class="text-right">{{ number_format($t->renewal_received, 2) }}</td>
                            <td class="text-right">{{ number_format($t->renewal_given, 2) }}</td>
                            <td class="text-right">{{ number_format($t->notice_charge, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-light font-weight-bold">
                        <tr>
                            <td colspan="8" class="text-right">TOTAL:</td>
                            <td class="text-right">{{ number_format($transactions->sum('loan_amount'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('top_up_amount'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('principal_amount'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('interest_received'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('pending_interest'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('penalty_amount'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('renewal_received'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('renewal_given'), 2) }}</td>
                            <td class="text-right">{{ number_format($transactions->sum('notice_charge'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#transactionsTable').DataTable({
            "pageLength": 25,
            "order": [[0, "asc"]],
            "language": {
                "search": "Quick Filter:"
            },
            "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                   "<'row'<'col-sm-12'tr>>" +
                   "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        });
    });
</script>
@endsection
