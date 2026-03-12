@extends('layouts.master')

@section('title', 'Branch Settings')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="mb-4">Branch Settings</h3>
                
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Branch Bank Details (For Receipts)</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.branch.update') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Account Name</label>
                                    <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $branch->bank_account_name) }}" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Bank Name</label>
                                    <input type="text" name="bank_name" value="{{ old('bank_name', $branch->bank_name) }}" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Branch Name</label>
                                    <input type="text" name="bank_branch_name" value="{{ old('bank_branch_name', $branch->bank_branch_name) }}" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Account Number</label>
                                    <input type="text" name="bank_account_no" value="{{ old('bank_account_no', $branch->bank_account_no) }}" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">IFSC Code</label>
                                    <input type="text" name="bank_ifsc_code" value="{{ old('bank_ifsc_code', $branch->bank_ifsc_code) }}" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Account Type</label>
                                    <select name="bank_account_type" class="form-control">
                                        <option value="CURRENT" {{ old('bank_account_type', $branch->bank_account_type) == 'CURRENT' ? 'selected' : '' }}>CURRENT</option>
                                        <option value="SAVINGS" {{ old('bank_account_type', $branch->bank_account_type) == 'SAVINGS' ? 'selected' : '' }}>SAVINGS</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success mt-3"><i class="fa fa-save"></i> Save Settings</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
