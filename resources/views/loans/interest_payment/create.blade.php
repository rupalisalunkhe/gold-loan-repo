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
                                        <label class="font-weight-bold">Payment Date <span class="text-danger">*</span></label>
                                        <input type="date" name="payment_date" class="form-control" value="{{ $paymentDateStr }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Attachment</label>
                                        <input type="file" name="attachment" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Interest Amount</label>
                                        <input type="number" step="0.01" name="interest_amount" id="interest_amount" class="form-control calc-field" value="{{ $estimatedInterest }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Principal Paid Amount</label>
                                        <input type="number" step="0.01" name="principal_paid_amount" id="principal_paid_amount" class="form-control calc-field" value="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Renewal Amount</label>
                                        <input type="number" step="0.01" name="renewal_amount" id="renewal_amount" class="form-control calc-field" value="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Waiver Amount</label>
                                        <input type="number" step="0.01" name="waiver_amount" id="waiver_amount" class="form-control calc-field" value="0">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Total Amount</label>
                                        <input type="number" step="0.01" name="total_amount_paid" id="total_amount_paid" class="form-control bg-light" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-success">Net Amount</label>
                                        <input type="number" step="0.01" name="net_amount_paid" id="net_amount_paid" class="form-control bg-light font-weight-bold text-success" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-3  border rounded shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                                    <h6 class="font-weight-bold m-0"><i class="fa fa-money"></i> Payment Distribution (Cash and Bank)</h6>
                                    <div class="allocation-summary">
                                        <span class="badge badge-info p-2">Total Allocated: ₹<span id="total_allocated_display">0.00</span></span>
                                        <span id="allocation_warning" class="badge badge-danger p-2" style="display: none;">Uneven allocation!</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Cash Amount</label>
                                            <input type="number" step="0.01" name="payment_cash" id="payment_cash" class="form-control payment-dist" value="0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Bank Amount</label>
                                            <input type="number" step="0.01" name="payment_bank" id="payment_bank" class="form-control payment-dist" value="0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Other Amount</label>
                                            <input type="number" step="0.01" name="payment_others" id="payment_others" class="form-control payment-dist" value="0">
                                        </div>
                                    </div>

                                     <div class="row mt-3" id="bank_details_row" style="display: none;">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="font-weight-bold">Bank Name</label>
                                                <input type="text" name="bank_name" class="form-control" placeholder="e.g. HDFC Bank">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="font-weight-bold">Transaction Ref / UPI ID</label>
                                                <input type="text" name="transaction_ref" class="form-control" placeholder="UTR Number or UPI ID">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Pending Due Days</label>
                                        <input type="number" class="form-control bg-light" value="{{ $pendingDays }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Total Paying days Now</label>
                                        <input type="number" name="days_paid" class="form-control calc-field" value="{{ $pendingDays }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold">Pending Interest Amt</label>
                                        <input type="number" step="0.01" name="pending_interest_amount" id="pending_interest_amount" class="form-control" value="0">
                                    </div>
                                    <input type="hidden" name="total_days_due" class="form-control" value="{{ $totalDaysDue }}">
                                    <input type="hidden" id="estimated_interest" value="{{ $estimatedInterest }}">
                                    <input type="hidden" id="total_days_due_hidden" value="{{ $totalDaysDue }}">
                                    <input type="hidden" id="pending_days_hidden" value="{{ $pendingDays }}">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Remarks</label>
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
    // Reload page when payment date changes to recalculate days and interest
    $('input[name="payment_date"]').on('change', function() {
        let selectedDate = $(this).val();
        window.location.href = "{{ route('admin.loans.interest_payment.create', $loan->id) }}?payment_date=" + selectedDate;
    });

    function calculateTotals() {
        let interestPaid = parseFloat($('#interest_amount').val()) || 0;
        let principalPaid = parseFloat($('#principal_paid_amount').val()) || 0;
        let renewalAmount = parseFloat($('#renewal_amount').val()) || 0;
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
        let totalPaid = interestPaid + principalPaid + renewalAmount;
        let netPaid = totalPaid - waiverAmt;

        /* -------------------------
         | Set Values
         --------------------------*/
        $('#total_amount_paid').val(totalPaid.toFixed(2));
        $('#net_amount_paid').val(netPaid.toFixed(2));

        // Auto-allocate to Cash if no distribution is set
        let currentCash = parseFloat($('#payment_cash').val()) || 0;
        let currentBank = parseFloat($('#payment_bank').val()) || 0;
        let currentOther = parseFloat($('#payment_others').val()) || 0;
        
        if (currentCash === 0 && currentBank === 0 && currentOther === 0) {
            $('#payment_cash').val(netPaid.toFixed(2));
        }

        $('input[name="days_paid"]').val(daysPaid);
        $('#pending_interest_amount').val(remainingPendingInterest.toFixed(2));

        updateAllocationSummary();
    }

    function updateAllocationSummary() {
        let netPaid = parseFloat($('#net_amount_paid').val()) || 0;
        let pCash = parseFloat($('#payment_cash').val()) || 0;
        let pBank = parseFloat($('#payment_bank').val()) || 0;
        let pOther = parseFloat($('#payment_others').val()) || 0;

        let totalAllocated = pCash + pBank + pOther;
        $('#total_allocated_display').text(totalAllocated.toFixed(2));

        if (totalAllocated !== netPaid) {
            $('#allocation_warning').show();
            $('#total_allocated_display').closest('.badge').removeClass('badge-info').addClass('badge-warning');
        } else {
            $('#allocation_warning').hide();
            $('#total_allocated_display').closest('.badge').removeClass('badge-warning').addClass('badge-info');
        }
    }

    $('.calc-field').on('input', calculateTotals);
    $('.payment-dist').on('input', updateAllocationSummary);
    
    calculateTotals();

    // Show/Hide bank details based on Bank Amount
    $('#payment_bank').on('input', function() {
        let bankAmt = parseFloat($(this).val()) || 0;
        if (bankAmt > 0) {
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
