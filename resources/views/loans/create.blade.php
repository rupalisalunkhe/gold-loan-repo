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
            <div class="col-lg-12 mb-3">
                 <div class="alert alert-warning border-left-warning shadow-sm">
                    <i class="fa fa-sync"></i> <strong>Renewal Mode:</strong> You are creating a new loan to renew/top-up closed loan <strong>{{ $renewOldLoanNo }}</strong>.
                 </div>
            </div>
            @endif
        </div>

        <form action="{{ route('admin.loans.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Customer & Loan Details Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Customer & Loan Details</h5>
                </div>
                <div class="card-body">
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
                            <label class="font-weight-bold">Loan Date <small class="text-danger">(Optional)</small></label>
                            <input type="date" name="loan_date" value="{{ old('loan_date') }}" class="form-control @error('loan_date') is-invalid @enderror">
                            <!-- @error('loan_date')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror -->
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
                                min="1" max="36" class="form-control">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Interest Rate /per month (%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="interest_rate" value="{{ old('interest_rate') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Interest Payment Frequency <span class="text-danger">*</span></label>
                            <input type="number" step="1" name="interest_payment_frequency" value="{{ old('interest_payment_frequency', 1) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Minimum Interest Days(1st Month)<span class="text-danger">*</span></label>
                            <input type="number" name="min_interest_days" id="min_interest_days" min="0" class="form-control" value="{{ old('min_interest_days') }}" readonly>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Requested Loan Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="requested_amount" id="requested_amount" class="form-control" value="{{ old('requested_amount') }}" >
                            <small class="form-text text-muted" id="amount_help_text">Max ~75% of total valuation</small>
                            <div class="invalid-feedback" id="amount_error"></div>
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
                                <tr>
                                    <td><input type="text" name="items[0][ornament]" class="form-control" value="{{ old('ornament') }}"></td>
                                    <td><input type="number" name="items[0][count]" value="1" min="1" class="form-control" value="{{ old('count') }}"></td>
                                    <td>
                                        <input type="number" step="0.001" name="items[0][gross_weight]" class="form-control gross-wt" value="{{ old('gross_weight') }}" >
                                        
                                        <!-- Hidden Inputs/Defaults -->
                                        <input type="hidden" name="items[0][stone_deduction]" class="stone-ded" value="0">
                                        <input type="hidden" name="items[0][impurity]" class="impurity" value="0">
                                        <input type="hidden" name="items[0][net_weight]" class="net-wt" value="">
                                        <input type="hidden" name="items[0][carat]" class="carat-select" value="22">
                                        <input type="hidden" class="rate-per-gram">
                                        <input type="hidden" class="valuation">
                                    </td>
                                    <!-- 
                                    <td><input type="number" step="0.001" name="items[0][stone_deduction]" class="form-control stone-ded" value="0"></td>
                                    <td><input type="number" step="0.001" name="items[0][impurity]" class="form-control impurity" value="0"></td>
                                    <td><input type="text" name="items[0][net_weight]" class="form-control net-wt" readonly></td>
                                    <td>
                                        <select name="items[0][carat]" class="form-control carat-select" required>
                                            <option value="18">18K</option>
                                            <option value="22" selected>22K</option>
                                            <option value="24">24K</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control rate-per-gram" readonly></td>
                                    <td><input type="text" class="form-control valuation" readonly></td>
                                    <td><input type="file" name="photos[0][]" multiple class="form-control-file"></td> 
                                    -->
                                    <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td>
                                </tr>
                               
                            </tbody>
                        </table>
                        <div class="text-right d-flex justify-content-end">
                        <button type="button" id="add-row" class="btn btn-dark btn-sm mt-2 ">
                            + Add Item
                        </button>
                    </div>
                    
                    <div class="form-group mt-3">
                        <label class="font-weight-bold">Upload Photos (Common for all items) <span class="text-danger">*</span></label>
                        <input type="file" name="photos[]" multiple class="form-control-file" >
                        <!-- <small class="text-muted">You can select multiple photos.</small> -->
                    </div>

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
                        <button type="submit" name="action" value="draft" class="btn btn-warning  px-5  ml-4"><i class="fa fa-window-restore" aria-hidden="true"></i> Save as Draft</button>
                        <button type="submit" name="action" value="submit" class="btn btn-success  px-5 ml-4"><i class="fa fa-check-square" aria-hidden="true"></i> Submit</button>
                    </div>
                </div>
           </div>
        </form>
    </div>
</section>

<script>
    // Dynamic rates from controller
    const goldRates = @json($goldRates);

    let rowIndex = 1;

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
        // No visible carat select, so we manually trigger
        // default 22k
        const caratValue = 22; 
        const rateInput = row.querySelector('.rate-per-gram');
        rateInput.value = (goldRates[caratValue] || 0).toLocaleString('en-IN');
        calculateRow.call(row.querySelector('.gross-wt')); // Use gross-wt as context

        rowIndex++;
    });

    function attachRowEvents(row) {
        // Only valid inputs now visible/hidden
        const inputs = row.querySelectorAll('.gross-wt');
        inputs.forEach(input => input.addEventListener('input', calculateRow));

        // Logic for hidden inputs if we ever need it (defaults are static for now)
        // row.querySelector('.stone-ded').addEventListener('input', calculateRow);
        
        row.querySelector('.remove-row')?.addEventListener('click', () => {
            row.remove();
            calculateTotals();
        });
    }

    function calculateRow() {
        // 'this' refers to the input element that triggered the event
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
        const caratSelect = row.querySelector('.carat-select');
        if(caratSelect) {
            const rate = goldRates[caratSelect.value] || 0;
            row.querySelector('.rate-per-gram').value = rate.toLocaleString('en-IN');
        }
        attachRowEvents(row);
        // Trigger initial calculation
        if(caratSelect) calculateRow.call(caratSelect);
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
            amountHelpText.textContent = `Range: ₹${minAmount.toLocaleString('en-IN')} - ₹${maxAmount.toLocaleString('en-IN')} (Max ~75% valuation)`;
            
            // Trigger validation if value exists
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
        }, 500); // 500ms debounce
    });
</script>

@endsection