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
                                <th>Principal:</th>
                                <td class="font-weight-bold text-primary">₹{{ number_format($loan->loan_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Scheme:</th>
                                <td>{{ $loan->scheme }}</td>
                            </tr>
                            <tr>
                                <th>Int. Rate:</th>
                                <td>{{ $interestRatePM }}% (PM)</td>
                            </tr>
                            <tr>
                                <th>Loan Date:</th>
                                <td>{{ $loan->loan_date->format('d-m-Y') }}</td>
                            </tr>
                            @if($lastPayment)
                            <tr class="table-info">
                                <th>Last Payment:</th>
                                <td>{{ $lastPayment->payment_date->format('d-m-Y') }}</td>
                            </tr>
                            @endif
                            <tr class="table-secondary">
                                <th>Total Days Due:</th>
                                <td>{{ $totalDaysDue }} Days</td>
                            </tr>
                            <tr class="table-success">
                                <th>Already Paid:</th>
                                <td>{{ $totalDaysPaid }} Days</td>
                            </tr>
                            <tr class="table-danger">
                                <th>Pending Days:</th>
                                <td>{{ $pendingDays }} Days</td>
                            </tr>
                        </table>
                        <hr>
                        <h6 class="font-weight-bold">Gold Packet:</h6>
                        <small>{{ $loan->goldPacket->packet_no }} ({{ $loan->goldPacket->net_weight }}g Net)</small>
                        <hr>
                        <h6 class="font-weight-bold">Photos at Loan Creation:</h6>
                        <div class="row text-center mt-2">
                            <div class="col-6">
                                <small class="d-block text-muted mb-1">Customer</small>
                                @if($loan->customer_photo_path && file_exists(public_path('storage/' . $loan->customer_photo_path)))
                                    <img src="{{ asset('storage/' . $loan->customer_photo_path) }}" alt="Customer" class="img-thumbnail" style="width:80px; height:80px; object-fit:cover;">
                                @elseif($loan->customer->customer_photo_path && file_exists(public_path('storage/' . $loan->customer->customer_photo_path)))
                                    <img src="{{ asset('storage/' . $loan->customer->customer_photo_path) }}" alt="Customer" class="img-thumbnail" style="width:80px; height:80px; object-fit:cover;">
                                @else
                                    <span class="text-muted small">No Photo</span>
                                @endif
                            </div>
                            <div class="col-6">
                                <small class="d-block text-muted mb-1">Gold Packet</small>
                                @if($loan->goldPacket->photos->isNotEmpty() && file_exists(public_path('storage/' . $loan->goldPacket->photos->first()->file_path)))
                                    <img src="{{ asset('storage/' . $loan->goldPacket->photos->first()->file_path) }}" alt="Gold" class="img-thumbnail" style="width:80px; height:80px; object-fit:cover;">
                                @else
                                    <span class="text-muted small">No Photo</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @if($loan->interestPayments->count() > 0)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-info">Interest Payment History</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped m-0" style="font-size: 0.85rem;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Total Due</th>
                                        <th>Paid</th>
                                        <th>Amt</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($loan->interestPayments as $history)
                                    <tr>
                                        <td>{{ $history->payment_date->format('d-m-Y') }}</td>
                                        <td>{{ $history->total_days_due ?? '-' }}d</td>
                                        <td>{{ $history->days_paid }}d</td>
                                        <td>₹{{ number_format($history->net_amount_paid, 0) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Closing Form Column -->
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Closing Payment Details</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.loan-closing.store', $loan->id) }}" method="POST" id="closingForm" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card border-light shadow-sm mb-3">
                                        <div class="card-body text-center">
                                            <h6 class="font-weight-bold mb-3">Customer Photo at Closing</h6>
                                            <div class="mb-3">
                                                <img id="customer_preview" src="{{ asset('images/placeholder-photo.png') }}" class="img-thumbnail" style="width:150px; height:150px; object-fit:cover;">
                                            </div>
                                            <div class="d-flex justify-content-center gap-2">
                                                <label class="btn btn-outline-primary btn-sm mb-0">
                                                    <i class="fa fa-upload"></i> Upload
                                                    <input type="file" name="customer_photo" hidden accept="image/*" onchange="previewFile(this, 'customer_preview', 'customer_photo_captured')">
                                                </label>
                                                <button type="button" class="btn btn-outline-success btn-sm webcam-trigger" data-title="Capture Customer Photo" data-preview="customer_preview" data-input="customer_photo_captured">
                                                    <i class="fa fa-camera"></i> Capture
                                                </button>
                                                <input type="hidden" name="customer_photo_captured" id="customer_photo_captured">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-light shadow-sm mb-3">
                                        <div class="card-body text-center">
                                            <h6 class="font-weight-bold mb-3">Gold Photo at Closing</h6>
                                            <div class="mb-3">
                                                <img id="gold_preview" src="{{ asset('images/placeholder-photo.png') }}" class="img-thumbnail" style="width:150px; height:150px; object-fit:cover;">
                                            </div>
                                            <div class="d-flex justify-content-center gap-2">
                                                <label class="btn btn-outline-primary btn-sm mb-0">
                                                    <i class="fa fa-upload"></i> Upload
                                                    <input type="file" name="gold_photo" hidden accept="image/*" onchange="previewFile(this, 'gold_preview', 'gold_photo_captured')">
                                                </label>
                                                <button type="button" class="btn btn-outline-success btn-sm webcam-trigger" data-title="Capture Gold Photo" data-preview="gold_preview" data-input="gold_photo_captured">
                                                    <i class="fa fa-camera"></i> Capture
                                                </button>
                                                <input type="hidden" name="gold_photo_captured" id="gold_photo_captured">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            
                            <h6 class="font-weight-bold mb-3">Payment Split (Must Equal Total Payable)</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Payment Date <span class="text-danger">*</span></label>
                                        <input type="date" name="payment_date" class="form-control" value="{{ $paymentDateStr }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Cash Amount (₹)</label>
                                        <input type="number" step="0.01" name="payment_cash" id="payment_cash" class="form-control payment-split" value="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Bank Amount (₹)</label>
                                        <input type="number" step="0.01" name="payment_bank" id="payment_bank" class="form-control payment-split" value="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Other Amount (₹)</label>
                                        <input type="number" step="0.01" name="payment_others" id="payment_others" class="form-control payment-split" value="0">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-warning" id="payment_split_alert" style="display:none;">
                                        <i class="fa fa-exclamation-triangle"></i> <strong>Payment Split Total:</strong> ₹<span id="split_total">0.00</span> 
                                        | <strong>Principle Amount:</strong> ₹<span id="expected_total">0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row bank-details" style="display:none;" id="bank_details_row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Bank Name</label>
                                        <input type="text" name="bank_name" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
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
                                        <strong>Total Days from Start:</strong> {{ $totalDaysDue }} Days<br>
                                        <strong>Pending Days to Charge:</strong> <span id="display_days" class="font-weight-bold">{{ $pendingDays }}</span> Days<br>
                                        <hr class="my-1">
                                        <strong>Applicable Interest Rate:</strong> {{ $interestRatePM }}%<br>
                                        @if($penaltyPercent > 0)
                                        <strong class="text-danger">Penalty Rate:</strong> {{ $penaltyPercent }}%
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- <div class="form-group row">
                                        <label class="col-sm-6 col-form-label">Principal Amount</label>
                                        <div class="col-sm-6"> -->
                                            <input type="hidden" step="0.01" name="principal_amount" id="principal_amount" class="form-control text-right" value="{{ $loan->loan_amount }}" readonly>
                                        <!-- </div>
                                    </div> -->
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
                            
                            <input type="hidden" name="days_paid" value="{{ $pendingDays }}">
                            <input type="hidden" name="total_days_due" value="{{ $totalDaysDue }}">

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.loan-closing.index') }}" class="btn btn-secondary btn-lg"><i class="fa fa-times-circle"></i> Cancel</a>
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

<!-- Webcam Modal -->
<div class="modal fade" id="webcamModal" tabindex="-1" aria-labelledby="webcamModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="webcamModalLabel"><i class="fa fa-camera"></i> <span id="modal_title_text">Capture Photo</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light">
                <div class="webcam-container position-relative mx-auto border rounded shadow-sm bg-white" style="width: 100%; max-width: 640px; aspect-ratio: 4/3; overflow: hidden;">
                    <video id="webcam_feed" autoplay playsinline class="w-100 h-100" style="object-fit: cover;"></video>
                    <div id="camera_loading" class="position-absolute top-50 start-50 translate-middle">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <canvas id="webcam_canvas" style="display:none;"></canvas>
                <div class="mt-3 text-muted small">
                    <i class="fa fa-info-circle"></i> Please ensure the subject is clearly visible in the frame.
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pb-4 bg-light">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="fa fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary px-4" id="capture_btn">
                    <i class="fa fa-camera-retro"></i> Capture & Use Photo
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function previewFile(input, previewId, hiddenInputId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
                // Clear captured base64 if a file is uploaded
                document.getElementById(hiddenInputId).value = "";
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    $(function() {
        $('input[name="payment_date"]').on('change', function() {
            let selectedDate = $(this).val();
            window.location.href = "{{ route('admin.loan-closing.create', $loan->id) }}?payment_date=" + selectedDate;
        });

        // Webcam Handling
        let stream = null;
        let currentPreviewId = null;
        let currentHiddenInputId = null;

        const webcamModal = new bootstrap.Modal(document.getElementById('webcamModal'));
        const webcamFeed = document.getElementById('webcam_feed');
        const webcamCanvas = document.getElementById('webcam_canvas');
        const captureBtn = document.getElementById('capture_btn');
        const cameraLoading = document.getElementById('camera_loading');

        $('.webcam-trigger').on('click', function() {
            $('#modal_title_text').text($(this).data('title'));
            currentPreviewId = $(this).data('preview');
            currentHiddenInputId = $(this).data('input');
            webcamModal.show();
        });

        document.getElementById('webcamModal').addEventListener('shown.bs.modal', async function () {
            cameraLoading.style.display = 'block';
            try {
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                        facingMode: "user"
                    } 
                });
                webcamFeed.srcObject = stream;
                webcamFeed.onloadedmetadata = () => {
                    cameraLoading.style.display = 'none';
                };
            } catch (err) {
                console.error("Webcam error:", err);
                alert("Could not access webcam: " + err.message + "\nPlease ensure you have given camera permissions.");
                webcamModal.hide();
            }
        });

        document.getElementById('webcamModal').addEventListener('hidden.bs.modal', function () {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            webcamFeed.srcObject = null;
        });

        captureBtn.addEventListener('click', function () {
            if (!stream) return;
            
            const context = webcamCanvas.getContext('2d');
            webcamCanvas.width = webcamFeed.videoWidth;
            webcamCanvas.height = webcamFeed.videoHeight;
            
            // Draw the current frame from the video onto the canvas
            context.drawImage(webcamFeed, 0, 0, webcamCanvas.width, webcamCanvas.height);
            
            // Convert canvas to base64
            const imageData = webcamCanvas.toDataURL('image/png');
            
            // Update preview and hidden input
            document.getElementById(currentPreviewId).src = imageData;
            document.getElementById(currentHiddenInputId).value = imageData;
            
            // Clear corresponding file input
            const fileInputName = currentPreviewId === 'customer_preview' ? 'customer_photo' : 'gold_photo';
            document.querySelector(`input[name="${fileInputName}"]`).value = "";
            
            // Close modal
            webcamModal.hide();
        });

        // Toggle Bank Details
        $('.payment-split').on('input', function() {
            let bank = parseFloat($('#payment_bank').val()) || 0;
             if (bank > 0) {
                $('#bank_details_row').show();
            } else {
                $('#bank_details_row').hide();
            }
            validatePaymentSum();
        });

        function calculateTotal() {
            let principal = parseFloat($('#principal_amount').val()) || 0;
            let interest = parseFloat($('#interest_amount').val()) || 0;
            let penalty = parseFloat($('#penalty_amount').val()) || 0;
            let waiver = parseFloat($('#waiver_amount').val()) || 0;
            
            let total = (principal + interest + penalty) - waiver;
            $('#total_paid').val(total.toFixed(2));
            
            // Auto-distribute to cash if no manual split entered yet
            let currentCash = parseFloat($('#payment_cash').val()) || 0;
            let currentBank = parseFloat($('#payment_bank').val()) || 0;
            let currentOther = parseFloat($('#payment_others').val()) || 0;
            let currentSum = currentCash + currentBank + currentOther;
            
            // If the split is empty or was matching the old total, update cash to new total
            if (currentSum === 0 || Math.abs(currentSum - parseFloat($('#total_paid').data('previous') || 0)) < 0.01) {
                $('#payment_cash').val(total.toFixed(2));
                $('#payment_bank').val('0');
                $('#payment_others').val('0');
            }
            
            // Store current total for next comparison
            $('#total_paid').data('previous', total);
            
            validatePaymentSum();
        }
        
        function validatePaymentSum() {
            let cash = parseFloat($('#payment_cash').val()) || 0;
            let bank = parseFloat($('#payment_bank').val()) || 0;
            let other = parseFloat($('#payment_others').val()) || 0;
            let totalPaid = parseFloat($('#total_paid').val()) || 0;
            
            let sum = cash + bank + other;
            
            // Update alert display
            $('#split_total').text(sum.toFixed(2));
            $('#expected_total').text(totalPaid.toFixed(2));
            
             // Allow small float diff
            if (Math.abs(sum - totalPaid) > 0.01) {
                $('#submitBtn').prop('disabled', true);
                $('#payment_split_alert').removeClass('alert-success').addClass('alert-warning').show();
                $('#total_paid').addClass('is-invalid text-danger');
            } else {
                $('#submitBtn').prop('disabled', false);
                $('#payment_split_alert').removeClass('alert-warning').addClass('alert-success').show();
                $('#total_paid').removeClass('is-invalid text-danger');
            }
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
