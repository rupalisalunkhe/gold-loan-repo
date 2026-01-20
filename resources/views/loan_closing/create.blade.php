@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="mb-4">Close Loan: {{ $loan->loan_no }}</h3>
            </div>
        </div>

        <div class="row">
            <!-- Loan Details Column -->
            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Loan Details</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th>Customer:</th>
                                <td>{{ $loan->customer->name }} ({{ $loan->customer->kyc_id }})</td>
                            </tr>
                            <tr>
                                <th>App No:</th>
                                <td>{{ $loan->application_no }}</td>
                            </tr>
                            <tr>
                                <th>Loan Date:</th>
                                <td>{{ $loan->loan_date->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th>Principal:</th>
                                <td class="font-weight-bold text-primary">₹{{ number_format($loan->loan_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Last Payment:</th>
                                <td>{{ $lastPayment ? $lastPayment->payment_date->format('d-m-Y') : 'None' }}</td>
                            </tr>
                        </table>
                        <hr>
                        <h6 class="font-weight-bold">Gold Packet:</h6>
                        <small>{{ $loan->goldPacket->packet_no }} ({{ $loan->goldPacket->net_weight }}g Net)</small>
                    </div>
                </div>
            </div>

            <!-- Closing Form Column -->
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Closing Payment Details</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.loan-closing.store', $loan->id) }}" method="POST" id="closingForm">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Payment Date</label>
                                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Payment Mode</label>
                                        <select name="payment_mode" id="payment_mode" class="form-control" required>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Renewal">Other (Renew)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 bank-details" style="display:none;">
                                    <div class="form-group">
                                        <label>Bank Name</label>
                                        <input type="text" name="bank_name" class="form-control">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row bank-details" style="display:none;">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Transaction Reference</label>
                                        <input type="text" name="transaction_ref" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <hr>
                            
                            <!-- Calculations -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <strong>Actual Days Partial:</strong> {{ $daysDueActual }} Days<br>
                                        <strong>Charged Days (Total):</strong> <span id="display_days" class="font-weight-bold">{{ $chargedDays }}</span> Days<br>
                                        <hr class="my-1">
                                        <strong>Applicable Interest Rate:</strong> {{ $applicableRate }}%<br>
                                        @if($penaltyPercent > 0)
                                        <strong class="text-danger">Penalty Rate:</strong> {{ $penaltyPercent }}%
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <label class="col-sm-6 col-form-label">Principal Amount</label>
                                        <div class="col-sm-6">
                                            <input type="number" step="0.01" name="principal_amount" id="principal_amount" class="form-control text-right" value="{{ $loan->loan_amount }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-6 col-form-label">Interest Amount</label>
                                        <div class="col-sm-6">
                                            <input type="number" step="0.01" name="interest_amount" id="interest_amount" class="form-control text-right" value="{{ $interestAmount }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-6 col-form-label text-danger">Penalty Amount</label>
                                        <div class="col-sm-6">
                                            <input type="number" step="0.01" name="penalty_amount" id="penalty_amount" class="form-control text-right is-invalid" value="{{ $penaltyAmount }}">
                                            <small class="text-danger" id="penalty_msg">Validate Penalty!</small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-6 col-form-label">Waiver / Discount (-)</label>
                                        <div class="col-sm-6">
                                            <input type="number" step="0.01" name="waiver_amount" id="waiver_amount" class="form-control text-right" value="0">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group row">
                                        <label class="col-sm-6 col-form-label font-weight-bold">Total Payble</label>
                                        <div class="col-sm-6">
                                            <input type="number" step="0.01" name="total_paid" id="total_paid" class="form-control text-right font-weight-bold bg-light" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Remarks</label>
                                <textarea name="remarks" class="form-control" rows="2"></textarea>
                            </div>
                            
                            <input type="hidden" name="days_due" value="{{ $chargedDays }}">

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.loan-closing.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-danger btn-lg" id="submitBtn">
                                    <i class="fa fa-check-circle"></i> Close Loan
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
    $(function() {
        // Toggle Bank Details
        $('#payment_mode').change(function() {
            if ($(this).val() === 'Bank') {
                $('.bank_details').show();
            } else {
                $('.bank_details').hide();
            }
            
            // Allow Renewal logic if needed (e.g. change button text)
            if ($(this).val() === 'Renewal') {
                $('#submitBtn').html('<i class="fa fa-sync"></i> Close & Renew');
                $('#submitBtn').removeClass('btn-danger').addClass('btn-warning');
            } else {
                $('#submitBtn').html('<i class="fa fa-check-circle"></i> Close Loan');
                $('#submitBtn').removeClass('btn-warning').addClass('btn-danger');
            }
        });

        function calculateTotal() {
            let principal = parseFloat($('#principal_amount').val()) || 0;
            let interest = parseFloat($('#interest_amount').val()) || 0;
            let penalty = parseFloat($('#penalty_amount').val()) || 0;
            let waiver = parseFloat($('#waiver_amount').val()) || 0;
            
            let total = (principal + interest + penalty) - waiver;
            $('#total_paid').val(total.toFixed(2));
        }

        $('#interest_amount, #penalty_amount, #waiver_amount').on('input', calculateTotal);
        
        // Initial Calculation
        calculateTotal();

        // Penalty Validation Warning
        $('#penalty_amount').on('input', function() {
           let val = parseFloat($(this).val()) || 0;
           let calculated = {{ $penaltyAmount }};
           if (val < calculated) {
               $('#penalty_msg').text('Warning: Lower than calculated penalty.');
               $(this).addClass('is-invalid');
           } else {
               $('#penalty_msg').text('');
               $(this).removeClass('is-invalid');
           }
           calculateTotal();
        });
    });
</script>
@endsection
