@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>New Interest Payment</h3>
                    <a href="{{ route('admin.loans.interest_payment.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Interest List
                    </a>
                </div>
            </div>
        </div>

        <!-- Section 1: Loan Selection (Recording New Payment) -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-info">
                    <div class="card-header py-3 bg-info text-white">
                        <h6 class="m-0 font-weight-bold">Select Disbursed Loan to Record Interest</h6>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-md-9">
                                <label class="font-weight-bold text-dark">Search Loan No or Customer Name <span class="text-danger">*</span></label>
                                <select id="loan_id" class="form-control select2-loan" style="width: 100%;">
                                    <option value="">-- Search Loan No or Customer Name --</option>
                                    @foreach($loans as $loan)
                                        <option value="{{ $loan->id }}">
                                            {{ $loan->loan_no }} | {{ $loan->customer->name }} (KYC: {{ $loan->customer->kyc_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mt-3 mt-md-0">
                                <button type="button" id="btn-proceed" class="btn btn-primary btn-block py-2">
                                    Proceed <i class="fa fa-arrow-right ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        if($.fn.select2) {
            $('.select2-loan').select2({
                placeholder: "Search Loan No or Customer Name",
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
