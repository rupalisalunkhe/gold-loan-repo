{{-- create.blade.php (updated) --}}

@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">

        @php
        $isEdit = isset($scheme);
        @endphp

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>{{ $isEdit ? 'Edit Gold Loan Scheme' : 'Create Gold Loan Scheme' }}</h3>
            <a href="{{ route('admin.schemes.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>

        <form method="POST"
            action="{{ $isEdit ? route('admin.schemes.update', $scheme->id) : route('admin.schemes.store') }}">
            @csrf


            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Scheme Details</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Scheme Name <span class="text-danger">*</span></label>
                            <input type="text" name="scheme_name"
                                value="{{ old('scheme_name', $scheme->scheme_name ?? '') }}"
                                class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Interest Rate (% / Month) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="monthly_interest_rate"
                                value="{{ old('monthly_interest_rate', $scheme->monthly_interest_rate ?? '') }}"
                                class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Tenure (Days) <span class="text-danger">*</span></label>
                            <input type="number" name="tenure_days"
                                value="{{ old('tenure_days', $scheme->tenure_days ?? '') }}"
                                class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Min Loan Amount <span class="text-danger">*</span></label>
                            <input type="number" name="min_loan_amount"
                                value="{{ old('min_loan_amount', $scheme->min_loan_amount ?? '') }}"
                                class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Max Loan Amount <span class="text-danger">*</span></label>
                            <input type="number" name="max_loan_amount"
                                value="{{ old('max_loan_amount', $scheme->max_loan_amount ?? '') }}"
                                class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Min Interest Days (Default 30)</label>
                            <input type="number" name="min_interest_days"
                                value="{{ old('min_interest_days', $scheme->min_interest_days ?? 30) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Gold Disbursement</label>
                            <select name="gold_disbursement" class="form-control" required>
                                <option value="SAME_DAY" {{ old('gold_disbursement', $scheme->gold_disbursement ?? 'SAME_DAY') == 'SAME_DAY' ? 'selected' : '' }}>Same Day</option>
                                <option value="NEXT_DAY" {{ old('gold_disbursement', $scheme->gold_disbursement ?? '') == 'NEXT_DAY' ? 'selected' : '' }}>Next Day</option>
                            </select>
                        </div>

                        <!-- Additional fields from image -->
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Part Payment Allowed</label>
                            <select name="part_payment_allowed" class="form-control">
                                <option value="1" {{ old('part_payment_allowed', $scheme->part_payment_allowed ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" selected>No</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Part Release Allowed</label>
                            <select name="part_release_allowed" class="form-control">
                                <option value="1" {{ old('part_release_allowed', $scheme->part_release_allowed ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" selected>No</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Pre-Closing Charge (%)</label>
                            <input type="number" step="0.01" name="pre_closing_charge_percent"
                                value="{{ old('pre_closing_charge_percent', $scheme->pre_closing_charge_percent ?? 0) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Takeover Charge</label>
                            <input type="number" step="0.01" name="takeover_charge"
                                value="{{ old('takeover_charge', $scheme->takeover_charge ?? 0) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Processing Fee Type</label>
                            <select name="processing_fee_type" class="form-control" required>
                                <option value="PERCENT" {{ old('processing_fee_type', $scheme->processing_fee_type ?? 'PERCENT') == 'PERCENT' ? 'selected' : '' }}>%</option>
                                <option value="FIXED" {{ old('processing_fee_type', $scheme->processing_fee_type ?? '') == 'FIXED' ? 'selected' : '' }}>Fixed</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Processing Fee Value</label>
                            <input type="number" step="0.01" name="processing_fee_value"
                                value="{{ old('processing_fee_value', $scheme->processing_fee_value ?? 0) }}"
                                class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold">Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ old('is_active', $scheme->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', $scheme->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- </div> -->

            
                <!-- <div class="card shadow mb-4"> -->
                <hr>
                <div class="card-header bg-info text-white d-flex justify-content-between mt-2">
                    <h5 class="mb-0">Interest Slabs (Days Range)</h5>
                    <button type="button" class="btn btn-dark btn-sm" id="addSlab">
                        <i class="fa fa-plus"></i> Add Slab
                    </button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0" id="slabTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th>From Days</th>
                                    <th>To Days</th>
                                    <th>Interest % P.M.</th>
                                    <th>Interest % P.A.</th>
                                    <th>Penalty %</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $slabs = old('slabs');

                                if (is_null($slabs) && $isEdit) {
                                    $slabs = $scheme->interestSlabs;
                                }
                                if (empty($slabs) && !$isEdit) {
                                    $slabs = [[]];
                                }
                                if (is_object($slabs) && method_exists($slabs, 'toArray')) {
                                    $slabs = $slabs->toArray();
                                }
                                $slabs = is_array($slabs) ? $slabs : [];

                                ?>

                                @foreach($slabs as $i => $slab)
                                <?php //dd($slab['days_from']); 
                                ?>
                                <tr>
                                    <td><input type="number" name="slabs[{{ $loop->index }}][from]" value="{{ $slab['days_from'] ?? '' }}" class="form-control" required></td>
                                    <td><input type="number" name="slabs[{{ $loop->index }}][to]" value="{{ $slab['days_to'] ?? '' }}" class="form-control" required></td>
                                    <td><input type="number" step="0.01" name="slabs[{{ $loop->index }}][pm]" value="{{ $slab['interest_pm'] ?? '' }}" class="form-control" required></td>
                                    <td><input type="number" step="0.01" name="slabs[{{ $loop->index }}][pa]" value="{{ $slab['interest_pa'] ?? '' }}" class="form-control" required></td>
                                    <td><input type="number" step="0.01" name="slabs[{{ $loop->index }}][penalty]" value="{{ $slab['penalty_percent'] ?? 0 }}" class="form-control"></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- </div> -->

           
                <!-- <div class="card shadow mb-4"> -->
                <hr>
                <div class="card-header bg-warning text-dark mt-4">
                    <h5 class="mb-0">Loan Value Amount by Gold Purity Grade</h5>
                    <small class="text-muted">Set the loan amount to disburse per gram for each purity grade.</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                        $gradeCaratMap = [
                            'A' => 24,
                            'B' => 22,
                            'C' => 21,
                            'D' => 20,
                            'E' => 18,
                        ];

                        $rates = old('rates');

                        // If creating/editing and we have saved rates (rate_per_gram)
                        if (is_null($rates) && $isEdit && $scheme->relationLoaded('loanValueRates')) {
                            $rates = $scheme->loanValueRates
                                ->pluck('rate_per_gram', 'grade')
                                ->toArray();
                        }

                        // If no input/saved data, calculate defaults from percentages
                        if (empty($rates) || !is_array($rates)) {
                            $rates = [];
                        }

                        // Get gold rates for display
                        $goldRates = $goldRates ?? [];

                        // Ensure all grades have a value
                        foreach (['A', 'B', 'C', 'D', 'E'] as $grade) {
                            if (!isset($rates[$grade])) {
                                $carat = $gradeCaratMap[$grade];
                                $gRate = $goldRates[$carat] ?? 0;
                                // Default to the full gold rate (Amount)
                                $rates[$grade] = $gRate;
                            }
                            // Ensure float for display
                            $rates[$grade] = (float) $rates[$grade];
                        }
                        @endphp
                        <table class="table table-bordered mb-0">
                            <tr>
                                <td>
                                    <label class="font-weight-bold">Grade A - 24K</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" step="0.01" name="rates[A]" id="rate_A"
                                            value="{{ number_format($rates['A'], 2, '.', '') }}" class="form-control" style="max-width: 120px;">
                                        <span class="input-group-text">/g</span>
                                    </div>
                                </td>

                                <td>
                                    <label class="font-weight-bold">Grade B - 22K</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" step="0.01" name="rates[B]" id="rate_B"
                                            value="{{ number_format($rates['B'], 2, '.', '') }}" class="form-control" style="max-width: 120px;">
                                        <span class="input-group-text">/g</span>
                                    </div>
                                    
                                </td>

                                <td>
                                    <label class="font-weight-bold">Grade C - 21K</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" step="0.01" name="rates[C]" id="rate_C"
                                            value="{{ number_format($rates['C'], 2, '.', '') }}" class="form-control" style="max-width: 120px;">
                                        <span class="input-group-text">/g</span>
                                    </div>
                                
                                </td>

                                <td>
                                    <label class="font-weight-bold">Grade D - 20K</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" step="0.01" name="rates[D]" id="rate_D"
                                            value="{{ number_format($rates['D'], 2, '.', '') }}" class="form-control" style="max-width: 120px;">
                                        <span class="input-group-text">/g</span>
                                    </div>
                                
                                </td>

                                <td>
                                    <label class="font-weight-bold">Grade E - 18K</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" step="0.01" name="rates[E]" id="rate_E"
                                            value="{{ number_format($rates['E'], 2, '.', '') }}" class="form-control" style="max-width: 120px;">
                                        <span class="input-group-text">/g</span>
                                    </div>
                                
                                </td>
                            </tr>    
                        </table>

                    <!-- <script>
                        // Real-time calculation of rate_per_gram
                        const goldRatesJS = @json($goldRates ?? []);
                        
                        $(document).on('input', '.grade-percentage', function() {
                            const grade = $(this).data('grade');
                            const carat = $(this).data('carat');
                            const percentage = parseFloat($(this).val()) || 0;
                            const goldRate = goldRatesJS[carat] || 0;
                            
                            const calculatedRate = (percentage / 100) * goldRate;
                            $('#calc_' + grade).text(calculatedRate.toFixed(2));
                        });
                    </script> -->

                    <!-- <div class="alert alert-info mt-3">
                        <strong>Note:</strong> The percentage entered here determines how much loan amount is disbursed against the current market value of pledged gold for each purity grade.
                        Example: 90% for 24K means ₹90,000 loan for ₹1,00,000 worth of 24K gold.
                    </div> -->
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        <i class="fa fa-check"></i> {{ $isEdit ? 'Update Scheme' : 'Save Scheme' }}
                    </button>
                </div>
            </div>

           

        </form>
    </div>
</section>

<script>
    $(document).on('click', '#addSlab', function() {
        let index = $('#slabTable tbody tr').length;
        $('#slabTable tbody').append(`
        <tr>
            <td><input type="number" name="slabs[${index}][from]" class="form-control" required></td>
            <td><input type="number" name="slabs[${index}][to]" class="form-control" required></td>
            <td><input type="number" step="0.01" name="slabs[${index}][pm]" class="form-control" required></td>
            <td><input type="number" step="0.01" name="slabs[${index}][pa]" class="form-control" required></td>
            <td><input type="number" step="0.01" name="slabs[${index}][penalty]" value="0" class="form-control"></td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm removeRow">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
        `);
    });

    $(document).on('click', '.removeRow', function() {
        if ($('#slabTable tbody tr').length > 1) {
            $(this).closest('tr').remove();
        } else {
            alert('At least one interest slab is required.');
        }
    });
</script>
@endsection