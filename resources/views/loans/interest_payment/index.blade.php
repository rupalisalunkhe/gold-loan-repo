@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Collect Interest</h3>
                </div>
            </div>
        </div>

        <!-- Section 1: Loan Selection (Recording New Payment) -->
        <div class="row justify-content-center mb-2">
            <div class="col-md-8">
                <div class="card shadow border-info">
                    <div class="card-header py-3 bg-info text-white">
                        <h6 class="m-0 font-weight-bold">Step 1: Select Loan to Record New Payment</h6>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-md-9">
                                <label class="font-weight-bold">Search Loan / Customer <span class="text-danger">*</span></label>
                                <select id="loan_id" class="form-control select2-loan">
                                    <option value="">-- Search Loan No or Customer Name --</option>
                                    @foreach($loans as $loan)
                                        <option value="{{ $loan->id }}">
                                            {{ $loan->loan_no }} | {{ $loan->customer->name }} (KYC: {{ $loan->customer->kyc_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="btn-proceed" class="btn btn-primary btn-block py-2">
                                    Proceed <i class="fa fa-arrow-right ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Filters -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-light border-bottom">
                         <h6 class="m-0 font-weight-bold text-dark">Filter Interest History</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.loans.interest_payment.index') }}" method="GET" class="row">
                            <div class="col-md-3 mb-3">
                                <label class="small font-weight-bold uppercase">Customer</label>
                                <select name="customer_id" class="form-control select2-filter">
                                    <option value="">-- All Customers --</option>
                                    @foreach($customers as $cust)
                                        <option value="{{ $cust->id }}" {{ request('customer_id') == $cust->id ? 'selected' : '' }}>
                                            {{ $cust->name }} | {{ $cust->mobile_number }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="small font-weight-bold uppercase">Loan No</label>
                                <select name="loan_id" class="form-control select2-filter">
                                    <option value="">-- All Loans --</option>
                                    @foreach($loans as $loanItem)
                                        <option value="{{ $loanItem->id }}" {{ request('loan_id') == $loanItem->id ? 'selected' : '' }}>
                                            {{ $loanItem->loan_no }} ({{ $loanItem->customer->name }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="small font-weight-bold uppercase">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="small font-weight-bold uppercase">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-2 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-dark btn-block">
                                    <i class="fa fa-filter"></i> Apply
                                </button>
                                <a href="{{ route('admin.loans.interest_payment.index') }}" class="btn btn-light ml-1">
                                    <i class="fa fa-refresh"></i>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: History Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-dark text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Interest Payment History</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Receipt No</th>
                                        <th>Payment Date</th>
                                        <th>Loan No</th>
                                        <th>Customer Name</th>
                                        <th>Days Paid</th>
                                        <th>Pending Days</th>
                                        <th>Int. Amount</th>
                                        <th>Prin. Paid</th>
                                        <th>Total Paid</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPayments as $payment)
                                    <tr>
                                        <td class="font-weight-bold">{{ $payment->receipt_no }}</td>
                                        <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                                        <td>{{ $payment->loan->loan_no }}</td>
                                        <td>{{ $payment->loan->customer->name }}</td>
                                        <td>{{ $payment->days_paid }} Days</td>
                                        <td class="text-danger font-weight-bold">
                                            @php
                                                // Calculate cumulative paid including this payment
                                                $totalPaidSoFar = $payment->loan->interestPayments
                                                    ->where('id', '<=', $payment->id)
                                                    ->sum('days_paid');
                                            @endphp
                                            {{ max(0, $payment->total_days_due - $totalPaidSoFar) }} Days
                                        </td>
                                        <td>₹{{ number_format($payment->interest_amount, 2) }}</td>
                                        <td>₹{{ number_format($payment->principal_paid_amount, 2) }}</td>
                                        <td class="font-weight-bold text-success">₹{{ number_format($payment->net_amount_paid, 2) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.interest_payments.print', $payment->id) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Print Receipt">
                                                <i class="fa fa-print"></i>
                                            </a>
                                            <a href="{{ route('admin.loans.show', $payment->loan_id) }}" class="btn btn-sm btn-outline-primary" title="Details">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5 text-muted">No interest payment records found for the selected filters.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($recentPayments->hasPages())
                    <div class="card-footer py-2">
                        {{ $recentPayments->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script>
    $(document).ready(function() {
        if($.fn.select2) {
            $('.select2-loan').select2({
                placeholder: "Search Loan No or Customer Name",
                allowClear: true,
                width: '100%'
            });

            $('.select2-filter').select2({
                placeholder: "Search by Customer Name",
                allowClear: true,
                width: '100%'
            });
        }

        $('#btn-proceed').on('click', function() {
            let loanId = $('#loan_id').val();
            if(!loanId) {
                if(typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'center',
                        icon: 'warning',
                        title: 'Please Select A Loan No First.',
                        showConfirmButton: false,
                        timer: 3000,
                        
                    });
                } else {
                    alert('Please Select A Loan No First.');
                }
                return;
            }

            let url = "{{ route('admin.loans.interest_payment.create', ':id') }}";
            window.location.href = url.replace(':id', loanId);
        });
    });
</script>
@endsection
@endsection
