@extends('layouts.master')

@section('title', 'New Gold Loan Application')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">New Gold Loan Application</h3>
                    <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>

                <div class="alert alert-info text-black">
                    <strong>Today's Gold Rates (per gram):</strong><br>

                    24K:
                    @if(!empty($goldRates[24]))
                    ₹{{ number_format($goldRates[24]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    22K:
                    @if(!empty($goldRates[22]))
                    ₹{{ number_format($goldRates[22]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    21K:
                    @if(!empty($goldRates[21]))
                    ₹{{ number_format($goldRates[21]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    20K:
                    @if(!empty($goldRates[20]))
                    ₹{{ number_format($goldRates[20]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    18K:
                    @if(!empty($goldRates[18]))
                    ₹{{ number_format($goldRates[18]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                </div>

            </div>
        </div>
            
        @if(isset($renewOldLoanNo))
        <div class="col-lg-12 mb-2">
             <div class="alert alert-warning border-left-warning shadow-sm">
                <i class="fa fa-sync"></i> <strong>Renewal Mode:</strong> You are creating a new loan to renew/top-up closed loan <strong>{{ $renewOldLoanNo }}</strong>.
             </div>
        </div>
        @endif

        <form action="{{ route('admin.loans.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Customer & Loan Details Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Customer & Loan Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Loan Application No. <small class="text-danger">(Optional)</small></label>
                                    <input type="text" name="application_no" id="application_no" value="{{ old('application_no') }}" 
                                        class="form-control @error('application_no') is-invalid @enderror" 
                                        placeholder="Leave blank to auto-generate">
                                    <div class="invalid-feedback" id="app_no_error"></div>
                                    <small class="form-text text-muted">For old data entry only</small>
                                    @error('application_no')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Loan No. <span class="text-danger">*</span></label>
                                    <input type="text" name="loan_no" id="loan_no" value="{{ old('loan_no') }}" 
                                        class="form-control @error('loan_no') is-invalid @enderror" 
                                        placeholder="Enter Loan No" >
                                    <div class="invalid-feedback" id="loan_no_error"></div>
                                    @error('loan_no')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Loan Date <small class="text-danger">*</small></label>
                                    <input type="date" name="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}" class="form-control @error('loan_date') is-invalid @enderror">
                                    @error('loan_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Selected Employee <span class="text-danger">*</span></label>
                                    <select name="employee_id" class="form-control  @error('employee_id') is-invalid @enderror">
                                        <option value="">-- Choose Employee --</option>
                                        @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }} ({{ $employee->emp_code }})
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('employee_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Select Customer <span class="text-danger">*</span></label>
                                    <select name="customer_id" class="form-control select2 @error('customer_id') is-invalid @enderror">
                                        <option value="">-- Choose Customer --</option>
                                        @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                            {{ (old('customer_id') == $customer->id || (isset($preSelectedCustomer) && $preSelectedCustomer->id == $customer->id)) ? 'selected' : '' }}>
                                            {{ $customer->name }} | {{ $customer->mobile_number }} | Aadhaar: {{ $customer->aadhaar_number }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Scheme <span class="text-danger">*</span></label>
                                    <select name="scheme" id="scheme_select" class="form-control @error('scheme') is-invalid @enderror">
                                        <option value="">-- Select Scheme --</option>
                                        @foreach($schemes as $schemeItem)
                                            <option value="{{ $schemeItem->scheme_name }}"
                                                data-rate="{{ $schemeItem->monthly_interest_rate }}"
                                                data-tenure="{{ $schemeItem->tenure_days }}"
                                                data-min-interest-days="{{ $schemeItem->min_interest_days }}"
                                                data-min-amount="{{ $schemeItem->min_loan_amount }}"
                                                data-max-amount="{{ $schemeItem->max_loan_amount }}" 
                                                {{ old('scheme') == $schemeItem->scheme_name ? 'selected' : '' }}>
                                                {{ $schemeItem->scheme_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('scheme')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Loan Tenure (Months) <span class="text-danger">*</span></label>
                                    <input type="number" name="duration_months" value="{{ old('duration_months', 30) }}"
                                        min="1" max="36" class="form-control @error('duration_months') is-invalid @enderror">
                                    @error('duration_months')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Interest Rate /per month (%) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="interest_rate" value="{{ old('interest_rate') }}"
                                        class="form-control @error('interest_rate') is-invalid @enderror">
                                    @error('interest_rate')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Interest Payment Frequency <span class="text-danger">*</span></label>
                                    <input type="text" name="interest_payment_frequency" value="MONTHLY" class="form-control" readonly>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Min. Interest Days(1st Month)<span class="text-danger">*</span></label>
                                    <input type="number" name="min_interest_days" id="min_interest_days" min="0" class="form-control" value="{{ old('min_interest_days') }}" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Requested Loan Amount (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="requested_amount" id="requested_amount" class="form-control @error('requested_amount') is-invalid @enderror" value="{{ old('requested_amount') }}" >
                                    <small class="form-text text-muted" id="amount_help_text">Max ~75% of total valuation</small>
                                    <div class="invalid-feedback" id="amount_error"></div>
                                    @error('requested_amount')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Borrower Type <span class="text-danger">*</span></label>
                                    <select name="borrower_type" class="form-control">
                                        <option value="EXISTING" {{ old('borrower_type') == 'EXISTING' ? 'selected' : '' }}>EXISTING</option>
                                        <option value="NEW" {{ old('borrower_type') == 'NEW' ? 'selected' : '' }}>NEW</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="font-weight-bold">Purpose Of Loan <span class="text-danger">*</span></label>
                                    <input type="text" name="purpose_of_loan" class="form-control" value="{{ old('purpose_of_loan', 'PERSONAL') }}" >
                                    @error('purpose_of_loan')
                                    <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Renewal Old Loan No. <small class="text-muted">(Optional)</small></label>
                                    <input type="text" name="renewal_old_loan_number" class="form-control" value="{{ old('renewal_old_loan_number', $renewOldLoanNo ?? '') }}" placeholder="Enter old loan number if renewal">
                                    @error('renewal_old_loan_number')
                                    <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                        
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Locking Days <span class="text-danger">*</span></label>
                                    <input type="number" name="locking_days" class="form-control @error('locking_days') is-invalid @enderror" value="{{ old('locking_days', 30) }}">
                                    @error('locking_days')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>    
                        </div>
                        <div class="col-md-2">
                            <h5 class="mb-0">Customer Photo</h5>
                            <div class="row justify-content-center">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <img id="customer_preview" src="{{ asset('images/placeholder-photo.png') }}" class="img-thumbnail" style="width:200px; height:150px; object-fit:cover;">
                                    </div>
                                    <div class="d-flex flex-column align-items-center gap-2" >
                                        <label class="btn btn-outline-primary btn-sm w-100">
                                            <i class="fa fa-upload"></i> Upload
                                            <input type="file" name="customer_photo" hidden accept="image/*" onchange="previewFile(this, 'customer_preview', 'customer_photo_captured')">
                                        </label>
                                        <button type="button" class="btn btn-outline-success btn-sm w-100 webcam-trigger" data-title="Capture Customer Photo" data-preview="customer_preview" data-input="customer_photo_captured">
                                            <i class="fa fa-camera"></i> Capture
                                        </button>
                                        <input type="hidden" name="customer_photo_captured" id="customer_photo_captured">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gold Items Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white py-3">
                    <h5 class="mb-0">Gold Ornaments Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="gold-items-table">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Gold Ornament</th>
                                    <th>No. of Items</th>
                                    <th>Gross Wt (g)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="items[0][ornament]" class="form-control" 
                                               value="{{ old('items.0.ornament') }}" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][count]" min="1" 
                                               value="{{ old('items.0.count', 1) }}" class="form-control" required>
                                    </td>
                                    <td>
                                        <input type="number" step="0.001" name="items[0][gross_weight]" 
                                               class="form-control gross-wt" 
                                               value="{{ old('items.0.gross_weight') }}" required>
                                        
                                        <!-- Hidden Inputs/Defaults - only once -->
                                        <input type="hidden" name="items[0][stone_deduction]" class="stone-ded" value="0">
                                        <input type="hidden" name="items[0][impurity]" class="impurity" value="0">
                                        <input type="hidden" name="items[0][net_weight]" class="net-wt" value="">
                                        <input type="hidden" name="items[0][carat]" class="carat-select" value="22">
                                        <input type="hidden" name="items[0][rate_per_gram]" class="rate-per-gram">
                                        <input type="hidden" name="items[0][valuation]" class="valuation">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm remove-row">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="text-right d-flex justify-content-end">
                            <button type="button" id="add-row" class="btn btn-dark btn-sm mt-2">
                                + Add Item
                            </button>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label class="font-weight-bold">Upload Photos (Common for all items) <span class="text-danger">*</span></label>
                        <input type="file" name="photos[]" multiple class="form-control-file">
                    </div>
                </div>

                <div class="card-footer">
                    <div class="text-right ml-4">
                        <button type="submit" name="action" value="draft" class="btn btn-warning px-5 ml-4">
                            <i class="fa fa-window-restore" aria-hidden="true"></i> Save as Draft
                        </button>
                        <button type="submit" name="action" value="submit" class="btn btn-success px-5 ml-4">
                            <i class="fa fa-check-square" aria-hidden="true"></i> Submit
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Webcam Modal -->
<div class="modal fade" id="webcamModal" tabindex="-1" aria-labelledby="webcamModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="webcamModalLabel"><i class="fa fa-camera"></i> <span id="modal_title_text">Capture Photo</span></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center bg-light">
                <div class="webcam-container position-relative mx-auto border rounded shadow-sm bg-white" style="width: 100%; max-width: 640px; aspect-ratio: 4/3; overflow: hidden;">
                    <video id="webcam_feed" autoplay playsinline class="w-100 h-100" style="object-fit: cover;"></video>
                    <div id="camera_loading" class="position-absolute top-50 start-50 translate-middle">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
                <canvas id="webcam_canvas" style="display:none;"></canvas>
                <div class="mt-3 text-muted small">
                    <i class="fa fa-info-circle"></i> Please ensure the subject is clearly visible in the frame.
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pb-4 bg-light">
                <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">
                    <i class="fa fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary px-4" id="capture_btn">
                    <i class="fa fa-camera-retro"></i> Capture & Use Photo
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Gold rates from controller
const goldRates = @json($goldRates);

// Monotonically increasing index - no reindexing needed
let nextItemIndex = 1;

document.getElementById('add-row').addEventListener('click', function() {
    const tbody = document.querySelector('#gold-items-table tbody');
    const index = nextItemIndex++;

    const row = document.createElement('tr');
    row.innerHTML = `
        <td><input type="text" name="items[${index}][ornament]" class="form-control" required></td>
        <td><input type="number" name="items[${index}][count]" value="1" min="1" class="form-control" required></td>
        <td>
            <input type="number" step="0.001" name="items[${index}][gross_weight]" class="form-control gross-wt" required>
            <input type="hidden" name="items[${index}][stone_deduction]" class="stone-ded" value="0">
            <input type="hidden" name="items[${index}][impurity]" class="impurity" value="0">
            <input type="hidden" name="items[${index}][net_weight]" class="net-wt" value="">
            <input type="hidden" name="items[${index}][carat]" class="carat-select" value="22">
            <input type="hidden" name="items[${index}][rate_per_gram]" class="rate-per-gram">
            <input type="hidden" name="items[${index}][valuation]" class="valuation">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm remove-row">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(row);
    attachRowEvents(row);

    // Set default rate for new row
    const rateInput = row.querySelector('.rate-per-gram');
    if (rateInput) {
        rateInput.value = (goldRates[22] || 0).toLocaleString('en-IN');
    }

    calculateTotals();
});

function attachRowEvents(row) {
    const grossInput = row.querySelector('.gross-wt');
    if (grossInput) {
        grossInput.addEventListener('input', calculateRow);
    }

    row.querySelector('.remove-row')?.addEventListener('click', () => {
        const tbody = document.querySelector('#gold-items-table tbody');
        if (tbody.querySelectorAll('tr').length > 1) {
            row.remove();
            calculateTotals();
            // NO reindexRows() - this fixes the array issue
        } else {
            alert('At least one item is required.');
        }
    });
}

function calculateRow() {
    const row = this.closest('tr');
    if (!row) return;

    const gross = parseFloat(row.querySelector('.gross-wt').value) || 0;
    const stone = parseFloat(row.querySelector('.stone-ded').value) || 0;
    const impurity = parseFloat(row.querySelector('.impurity').value) || 0;

    const carat = 22;
    const rate = goldRates[carat] || 0;
    row.querySelector('.rate-per-gram').value = rate.toLocaleString('en-IN');

    const net = Math.max(0, gross - stone - impurity);
    row.querySelector('.net-wt').value = net.toFixed(3);

    const valuation = net * rate;
    row.querySelector('.valuation').value = Math.round(valuation).toLocaleString('en-IN');

    calculateTotals();
}

function calculateTotals() {
    let gross = 0, net = 0, val = 0;
    document.querySelectorAll('#gold-items-table tbody tr').forEach(row => {
        gross += parseFloat(row.querySelector('.gross-wt').value) || 0;
        net += parseFloat(row.querySelector('.net-wt').value) || 0;
        const valuationStr = row.querySelector('.valuation').value || '0';
        val += parseFloat(valuationStr.replace(/,/g, '')) || 0;
    });
    // document.getElementById('total-gross').textContent = gross.toFixed(3);
    // document.getElementById('total-net').textContent = net.toFixed(3);
    // document.getElementById('total-valuation').textContent = val.toLocaleString('en-IN');
}

// Initialize existing rows
document.querySelectorAll('#gold-items-table tbody tr').forEach(row => {
    attachRowEvents(row);
    const grossInput = row.querySelector('.gross-wt');
    if (grossInput && grossInput.value) {
        calculateRow.call(grossInput);
    }
});

calculateTotals();
</script>

<script>
    const schemeSelect = document.getElementById('scheme_select');
    const amountInput = document.getElementById('requested_amount');
    const amountHelpText = document.getElementById('amount_help_text');
    const amountError = document.getElementById('amount_error');

    schemeSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const rate = selectedOption.getAttribute('data-rate');
            const tenureDays = selectedOption.getAttribute('data-tenure');
            const minInterestDays = selectedOption.getAttribute('data-min-interest-days');
            const minAmount = parseFloat(selectedOption.getAttribute('data-min-amount')) || 0;
            const maxAmount = parseFloat(selectedOption.getAttribute('data-max-amount')) || 0;
            
            if(rate) {
                document.querySelector('input[name="interest_rate"]').value = rate;
            }
            
            if(tenureDays) {
                const months = Math.round(tenureDays / 30);
                document.querySelector('input[name="duration_months"]').value = months > 0 ? months : 1; 
            }

            if(minInterestDays) {
                document.getElementById('min_interest_days').value = minInterestDays;
            } else {
                document.getElementById('min_interest_days').value = 0;
            }

            amountInput.setAttribute('data-min', minAmount);
            amountInput.setAttribute('data-max', maxAmount);
            amountHelpText.textContent = `Range: ₹${minAmount.toLocaleString('en-IN')} - ₹${maxAmount.toLocaleString('en-IN')} `;
            
            if(amountInput.value) validateAmount();
        }
    });

    amountInput.addEventListener('input', validateAmount);

    function validateAmount() {
        const val = parseFloat(amountInput.value) || 0;
        const min = parseFloat(amountInput.getAttribute('data-min')) || 0;
        const max = parseFloat(amountInput.getAttribute('data-max')) || Infinity;

        if (val < min || val > max) {
            amountInput.classList.add('is-invalid');
            amountError.textContent = `Amount must be between ₹${min.toLocaleString('en-IN')} and ₹${max.toLocaleString('en-IN')}`;
        } else {
            amountInput.classList.remove('is-invalid');
            amountError.textContent = '';
        }
    }

    // Application Number Real-time Validation
    const appNoInput = document.getElementById('application_no');
    const appNoError = document.getElementById('app_no_error');
    let appNoTimer;

    appNoInput.addEventListener('input', function() {
        clearTimeout(appNoTimer);
        const appNo = this.value.trim();
        
        if (!appNo) {
            this.classList.remove('is-invalid');
            appNoError.textContent = '';
            return;
        }

        appNoTimer = setTimeout(() => {
            fetch(`{{ route('admin.loans.check_application_no') }}?application_no=${encodeURIComponent(appNo)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        appNoInput.classList.add('is-invalid');
                        appNoError.textContent = 'This Loan Application Number already exists in the system.';
                    } else {
                        appNoInput.classList.remove('is-invalid');
                        appNoError.textContent = '';
                    }
                })
                .catch(error => console.error('Error checking application number:', error));
        }, 500);
    });

    // Loan Number Real-time Validation
    const loanNoInput = document.getElementById('loan_no');
    const loanNoError = document.getElementById('loan_no_error');
    let loanNoTimer;

    loanNoInput.addEventListener('input', function() {
        clearTimeout(loanNoTimer);
        const loanNo = this.value.trim();
        
        if (!loanNo) {
            this.classList.remove('is-invalid');
            loanNoError.textContent = '';
            return;
        }

        loanNoTimer = setTimeout(() => {
            fetch(`{{ route('admin.loans.check_loan_no') }}?loan_no=${encodeURIComponent(loanNo)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        loanNoInput.classList.add('is-invalid');
                        loanNoError.textContent = 'This Loan Number already exists.';
                    } else {
                        loanNoInput.classList.remove('is-invalid');
                        loanNoError.textContent = '';
                    }
                })
                .catch(error => console.error('Error checking loan number:', error));
        }, 500);
    });
</script>

<script>
    function previewFile(input, previewId, hiddenInputId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
                document.getElementById(hiddenInputId).value = "";
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    $(function() {
        let stream = null;
        let currentPreviewId = null;
        let currentHiddenInputId = null;

        const webcamModal = $('#webcamModal'); 
        const webcamFeed = document.getElementById('webcam_feed');
        const webcamCanvas = document.getElementById('webcam_canvas');
        const captureBtn = document.getElementById('capture_btn');
        const cameraLoading = document.getElementById('camera_loading');

        $('.webcam-trigger').on('click', function() {
            $('#modal_title_text').text($(this).data('title'));
            currentPreviewId = $(this).data('preview');
            currentHiddenInputId = $(this).data('input');
            webcamModal.modal('show');
        });

        webcamModal.on('shown.bs.modal', async function () {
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
                webcamModal.modal('hide');
            }
        });

        webcamModal.on('hidden.bs.modal', function () {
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
            
            context.drawImage(webcamFeed, 0, 0, webcamCanvas.width, webcamCanvas.height);
            
            const imageData = webcamCanvas.toDataURL('image/png');
            
            if(currentPreviewId) document.getElementById(currentPreviewId).src = imageData;
            if(currentHiddenInputId) document.getElementById(currentHiddenInputId).value = imageData;
            
            const fileInputName = currentPreviewId === 'customer_preview' ? 'customer_photo' : 'gold_photo';
            const fileInput = document.querySelector(`input[name="${fileInputName}"]`);
            if(fileInput) fileInput.value = "";
            
            webcamModal.modal('hide');
        });
    });
</script>

@endsection