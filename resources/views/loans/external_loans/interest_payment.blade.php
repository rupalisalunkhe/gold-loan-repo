@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Pay Interest for External Loan: {{ $externalLoan->external_loan_no }}</h3>
                    <a href="{{ route('admin.external-loans.show', $externalLoan->id) }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to Details
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Record Payment</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Loan Summary:</strong><br>
                            Bank: {{ $externalLoan->bank_name }}<br>
                            Amount: ₹{{ number_format($externalLoan->loan_amount, 2) }}<br>
                            Interest Rate: {{ $externalLoan->interest_rate }}% Annual
                        </div>

                        <form action="{{ route('admin.external_loans.interest_payment.store', $externalLoan->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="amount_paid">Amount Paid (₹) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('amount_paid') is-invalid @enderror" id="amount_paid" name="amount_paid" value="{{ old('amount_paid') }}">
                                @error('amount_paid')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="payment_date">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}">
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="payment_mode">Payment Mode <span class="text-danger">*</span></label>
                                <select class="form-control @error('payment_mode') is-invalid @enderror" id="payment_mode" name="payment_mode">
                                    <option value="bank" {{ old('payment_mode') == 'bank' ? 'selected' : '' }}>Bank Transfer / NEFT</option>
                                    <option value="cash" {{ old('payment_mode') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="cheque" {{ old('payment_mode') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                    <option value="other" {{ old('payment_mode') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('payment_mode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="transaction_ref">Transaction Ref / Cheque No</label>
                                <input type="text" class="form-control @error('transaction_ref') is-invalid @enderror" id="transaction_ref" name="transaction_ref" value="{{ old('transaction_ref') }}">
                                @error('transaction_ref')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="remarks">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="3">{{ old('remarks') }}</textarea>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa fa-save"></i> Record Payment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
