@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Record Interest Payment</h3>
                    <a href="{{ route('admin.loans.interest_payment.index', $loan->id) }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to Collect Interest
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Loan Summary</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr><th>Loan No:</th><td>{{ $loan->loan_no }}</td></tr>
                            <tr><th>Customer:</th><td>{{ $loan->customer->name }}</td></tr>
                            <tr><th>Principal:</th><td class="text-primary font-weight-bold">₹{{ number_format($loan->loan_amount, 2) }}</td></tr>
                            <tr><th>Int. Rate:</th><td>{{ $interestRatePM }}% (Effective)</td></tr>
                            <tr><th>Loan Date:</th><td>{{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}</td></tr>
                            @if($lastPayment)
                                <tr class="table-info"><th>Last Payment:</th><td>{{ $lastPayment->payment_date->format('d-m-Y') }}</td></tr>
                            @endif
                            <tr class="table-secondary"><th>Total Days Due:</th><td>{{ $totalDaysDue }} Days</td></tr>
                            <tr class="table-success"><th>Already Paid:</th><td>{{ $totalDaysPaid }} Days</td></tr>
                            <tr class="table-danger"><th>Pending Days:</th><td>{{ $pendingDays }} Days</td></tr>
                            <tr class="table-warning"><th>Est. Interest:</th><td>₹{{ number_format($estimatedInterest, 2) }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Payment Details</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.loans.interest_payment.store', $loan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Payment Date <span class="text-danger">*</span></label>
                                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Payment Mode <span class="text-danger">*</span></label>
                                        <select name="payment_mode" id="payment_mode" class="form-control" required>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank Transfer</option>
                                            <option value="Online">Online / UPI</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row" id="bank_details_row" style="display: none;">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Bank Name</label>
                                        <input type="text" name="bank_name" class="form-control" placeholder="e.g. HDFC Bank">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Transaction Ref / UPI ID</label>
                                        <input type="text" name="transaction_ref" class="form-control" placeholder="UTR Number or UPI ID">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label>Check Attachment</label>
                                        <input type="file" name="attachment" class="form-control-file">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label>Interest Amount</label>
                                        <input type="number" step="0.01" name="interest_amount" id="interest_amount" class="form-control calc-field" value="{{ $estimatedInterest }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label>Waiver Amount</label>
                                        <input type="number" step="0.01" name="waiver_amount" id="waiver_amount" class="form-control calc-field" value="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Total Amount</label>
                                        <input type="number" step="0.01" name="total_amount_paid" id="total_amount_paid" class="form-control bg-light" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-success">Net Amount</label>
                                        <input type="number" step="0.01" name="net_amount_paid" id="net_amount_paid" class="form-control bg-light font-weight-bold text-success" readonly>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Pending Due Days</label>
                                        <input type="number" class="form-control bg-light" value="{{ $pendingDays }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Total Paying days Now</label>
                                        <input type="number" name="days_paid" class="form-control calc-field" value="{{ $pendingDays }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Pending Interest Amt</label>
                                        <input type="number" step="0.01" name="pending_interest_amount" id="pending_interest_amount" class="form-control" value="0">
                                    </div>
                                    <input type="hidden" name="total_days_due" class="form-control" value="{{ $totalDaysDue }}">
                                    <input type="hidden" id="estimated_interest" value="{{ $estimatedInterest }}">
                                    <input type="hidden" id="total_days_due_hidden" value="{{ $totalDaysDue }}">
                                    <input type="hidden" id="pending_days_hidden" value="{{ $pendingDays }}">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label>Remarks</label>
                                <textarea name="remarks" class="form-control" rows="2"></textarea>
                            </div>

                            <div class="text-right">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fa fa-save"></i> Save & Generate Receipt
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
$(document).ready(function () {

    function calculateTotals() {
        let interestPaid = parseFloat($('#interest_amount').val()) || 0;
        let waiverAmt = parseFloat($('#waiver_amount').val()) || 0;

        let estimatedInterest = parseFloat($('#estimated_interest').val()) || 0;
        let totalDaysDue = parseInt($('#total_days_due_hidden').val()) || 0;
        let pendingDays = parseInt($('#pending_days_hidden').val()) || 0;

        /* -------------------------
         | Per Day Interest
         --------------------------*/
        // Use pendingDays to calculate rate, because estimatedInterest corresponds to pendingDays
        let perDayInterest = pendingDays > 0
            ? estimatedInterest / pendingDays
            : 0;

        /* -------------------------
         | Days Paid Calculation
         --------------------------*/
        let daysPaid = perDayInterest > 0
            ? interestPaid / perDayInterest
            : 0;

        daysPaid = Math.floor(daysPaid);
        
        if (daysPaid < 0) daysPaid = 0;

        /* -------------------------
         | Pending Days & Interest
         --------------------------*/
        // Here pendingDays means "Remaining Pending After This Payment"
        // Original Pending - Paid Now
        let remainingPendingDays = pendingDays - daysPaid;
        let remainingPendingInterest = remainingPendingDays * perDayInterest;
        if(remainingPendingInterest < 0) remainingPendingInterest = 0;

        /* -------------------------
         | Total & Net Amount
         --------------------------*/
        let totalPaid = interestPaid;
        let netPaid = totalPaid - waiverAmt;

        /* -------------------------
         | Set Values
         --------------------------*/
        $('#total_amount_paid').val(totalPaid.toFixed(2));
        $('#net_amount_paid').val(netPaid.toFixed(2));

        $('input[name="days_paid"]').val(daysPaid);
        $('#pending_interest_amount').val(remainingPendingInterest.toFixed(2));
    }

    $('.calc-field').on('input', calculateTotals);
    calculateTotals();

    $('#payment_mode').change(function () {
        if ($(this).val() !== 'Cash') {
            $('#bank_details_row').slideDown();
        } else {
            $('#bank_details_row').slideUp();
            $('input[name="bank_name"]').val('');
            $('input[name="transaction_ref"]').val('');
        }
    });
});
</script>


@endsection
