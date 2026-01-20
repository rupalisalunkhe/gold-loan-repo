@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Take External Loan on Gold Packets</h3>
                    <a href="{{ route('admin.external-loans.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.external-loans.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Loan Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="external_loan_no">External Loan No <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('external_loan_no') is-invalid @enderror" id="external_loan_no" name="external_loan_no" value="{{ old('external_loan_no') }}">
                                    @error('external_loan_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="bank_name">Bank / Finance Company Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" value="{{ old('bank_name') }}">
                                    @error('bank_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="loan_amount">Loan Amount (₹) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control @error('loan_amount') is-invalid @enderror" id="loan_amount" name="loan_amount" value="{{ old('loan_amount') }}">
                                    @error('loan_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="interest_rate">Interest Rate (% Annual) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control @error('interest_rate') is-invalid @enderror" id="interest_rate" name="interest_rate" value="{{ old('interest_rate') }}">
                                    @error('interest_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="loan_date">Loan Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('loan_date') is-invalid @enderror" id="loan_date" name="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}">
                                    @error('loan_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="duration_months">Duration (Months)</label>
                                    <input type="number" class="form-control @error('duration_months') is-invalid @enderror" id="duration_months" name="duration_months" value="{{ old('duration_months') }}">
                                    @error('duration_months')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="description">Description / Notes</label>
                                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Select Gold Packets <span class="text-danger">*</span></h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <input type="text" id="packetSearch" class="form-control" placeholder="Search by Packet, Loan or App No...">
                            </div>
                            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                <table class="table table-sm table-hover" id="packetTable">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="selectAll"></th>
                                            <th>Packet No</th>
                                            <th>App No</th>
                                            <th>Loan No</th>
                                            <th>Customer</th>
                                            <th>Weight</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($availablePackets as $packet)
                                        <tr class="packet-row">
                                            <td><input type="checkbox" name="packet_ids[]" value="{{ $packet->id }}" class="packet-chk"></td>
                                            <td class="searchable-packet small">{{ $packet->packet_no }}</td>
                                            <td class="searchable-app small">{{ $packet->application_no }}</td>
                                            <td class="searchable-loan small">{{ $packet->loan_no }}</td>
                                            <td class="searchable-customer small">{{ $packet->customer->name }}</td>
                                            <td class="small">{{ $packet->net_weight }}g</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No gold packets available in office.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @error('packet_ids')
                                <div class="text-danger mt-2 small">{{ $message }}</div>
                            @enderror
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa fa-save"></i> Save External Loan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.packet-chk');
        checkboxes.forEach(chk => {
            // Only toggle visible items if search is active? 
            // Usually select all means ALL items even if hidden by search.
            chk.checked = this.checked;
        });
    });

    // Search functionality
    document.getElementById('packetSearch').addEventListener('keyup', function() {
        let filter = this.value.toUpperCase();
        let rows = document.querySelectorAll('.packet-row');

        rows.forEach(row => {
            let packetNo = row.querySelector('.searchable-packet').textContent.toUpperCase();
            let appNo = row.querySelector('.searchable-app').textContent.toUpperCase();
            let loanNo = row.querySelector('.searchable-loan').textContent.toUpperCase();

            if (packetNo.indexOf(filter) > -1 || appNo.indexOf(filter) > -1 || loanNo.indexOf(filter) > -1) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
</script>
@endsection
