@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Loan No: {{ $loan->loan_no }}
                @if($loan->application_no)
                <span class="badge bg-success ml-2 badge-lg">Application No: {{ $loan->application_no }}</span>
                @endif
            </h3>
            <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary">← Back to List</a>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">Customer & Loan Info</div>
                    <div class="card-body">
                        <p><strong>KYC ID No:</strong> {{ $loan->customer->kyc_id }}</p>
                        <p><strong>Customer:</strong> {{ $loan->customer->name }}</p>
                        <p><strong>Mobile:</strong> {{ $loan->customer->mobile_number }}</p>
                        <p><strong>Aadhaar:</strong> {{ $loan->customer->aadhaar_number }}</p>
                        <p><strong>Scheme:</strong> {{ $loan->scheme }}</p>
                        <p><strong>Requested Amount:</strong> ₹{{ number_format($loan->requested_amount) }}</p>
                        @if($loan->loan_amount)
                        <p><strong>Disbursed Amount:</strong> ₹{{ number_format($loan->loan_amount) }}</p>
                        <p><strong>Loan Date:</strong> {{ $loan->loan_date->format('d-m-Y') }}</p>
                        @endif
                        <p><strong>Interest Rate:</strong> {{ $loan->interest_rate }}% per month</p>
                        <p><strong>Duration:</strong> {{ $loan->duration_months }} months</p>
                        <p><strong>Status:</strong>
                            <span class="badge bdge-lg bg-{{ 
                                $loan->status == 'disbursed' ? 'success' :
                                ($loan->status == 'approved' ? 'info' :
                                ($loan->status == 'rejected' ? 'danger' :
                                ($loan->status == 'pending_approval' ? 'warning' : 'secondary')))
                            }}">
                                {{ ucwords(str_replace('_', ' ', $loan->status)) }}
                            </span>
                        </p>
                        @if(in_array($loan->status, ['disbursed', 'closed', 'defaulted']))
                        <hr>
                        <p><strong>Total Days Due:</strong> {{ $totalDaysDue }} Days</p>
                        <p><strong>Interest Paid Days:</strong> <span class="text-success">{{ $totalDaysPaid }} Days</span></p>
                        <p><strong>Pending Days:</strong> <span class="text-danger font-weight-bold">{{ $pendingDays }} Days</span></p>
                        @endif
                        @if($loan->rejection_reason)
                        <p><strong>Rejection Reason:</strong> <span class="text-danger">{{ $loan->rejection_reason }}</span></p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">Gold Packet Summary</div>
                    <div class="card-body">
                        <p><strong>Gross Weight:</strong> {{ $loan->goldPacket->gross_weight }} g</p>
                        <p><strong>Net Weight:</strong> {{ $loan->goldPacket->net_weight }} g</p>
                        <p><strong>Total Valuation:</strong> ₹{{ number_format($loan->goldPacket->valuation_amount) }}</p>
                        <p><strong>No. of Items:</strong> {{ $loan->goldPacket->no_of_items }}</p>
                            @if($loan->goldPacket->photos->count() > 0)
                            <div class="card shadow mb-4">
                                <div class="card-header bg-warning text-dark">Gold Item Photos</div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($loan->goldPacket->photos as $photo)
                                        <div class="col-md-3 mb-3">
                                            <img src="{{ asset('storage/' . $photo->file_path) }}" class="img-fluid img-thumbnail" alt="Gold Item">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                            <!-- <a href="{{-- route('admin.loans.print_receipt', $loan) --}}" target="_blank" class="btn btn-info mb-3">
                                <i class="fa fa-file-pdf"></i> View Borrower Receipt
                            </a> -->
                    </div>
                </div>
            </div>
        </div>

       

        @if($loan->status === 'draft' || $loan->status === 'pending_approval')
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Step 2: Sanction & Payment Details</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.loans.complete_step2', $loan) }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <!-- Valuation Confirmation & Edit -->
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold">Gold Valuation Details</label>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" id="step2-gold-items-table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>SR NO</th>
                                            <th>ORNAMENT DETAILS</th>
                                            <th>NO OF ORNAMENTS</th>
                                            <th>GROSS WEIGHT</th>
                                            <th>STONE DEDUCTION</th>
                                            <th>IMPURITY</th>
                                            <th>NET WEIGHT</th>
                                            <th>CARRAT/ PURITY</th>
                                            <th>RPG</th>
                                            <th>VALUATION AMOUNT</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $index => $item)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td><input type="text" name="items[{{ $index }}][ornament]" class="form-control form-control-sm" value="{{ $item['ornament'] }}" required></td>
                                            <td><input type="number" name="items[{{ $index }}][count]" class="form-control form-control-sm" value="{{ $item['count'] }}" required></td>
                                            <td><input type="number" step="0.001" name="items[{{ $index }}][gross_weight]" class="form-control form-control-sm gross-wt" value="{{ $item['gross_weight'] }}" required></td>
                                            <td><input type="number" step="0.001" name="items[{{ $index }}][stone_deduction]" class="form-control form-control-sm stone-ded" value="{{ $item['stone_deduction'] ?? 0 }}"></td>
                                            <td><input type="number" step="0.001" name="items[{{ $index }}][impurity]" class="form-control form-control-sm impurity" value="{{ $item['impurity'] ?? 0 }}"></td>
                                            <td><input type="text" name="items[{{ $index }}][net_weight]" class="form-control form-control-sm net-wt" value="{{ $item['net_weight'] }}" readonly></td>
                                            <td>
                                                <select name="items[{{ $index }}][carat]" class="form-control form-control-sm carat-select">
                                                    <option value="A" {{ ($item['carat'] ?? '') == 'A' ? 'selected' : '' }}>A</option>
                                                    <option value="B" {{ ($item['carat'] ?? '') == 'B' ? 'selected' : (($item['carat'] ?? '') == '22' ? 'selected' : '') }}>B</option>
                                                    <option value="C" {{ ($item['carat'] ?? '') == 'C' ? 'selected' : '' }}>C</option>
                                                    <option value="D" {{ ($item['carat'] ?? '') == 'D' ? 'selected' : '' }}>D</option>
                                                    <option value="E" {{ ($item['carat'] ?? '') == 'D' ? 'selected' : '' }}>E</option>
                                                </select>
                                            </td>
                                            <!-- Hidden or Readonly Rate & Valuation -->
                                            <td>
                                                <input type="text" class="form-control form-control-sm rate-display" {{ auth()->user()->role === 'super_admin' ? '' : 'readonly' }}>
                                                <input type="hidden" name="items[{{ $index }}][spg]" class="spg-input" value="{{ $item['spg'] ?? 0 }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm valuation-display" readonly>
                                                <input type="hidden" name="items[{{ $index }}][valuation]" class="valuation-input" value="{{ $item['valuation'] ?? 0 }}">
                                            </td>
                                            <td class="text-center">
                                                 <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        @endforeach
                                        <!-- Totals Row -->
                                        <tr class="font-weight-bold">
                                            <th colspan="2" class="text-right">TOTAL</th>
                                            <th class="text-center">0</th> <!-- Count Total? User shot has 5 -->
                                            <th class="text-center">0.000</th>
                                            <th class="text-center">0.000</th>
                                            <th class="text-center">0.000</th>
                                            <th class="text-center">0.000</th>
                                            <th></th>
                                            <th></th>
                                            <th class="text-right">0.00</th>
                                            <th></th>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- <button type="button" id="add-step2-row" class="btn btn-link btn-sm">+ Add Item</button> -->
                            </div>
                            
                            <!-- <div class="row mt-2">
                                <div class="col-md-4"><strong>Total Gross:</strong> <span id="s2-total-gross">0</span> g</div>
                                <div class="col-md-4"><strong>Total Net:</strong> <span id="s2-total-net">0</span> g</div>
                                <div class="col-md-4"><strong>Total Valuation:</strong> ₹<span id="s2-total-valuation">0</span></div>
                            </div> -->
                        </div>

                        <!-- Sanction Amount -->
                        <div class="col-md-3 mb-3">
                            <label><strong>Sanction Amount (₹)</strong> <span class="text-danger">*</span></label>
                            <input type="number" name="loan_amount" id="sanction_amount" 
                                class="form-control @error('loan_amount') is-invalid @enderror" 
                                value="{{ old('loan_amount', $loan->loan_amount ?? $loan->requested_amount) }}" required>
                            @error('loan_amount')
                                <div class="invalid-feedback d-block">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                            <small class="text-muted">Requested: ₹{{ number_format($loan->requested_amount) }}</small>
                        </div>

                         <!-- Processing Fee -->
                         <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Processing Fee (₹)</label>
                            <input type="number" name="processing_fee" id="processing_fee" value="0" class="form-control">
                            <small class="text-muted">{{ $schemeDetails->processing_fee_type == 'PERCENT' ? 'On Sanction Amount '. $schemeDetails->processing_fee_value . '%' : '₹' . $schemeDetails->processing_fee_value }}</small>
                        </div>

                        <!-- PF Option -->
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">PF Option</label>
                            <div class="mt-2">
                                <div class="custom-control custom-radio custom-control-inline ">
                                    <input type="radio" id="pf_unpaid" name="pf_payment_status" class="custom-control-input pf_payment_status" value="0" {{ $loan->pf_payment_status == '0' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="pf_unpaid">Unpaid</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="pf_paid" name="pf_payment_status" class="custom-control-input pf_payment_status" value="1" {{ $loan->pf_payment_status == '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="pf_paid">Paid</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mt-3">Payment Disbursement Details</h5>
                    <hr>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                             @php $kyc = $loan->customer->kyc_details; @endphp
                             <p><strong>Borrower Bank Details:</strong> <br>
                             Account Name: {{ $kyc['customer_name'] ?? 'N/A' }} | Bank: {{ $kyc['bank_name'] ?? 'N/A' }} | A/C: {{ $kyc['account_no'] ?? 'N/A' }} | IFSC: {{ $kyc['ifsc_code'] ?? 'N/A' }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Cash Payment (₹)</label>
                            <input type="number" name="payment_cash" id="payment_cash" class="form-control payment-input" >
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Bank Transfer (₹)</label>
                            <input type="number" name="payment_bank" id="payment_bank" class="form-control payment-input" >
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Other Adjustment (₹)</label>
                            <input type="number" name="payment_others" id="payment_others" class="form-control payment-input" >
                        </div>
                         <div class="col-md-3 mb-3">
                            <label><strong>Total Disbursing:</strong></label>
                            <input type="text" id="total_disbursing" class="form-control-plaintext font-weight-bold" readonly >
                        </div>
                    </div>

                    <div class="row" id="bank_details_row" style="display:none;">
                         <div class="col-md-6 mb-3">
                            <label>Bank Name (Source)</label>
                            <input type="text" name="payment_bank_name" class="form-control" placeholder="e.g. HDFC Bank">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Transaction Ref No.</label>
                            <input type="text" name="payment_transaction_ref" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4 align-items-center">
                        <div>
                             <!-- Keep Edit Button if needed -->
                             @if($loan->status === 'draft')
                                <a href="{{ route('admin.loans.edit', $loan) }}" class="btn btn-secondary btn-lg">Edit Basic Details</a>
                             @endif
                             
                             <button type="button" class="btn btn-danger ml-2  btn-lg" onclick="document.getElementById('reject-section').style.display = 'block';">
                                <i class="fa fa-times"></i> Reject Application
                             </button>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fa fa-check-circle"></i> Approve & Disburse Loan
                        </button>
                    </div>
                </form>

                <!-- Hidden Reject Section -->
                <div id="reject-section" class="mt-4 p-3 bg-light border border-danger rounded " style="display: none;">
                    <h6 class="text-danger font-weight-bold">Reject Application</h6>
                    <form action="{{ route('admin.loans.reject', $loan) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Reason for Rejection <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="button" class="btn btn-secondary mr-2" onclick="document.getElementById('reject-section').style.display = 'none';">Cancel</button>
                            <button type="submit" class="btn btn-danger ml-2">Confirm Reject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // ... Existing Payment Logic ...
                const sanctionInput = document.getElementById('sanction_amount');
                const pfInput = document.getElementById('processing_fee');
                const cashInput = document.getElementById('payment_cash');
                const bankInput = document.getElementById('payment_bank');
                const othersInput = document.getElementById('payment_others');
                const totalDisplay = document.getElementById('total_disbursing');
                const bankRow = document.getElementById('bank_details_row');

                // Payment Calc
                function calculatePaymentTotal() {
                    const sanction = parseFloat(sanctionInput.value) || 0;
                    const pf = parseFloat(pfInput.value) || 0;
                    
                    const cash = parseFloat(cashInput.value) || 0;
                    const bank = parseFloat(bankInput.value) || 0;
                    const others = parseFloat(othersInput.value) || 0;
                    
                    // Suggestion: If you want to auto-distribute the remainder (Sanction - PF) 
                    // into the payment inputs, that would be a different logic.
                    // For now, let's just show what the user has entered vs what is expected if needed,
                    // or just calculate the total as they type.
                    
                    const total = cash + bank + others;

                    // PF logic: If deducted, expected disbursement = sanction - pf.
                    // If paid separately, expected disbursement = sanction.
                   // const pfMethod = document.querySelector('input[name="pf_payment_status"]:checked').value;
                    //const expectedTotal = pfMethod === '0' ? (sanction - pf) : sanction;
                    const expectedTotal = sanction;
                    
                    totalDisplay.value = '₹' + total.toLocaleString('en-IN');
                    
                    if(total !== expectedTotal) {
                        totalDisplay.classList.add('text-danger');
                        totalDisplay.classList.remove('text-success');
                    } else {
                        totalDisplay.classList.remove('text-danger');
                        totalDisplay.classList.add('text-success');
                    }
                    
                    if(bank > 0) {
                        bankRow.style.display = 'flex';
                    } else {
                        bankRow.style.display = 'none';
                    }
                }
                
                [cashInput, bankInput, othersInput, pfInput].forEach(input => {
                    input.addEventListener('input', calculatePaymentTotal);
                });

                document.querySelectorAll('.pf_payment_status').forEach(radio => {
                    radio.addEventListener('change', calculatePaymentTotal);
                });
                
                
                // --- Processing Fee Logic Variables (Hoisted) ---
                const schemeFeeType = "{{ $schemeDetails->processing_fee_type ?? '' }}";
                const schemeFeeValue = parseFloat("{{ $schemeDetails->processing_fee_value ?? 0 }}");
                
                // --- Gold Items Logic ---
                // Scheme Rates passed from controller: ['A' => rate, 'B' => rate, etc]
                const goldRates = @json($schemeRates ?? []); 
                let rowIndex = {{ count($items) }};
                
                function calculateRow(row, trigger) {
                    const gross = parseFloat(row.querySelector('.gross-wt').value) || 0;
                    // Fix: Use correct class .stone-ded directly
                    const stone = parseFloat(row.querySelector('.stone-ded').value) || 0;
                    const impurity = parseFloat(row.querySelector('.impurity').value) || 0;
                    
                    const net = Math.max(0, gross - stone - impurity);
                    row.querySelector('.net-wt').value = net.toFixed(3);
                    
                    const rateDisplay = row.querySelector('.rate-display');
                    const spgInput = row.querySelector('.spg-input');
                    let rate = 0;

                    if (trigger && trigger.classList.contains('carat-select')) {
                        // Grade changed, reset rate to default
                        const grade = trigger.value;
                        rate = parseFloat(goldRates[grade]) || 0;
                        rateDisplay.value = rate.toLocaleString('en-IN');
                    } else if (trigger && trigger.classList.contains('rate-display')) {
                        // Manual RPG change
                        rate = parseFloat(trigger.value.replace(/,/g, '')) || 0;
                    } else {
                        // Weight or other changed, keep existing RPG
                        rate = parseFloat(rateDisplay.value.replace(/,/g, '')) || 0;
                    }
                    
                    spgInput.value = rate;
                    
                    const valuation = Math.round(net * rate);
                    row.querySelector('.valuation-display').value = valuation.toLocaleString('en-IN');
                    row.querySelector('.valuation-input').value = valuation;
                    
                    calculateGoldTotals();
                }
                
                function calculateGoldTotals() {
                    let totalCount = 0;
                    let totalGross = 0;
                    let totalNet = 0;
                    let totalVal = 0;
                    
                    const rows = document.querySelectorAll('#step2-gold-items-table tbody tr');
                    // Iterate all BUT the last row (Totals)
                    for(let i = 0; i < rows.length - 1; i++) {
                        let row = rows[i];
                        // Ensure we are scrubbing inputs correctly
                        // Note: If using querySelector, class names must match HTML.
                        // HTML has 'gross-wt', 'stone-ded', 'impurity', 'net-wt', 'valuation-input'
                        totalCount += parseInt(row.querySelector('input[name*="[count]"]').value) || 0;
                        totalGross += parseFloat(row.querySelector('.gross-wt').value) || 0;
                        totalNet += parseFloat(row.querySelector('.net-wt').value) || 0;
                        totalVal += parseFloat(row.querySelector('.valuation-input').value) || 0;
                    }
                    
                    // Update Totals Row (Last Row)
                    const totalRow = rows[rows.length - 1];
                    if(totalRow) {
                        // Cells indices: 
                        // 0: TOTAL (colspan 2)
                        // 1: Count
                        // 2: Gross
                        // 3: Stone
                        // 4: Imp
                        // 5: Net
                        // 6: Grade(Empty)
                        // 7: Rate(Empty)
                        // 8: Val
                        // 9: Action(Empty)
                        
                        // Check if SR NO column exists? Yes. 
                        // Wait, HTML structure:
                        // Row 1 (Data): 11 cells.
                        // Row Total: 
                        // Cell 0: colspan=2 (Covers SR NO + Ornament)
                        // Cell 1: Count (Col 3 in Data)
                        // Cell 2: Gross (Col 4)
                        // Cell 3: Stone (Col 5)
                        // Cell 4: Imp (Col 6)
                        // Cell 5: Net (Col 7)
                        // Cell 6: Grade (Col 8)
                        // Cell 7: Rate (Col 9)
                        // Cell 8: Val (Col 10)
                        // Cell 9: Action (Col 11)
                        
                        // So: Count is Cell 1. Gross is Cell 2. Net is Cell 5. Val is Cell 8.
                        
                        totalRow.cells[1].textContent = totalCount;
                        totalRow.cells[2].textContent = totalGross.toFixed(3);
                        totalRow.cells[5].textContent = totalNet.toFixed(3);
                        totalRow.cells[8].textContent = totalVal.toFixed(2); // Screenshot shows decimals .00
                    }
                    
                    calculateProcessingFee();
                }

                function attachRowEvents(row) {
                    const inputs = row.querySelectorAll('input, select');
                    inputs.forEach(input => {
                        input.addEventListener('input', () => calculateRow(row, input));
                        input.addEventListener('change', () => calculateRow(row, input));
                    });
                    
                   const removeBtn = row.querySelector('.remove-row');
                    if(removeBtn) {
                        removeBtn.addEventListener('click', () => {
                            row.remove();
                            calculateGoldTotals();
                        });
                    }
                    
                    // Initial calc for this row
                    calculateRow(row, row.querySelector('.carat-select'));
                }
                
                // Initialize existing rows (Exclude totals)
                const allRows = document.querySelectorAll('#step2-gold-items-table tbody tr');
                for(let i=0; i < allRows.length - 1; i++) {
                    attachRowEvents(allRows[i]);
                }
                
                // Add Row Logic (Commented out but updated for consistency if needed)
                /*
                document.getElementById('add-step2-row').addEventListener('click', () => {
                   // ... Would need to update template to include SR NO and Grade Select
                });
                */

                function calculateProcessingFee() {
                    const sanction = parseFloat(sanctionInput.value) || 0;
                    let fee = 0;
                    
                    if (schemeFeeType === 'PERCENT') {
                        fee = (sanction * schemeFeeValue) / 100;
                    } else {
                        // Default to Fixed
                        fee = schemeFeeValue;
                    }
                    
                    pfInput.value = Math.round(fee);
                    calculatePaymentTotal();
                }
                
                sanctionInput.addEventListener('input', calculateProcessingFee);
                
                // Initial Calc
                calculateGoldTotals();
                calculatePaymentTotal(); 
            });
        </script>
        @endif

        <div class="card shadow mb-4">
            <div class="card-body text-left">
                <!-- Retrofit existing actions to only show if NOT draft/pending (handled above) OR if we need fallback -->
                @if($loan->status === 'approved')
                    <!-- Only show manual disburse if it somehow got approved without Step 2 (legacy) -->
                    <form action="{{ route('admin.loans.disburse', $loan) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">Payout Loan Now</button>
                    </form>
                @endif
                
                @if($loan->status === 'disbursed')
                    <div class="alert alert-success">
                        <strong>Loan Disbursed!</strong> <br>
                        Loan Amount: ₹{{ number_format($loan->loan_amount) }} <br>
                        @if($loan->payment_cash > 0) Cash: ₹{{ number_format($loan->payment_cash) }} <br> @endif
                        @if($loan->payment_bank > 0) Bank: ₹{{ number_format($loan->payment_bank) }} <br> @endif
                    </div>
                    
                   
                    <!-- <a href="{{-- route('admin.loans.interest_payment.create', $loan->id) --}}" class="btn btn-warning mb-3">
                        <i class="fa fa-money-bill-wave"></i> Pay Interest
                    </a> -->

                    <!-- Interest Payment History -->
                    <div class="card shadow mt-4">
                        <div class="card-header bg-dark text-white">Interest Payment History</div>
                        <div class="card-body p-0">
                            <table class="table table-bordered table-striped mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Receipt No</th>
                                        <th>Payment Date</th>
                                        <th>Days</th>
                                        <th>Pending Days</th>
                                        <th>Int. Paid</th>
                                        <th>Principal Paid</th>
                                        <th>Total Received</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($loan->interestPayments as $pay)
                                    <tr>
                                        <td>{{ $pay->receipt_no }}</td>
                                        <td>{{ $pay->payment_date->format('d-m-Y') }}</td>
                                        <td>{{ $pay->days_paid }}</td>
                                        <td>
                                            @php
                                                $totalPaidSoFar = $loan->interestPayments
                                                    ->where('id', '<=', $pay->id)
                                                    ->sum('days_paid');
                                            @endphp
                                            {{ max(0, $pay->total_days_due - $totalPaidSoFar) }}
                                        </td>
                                        <td>₹{{ number_format($pay->interest_amount, 2) }}</td>
                                        <td>₹{{ number_format($pay->principal_paid_amount, 2) }}</td>
                                        <td class="font-weight-bold">₹{{ number_format($pay->net_amount_paid, 2) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.interest_payments.print', $pay->id) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="7" class="text-center">No payment history found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
                
                @if(session('print_receipt'))
                    <script>
                        // Auto-open receipt in new tab
                        window.open("{{ route('admin.loans.print_receipt', $loan) }}", "_blank");
                    </script>
                @endif


                @if($loan->status === 'rejected')
                    <div class="alert alert-danger">
                        Loan Rejected: {{ $loan->rejection_reason }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection