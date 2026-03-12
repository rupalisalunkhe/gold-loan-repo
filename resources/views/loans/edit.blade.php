@extends('layouts.master')

@section('title', 'Edit Gold Loan Application')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Edit Gold Loan Application</h3>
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
     </div>
        <form action="{{ route('admin.loans.update', $loan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Customer & Loan Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="row">
                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Loan Application No. <span class="text-danger">(Optional)</span></label>
                                        <input type="text" name="application_no" id="application_no" value="{{ old('application_no', $loan->application_no) }}" 
                                            class="form-control @error('application_no') is-invalid @enderror" 
                                            placeholder="Leave blank to auto-generate" readonly>
                                            <div class="invalid-feedback" id="app_no_error"></div>
                                            <!-- <small class="form-text text-muted">For old data entry only</small> -->
                                            @error('application_no')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                    </div>

                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Loan No. <span class="text-danger">*</span></label>
                                        <input type="text" name="loan_no" id="loan_no" value="{{ old('loan_no', $loan->loan_no) }}" 
                                            class="form-control @error('loan_no') is-invalid @enderror" 
                                            placeholder="Enter Loan No" >
                                            <div class="invalid-feedback" id="loan_no_error"></div>
                                            @error('loan_no')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                    </div>

                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Loan Date <span class="text-danger">(Optional)</span></label>
                                        <input type="date"
                                            name="loan_date"
                                            value="{{ old('loan_date', $loan->loan_date ? $loan->loan_date->format('Y-m-d') : date('Y-m-d')) }}"
                                            class="form-control @error('loan_date') is-invalid @enderror">
                                            @error('loan_date')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                    </div>

                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Selected Employee <span class="text-danger">*</span></label>
                                        <select name="employee_id" class="form-control  @error('employee_id') is-invalid @enderror">
                                            <option value="">-- Choose Employee --</option>
                                            @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ (old('employee_id', $loan->employee_id) == $employee->id) ? 'selected' : '' }}>
                                                {{ $employee->name }} ({{ $employee->emp_code }})
                                            </option>
                                            @endforeach
                                        </select>
                                            @error('employee_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                    </div>
                                </div>
                                <div class="row">
                            
                                    <div class="col-md-6 mb-4">
                                        <label class="font-weight-bold">Select Customer <span class="text-danger">*</span></label>
                                        <select name="customer_id" class="form-control select2 @error('customer_id') is-invalid @enderror">
                                            <option value="">-- Choose Customer --</option>
                                            @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}"
                                                {{ old('customer_id', $loan->customer_id) == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }} | {{ $customer->mobile_number }} | Aadhaar: {{ $customer->aadhaar_number }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('customer_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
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
                                                    {{ old('scheme', $loan->scheme) == $schemeItem->scheme_name ? 'selected' : '' }}>
                                                    {{ $schemeItem->scheme_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('scheme')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                
                                </div>
                                <div class="row">
                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Loan Tenure (Months) <span class="text-danger">*</span></label>
                                        <input type="number" name="duration_months" value="{{ old('duration_months', $loan->duration_months) }}"
                                            min="1" max="36" class="form-control @error('duration_months') is-invalid @enderror">
                                        @error('duration_months')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Interest Rate /per month (%) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" name="interest_rate" value="{{ old('interest_rate', $loan->interest_rate) }}"
                                            class="form-control @error('interest_rate') is-invalid @enderror">
                                        @error('interest_rate')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Interest Payment Frequency <span class="text-danger">*</span></label>
                                        <input type="text" name="interest_payment_frequency" value="{{ old('interest_payment_frequency', $loan->interest_payment_frequency ?? 'MONTHLY') }}"
                                            class="form-control" readonly>
                                    </div>

                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Min. Interest Days(1st Month)<span class="text-danger">*</span></label>
                                        <input type="number" name="min_interest_days" id="min_interest_days" value="{{ old('min_interest_days', $loan->min_interest_days ?? 7) }}"
                                            class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="row">

                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Requested Loan Amount (₹) <span class="text-danger">*</span></label>
                                        <input type="number" name="requested_amount" id="requested_amount" 
                                            value="{{ old('requested_amount', $loan->requested_amount) }}"  class="form-control @error('requested_amount') is-invalid @enderror" required>
                                        <small class="form-text text-muted" id="amount_help_text">{{--Max ~75% of total valuation--}}</small>
                                        <div class="invalid-feedback" id="amount_error"></div>
                                        @error('requested_amount')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Borrower Type <span class="text-danger">*</span></label>
                                        <select name="borrower_type" class="form-control">
                                            <option value="EXISTING" {{ old('borrower_type', $loan->borrower_type) == 'EXISTING' ? 'selected' : '' }}>EXISTING</option>
                                            <option value="NEW" {{ old('borrower_type', $loan->borrower_type) == 'NEW' ? 'selected' : '' }}>NEW</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="font-weight-bold">Purpose Of Loan <span class="text-danger">*</span></label>
                                        <input type="text" name="purpose_of_loan" class="form-control" value="{{ old('purpose_of_loan', $loan->purpose_of_loan ?? 'PERSONAL') }}" >
                                        @error('purpose_of_loan')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Renewal Old Loan No. <small class="text-muted">(Optional)</small></label>
                                        <input type="text" name="renewal_old_loan_number" class="form-control" value="{{ old('renewal_old_loan_number', $loan->renewal_old_loan_number ?? '') }}" placeholder="Enter old loan number if renewal">
                                        @error('renewal_old_loan_number')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                
                                     <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold">Locking Days <span class="text-danger">*</span></label>
                                        <input type="number" name="locking_days" class="form-control @error('locking_days') is-invalid @enderror" value="{{ old('locking_days', $loan->locking_days) }}">
                                        @error('locking_days')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <h5 class="mb-2">Customer Photo</h5>

                                <div class="mb-3 d-flex justify-content-center">
                                    <img id="customer_preview"
                                        src="{{ $loan->customer_photo_path ? asset('storage/' . $loan->customer_photo_path) : asset('images/placeholder-photo.png') }}"
                                        class="img-thumbnail"
                                        style="width:200px; height:150px; object-fit:cover;">
                                </div>

                                <div class="d-flex flex-column align-items-center gap-2">
                                    
                                    <!-- Change Photo -->
                                    <label class="btn btn-outline-primary btn-sm w-100">
                                        <i class="fa fa-upload me-1"></i> Change Photo
                                        <input type="file" name="customer_photo"  hidden accept="image/*" onchange="previewFile(this, 'customer_preview', 'customer_photo_captured')">
                                    </label>

                                    <!-- Capture Photo -->
                                    <button type="button" class="btn btn-outline-success btn-sm w-100 webcam-trigger"  data-title="Capture Customer Photo"
                                            data-preview="customer_preview" data-input="customer_photo_captured">
                                        <i class="fa fa-camera me-1"></i> Capture Photo
                                    </button>

                                    <input type="hidden" name="customer_photo_captured" id="customer_photo_captured">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
         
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
                                        <!-- Hidden Details -->
                                        <!-- <th>Stone Ded. (g)</th>
                                        <th>Impurity (g)</th>
                                        <th>Net Wt (g)</th>
                                        <th>Carat</th>
                                        <th>Rate/g (₹)</th>
                                        <th>Valuation (₹)</th>
                                        <th>Photos</th> -->
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($items))
                                    @foreach($items as $index => $item)
                                    <tr>
                                        <td><input type="text" name="items[{{ $index }}][ornament]" value="{{ $item['ornament'] }}" class="form-control" required></td>
                                        <td><input type="number" name="items[{{ $index }}][count]" value="{{ $item['count'] }}" min="1" class="form-control" required></td>
                                        <td>
                                            <input type="number" step="0.001" name="items[{{ $index }}][gross_weight]" value="{{ $item['gross_weight'] }}" class="form-control gross-wt" required>
                                            
                                            <!-- Hidden Inputs/Defaults -->
                                            <input type="hidden" name="items[{{ $index }}][stone_deduction]" class="stone-ded" value="{{ $item['stone_deduction'] ?? 0 }}">
                                            <input type="hidden" name="items[{{ $index }}][impurity]" class="impurity" value="{{ $item['impurity'] ?? 0 }}">
                                            <input type="hidden" name="items[{{ $index }}][net_weight]" class="net-wt" value="{{ $item['net_weight'] ?? '' }}">
                                            <input type="hidden" name="items[{{ $index }}][carat]" class="carat-select" value="{{ $item['carat'] ?? 22 }}">
                                            <input type="hidden" class="rate-per-gram">
                                            <input type="hidden" class="valuation">
                                        </td>
                                        <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td>
                                    </tr>
                                    @endforeach
                                    @endif
                                    
                                    <!-- Fallback for new rows logic handled by JS, but if empty initially -->
                                    @if(empty($items))
                                    <tr>
                                        <td><input type="text" name="items[0][ornament]" class="form-control" required></td>
                                        <td><input type="number" name="items[0][count]" value="1" min="1" class="form-control" required></td>
                                        <td>
                                            <input type="number" step="0.001" name="items[0][gross_weight]" class="form-control gross-wt" required>
                                            <input type="hidden" name="items[0][stone_deduction]" class="stone-ded" value="0">
                                            <input type="hidden" name="items[0][impurity]" class="impurity" value="0">
                                            <input type="hidden" name="items[0][net_weight]" class="net-wt" value="">
                                            <input type="hidden" name="items[0][carat]" class="carat-select" value="22">
                                            <input type="hidden" class="rate-per-gram">
                                            <input type="hidden" class="valuation">
                                        </td>
                                        <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                            <div class="text-right d-flex justify-content-end">
                            <button type="button" id="add-row" class="btn btn-dark btn-sm mt-2">
                                + Add Item
                            </button>
                        </div>
                        </div>
                        
                        <div class="form-group mt-3">
                            <label class="font-weight-bold">Upload New Photos (Common for all items) </label>
                            <input type="file" name="photos[]" multiple class="form-control-file">
                            <!-- <small class="text-muted">Upload to add more photos. Existing photos remain attached.</small> -->
                        </div>

                        @if($loan->goldPacket && $loan->goldPacket->photos->isNotEmpty())
                        <div class="mt-3">
                            <h6>Existing Photos:</h6>
                            <div class="row">
                                @foreach($loan->goldPacket->photos as $photo)
                                <div class="col-md-2 mb-2">
                                    <a href="{{ asset('storage/' . $photo->file_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $photo->file_path) }}" class="img-thumbnail" style="height: 100px; width: 100px; object-fit: cover;">
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        

                        <!-- <div class="mt-4 p-4 bg-light rounded border">
                            <div class="row text-lg">
                                <div class="col-md-4"><strong>Total Gross:</strong> <span id="total-gross">0.000</span> g</div>
                                <div class="col-md-4"><strong>Total Net:</strong> <span id="total-net">0.000</span> g</div>
                                <div class="col-md-4"><strong>Total Valuation:</strong> ₹<span id="total-valuation">0</span></div>
                            </div>
                        </div> -->
                    </div>
                    <div class="card-footer">
                        <div class="text-right ml-4">
                            <button type="submit" name="action" value="draft" class="btn btn-warning px-5 ml-4"><i class="fa fa-window-restore" aria-hidden="true"></i> Save as Draft</button>
                            <button type="submit" name="action" value="submit" class="btn btn-success px-5 ml-4"><i class="fa fa-check-square" aria-hidden="true"></i> Submit</button>
                        </div>
                    </div>
                </div>
        </form>
   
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
<script>
    // Dynamic rates from controller
    const goldRates = @json($goldRates);

    // Initial row index based on existing items
    let rowIndex = {{ !empty($items) ? count($items) : 1 }};

    document.getElementById('add-row').addEventListener('click', function() {
        const tbody = document.querySelector('#gold-items-table tbody');
        const row = tbody.insertRow();
        row.innerHTML = `
            <td><input type="text" name="items[${rowIndex}][ornament]" class="form-control" required></td>
            <td><input type="number" name="items[${rowIndex}][count]" value="1" min="1" class="form-control" required></td>
            <td>
                <input type="number" step="0.001" name="items[${rowIndex}][gross_weight]" class="form-control gross-wt" required>
                <input type="hidden" name="items[${rowIndex}][stone_deduction]" class="stone-ded" value="0">
                <input type="hidden" name="items[${rowIndex}][impurity]" class="impurity" value="0">
                <input type="hidden" name="items[${rowIndex}][net_weight]" class="net-wt" value="">
                <input type="hidden" name="items[${rowIndex}][carat]" class="carat-select" value="22">
                <input type="hidden" class="rate-per-gram">
                <input type="hidden" class="valuation">
            </td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td>
        `;
        attachRowEvents(row);
        
        // Trigger calculation for the new row to set initial values
        // Default 22k
        const caratValue = 22; 
        const rateInput = row.querySelector('.rate-per-gram');
        rateInput.value = (goldRates[caratValue] || 0).toLocaleString('en-IN');
        calculateRow.call(row.querySelector('.gross-wt')); 

        rowIndex++;
    });

    function attachRowEvents(row) {
        // Only valid inputs now visible/hidden
        const inputs = row.querySelectorAll('.gross-wt');
        inputs.forEach(input => input.addEventListener('input', calculateRow));
        
        row.querySelector('.remove-row')?.addEventListener('click', () => {
            row.remove();
            calculateTotals();
        });
    }

    function calculateRow() {
        const row = this.closest('tr');
        if(!row) return;

        const gross = parseFloat(row.querySelector('.gross-wt').value) || 0;
        const stone = parseFloat(row.querySelector('.stone-ded').value) || 0;
        const impurity = parseFloat(row.querySelector('.impurity').value) || 0;
        
        // Carat is hidden, val 22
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
        let gross = 0,
            net = 0,
            val = 0;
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
        // Since input is 22k hidden by default in view but we have logic
        const caratInput = row.querySelector('.carat-select');
        const caratVal = caratInput ? caratInput.value : 22;
        
        const rate = goldRates[caratVal] || 0;
        row.querySelector('.rate-per-gram').value = rate.toLocaleString('en-IN');
        
        attachRowEvents(row);
        
        // Trigger calc
        const grossInput = row.querySelector('.gross-wt');
        if(grossInput) calculateRow.call(grossInput);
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
            
            // Populate Interest Rate
            if(rate) {
                document.querySelector('input[name="interest_rate"]').value = rate;
            }
            
            // Populate Tenure
            if(tenureDays) {
                const months = Math.round(tenureDays / 30);
                document.querySelector('input[name="duration_months"]').value = months > 0 ? months : 1; 
            }

            // Populate Min Interest Days
            if(minInterestDays) {
                document.getElementById('min_interest_days').value = minInterestDays;
            } else {
                 document.getElementById('min_interest_days').value = 0;
            }

            // Set validation attributes for Loan Amount
            amountInput.setAttribute('data-min', minAmount);
            amountInput.setAttribute('data-max', maxAmount);
            // Update help text
            amountHelpText.textContent = `Range: ₹${minAmount.toLocaleString('en-IN')} - ₹${maxAmount.toLocaleString('en-IN')}`;
            
            // Trigger validation if value exists
            if(amountInput.value) validateAmount();
        }
    });

    amountInput.addEventListener('input', validateAmount);

    function validateAmount() {
        const val = parseFloat(amountInput.value) || 0;
        const min = parseFloat(amountInput.getAttribute('data-min')) || 0;
        const max = parseFloat(amountInput.getAttribute('data-max')) || Infinity;

        // If min/max are 0 (scheme not loaded correctly or no limits), logic might need adjustment but assuming active scheme always key
        if(min === 0 && max === 0) return;

        if (val < min || val > max) {
            amountInput.classList.add('is-invalid');
            amountError.textContent = `Amount must be between ₹${min.toLocaleString('en-IN')} and ₹${max.toLocaleString('en-IN')}`;
        } else {
            amountInput.classList.remove('is-invalid');
            amountError.textContent = '';
        }
    }
    
    // Trigger change on load if scheme is selected
    if(schemeSelect.value) {
        schemeSelect.dispatchEvent(new Event('change'));
    }

    // Application Number Real-time Validation
    const appNoInput = document.getElementById('application_no');
    const appNoError = document.getElementById('app_no_error');
    let appNoTimer;

    appNoInput.addEventListener('input', function() {
        clearTimeout(appNoTimer);
        const appNo = this.value.trim();
        
        if (!appNo || appNo === '{{ $loan->application_no }}') {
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
        }, 500); // 500ms debounce
    });

    // Loan Number Real-time Validation
    const loanNoInput = document.getElementById('loan_no');
    const loanNoError = document.getElementById('loan_no_error');
    let loanNoTimer;

    loanNoInput.addEventListener('input', function() {
        clearTimeout(loanNoTimer);
        const loanNo = this.value.trim();
        
        if (!loanNo || loanNo === '{{ $loan->loan_no }}') {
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
        // Webcam Handling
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
