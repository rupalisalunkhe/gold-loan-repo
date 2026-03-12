{{-- resources/views/admin/customers/edit.blade.php --}}

@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Edit Know Your Customer (KYC) - {{ $customer->name }}</h3>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-danger">
                        <i class="fa fa-arrow-circle-left"></i> Back
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">

                    <!-- Global Validation Errors -->
                    <!-- @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif -->

                    <form action="{{ route('admin.customers.update', $customer) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="accordion" id="kycAccordion">

                            <!-- General Details -->
                            <div class="accordion-item border rounded mb-3 shadow-sm">
                                <h2 class="accordion-header" id="headingGeneral">
                                    <button class="accordion-button bg-light text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGeneral">
                                        General Details
                                    </button>
                                </h2>
                                <div id="collapseGeneral" class="accordion-collapse collapse show" data-bs-parent="#kycAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-4">

                                            <div class="col-10">
                                                <div class="row g-3">

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">KYC ID NO. <span class="text-danger">*</span></label>
                                                        <input type="text" name="kyc_id" class="form-control" value="{{ old('kyc_id', $customer->kyc_id) }}">
                                                        @error('kyc_id') <small class="text-danger">{{ $message }}</small> @enderror
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">KYC Date <span class="text-danger">*</span></label>
                                                        <input type="date" name="kyc_date" class="form-control" value="{{ old('kyc_date', $customer->kyc_date) }}">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Customer Name <span class="text-danger">*</span></label>
                                                        <input type="text"
                                                            name="name"
                                                            class="form-control @error('name') is-invalid @enderror"
                                                            value="{{ old('name', $customer->name) }}">
                                                        @error('name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Father/Husband Name</label>
                                                        <input type="text"
                                                            name="father_husband_name"
                                                            class="form-control @error('father_husband_name') is-invalid @enderror"
                                                            value="{{ old('father_husband_name', $customer->father_husband_name) }}">
                                                        @error('father_husband_name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <!-- Mobile Number with .mobile class -->
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Mobile No. <span class="text-danger">*</span></label>
                                                        <input type="text"
                                                            name="mobile_number"
                                                            class="form-control mobile @error('mobile_number') is-invalid @enderror"
                                                            maxlength="10"
                                                            value="{{ old('mobile_number', $customer->mobile_number) }}"
                                                            placeholder="9876543210">
                                                        @error('mobile_number')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Aadhaar No. <span class="text-danger">*</span></label>
                                                        <input type="text" name="aadhaar_number" class="form-control aadhar @error('aadhaar_number') is-invalid @enderror"
                                                            maxlength="12" value="{{ old('aadhaar_number', $customer->aadhaar_number) }}">
                                                        @error('aadhaar_number')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">PAN No. <span class="text-danger">*</span></label>
                                                        <input type="text"
                                                            name="pan_number"
                                                            class="form-control @error('pan_number') is-invalid @enderror"
                                                            maxlength="10"
                                                            style="text-transform:uppercase"
                                                            value="{{ old('pan_number', $customer->pan_number) }}">
                                                        @error('pan_number')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Email ID</label>
                                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer->email) }}">
                                                        @error('email')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Date of Birth</label>
                                                        <input type="date"
                                                            name="date_of_birth"
                                                            class="form-control @error('date_of_birth') is-invalid @enderror"
                                                            value="{{ old('date_of_birth', $customer->date_of_birth) }}">
                                                        @error('date_of_birth')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Customer Age</label>
                                                        <input type="number"
                                                            name="age"
                                                            class="form-control @error('age') is-invalid @enderror"
                                                            min="18"
                                                            value="{{ old('age', $customer->age) }}">
                                                        @error('age')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Marital Status</label>
                                                        <select name="marital_status" class="form-select @error('marital_status') is-invalid @enderror">
                                                            <option value="">Select</option>
                                                            <option value="married" {{ old('marital_status', $customer->marital_status) == 'married' ? 'selected' : '' }}>Married</option>
                                                            <option value="unmarried" {{ old('marital_status', $customer->marital_status) == 'unmarried' ? 'selected' : '' }}>Unmarried</option>
                                                            <option value="other" {{ old('marital_status', $customer->marital_status) == 'other' ? 'selected' : '' }}>Other</option>
                                                        </select>
                                                        @error('marital_status')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Education</label>
                                                        <input type="text"
                                                            name="education"
                                                            class="form-control @error('education') is-invalid @enderror"
                                                            value="{{ old('education', $customer->education) }}">
                                                        @error('education')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Gender <span class="text-danger">*</span></label>
                                                        <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                                            <option value="">Select</option>
                                                            <option value="Male" {{ old('gender', $customer->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                                            <option value="Female" {{ old('gender', $customer->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                                            <option value="Other" {{ old('gender', $customer->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                                        </select>
                                                        @error('gender')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                         <div class="col-md-4">
                                                        <label class="form-label fw-bold">Loan Type <span class="text-danger">*</span></label>
                                                        <select name="loan_type" class="form-select @error('loan_type') is-invalid @enderror">
                                                            <option value="">Select</option>
                                                            <option value="Secured" {{ old('loan_type', $customer->loan_type) == 'Secured' ? 'selected' : '' }}>Secured</option>
                                                            <option value="Unsecured" {{ old('loan_type', $customer->loan_type) == 'Unsecured' ? 'selected' : '' }}>Unsecured</option>
                                                        </select>
                                                        @error('loan_type')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Religion</label>
                                                        <input type="text"
                                                            name="religions"
                                                            class="form-control @error('religions') is-invalid @enderror"
                                                            value="{{ old('religions', $customer->religions) }}">
                                                        @error('religions')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Residential Status</label>
                                                        <select name="residential_status" class="form-select @error('residential_status') is-invalid @enderror">
                                                            <option value="">Select</option>
                                                            <option value="own" {{ old('residential_status', $customer->residential_status) == 'own' ? 'selected' : '' }}>Own</option>
                                                            <option value="rented" {{ old('residential_status', $customer->residential_status) == 'rented' ? 'selected' : '' }}>Rented</option>
                                                            <option value="parental" {{ old('residential_status', $customer->residential_status) == 'parental' ? 'selected' : '' }}>Parental</option>
                                                            <option value="other" {{ old('residential_status', $customer->residential_status) == 'other' ? 'selected' : '' }}>Other</option>
                                                        </select>
                                                        <!-- @error('residential_status')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror -->
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">Residential Since</label>
                                                        <input type="text"
                                                            name="residential_since"
                                                            class="form-control @error('residential_since') is-invalid @enderror"
                                                            value="{{ old('residential_since', $customer->residential_since) }}">
                                                        @error('residential_since')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                </div>
                                            </div>

                                            <!-- Customer Photo -->
                                            <div class="col-2 text-center">
                                                <div class="mx-auto d-inline-block border border-dark p-2 bg-white rounded">
                                                    <img id="photo_preview"
                                                        src="{{ $customer->customer_photo_path ? asset('storage/' . $customer->customer_photo_path) : asset('images/placeholder-photo.png') }}"
                                                        class="img-fluid"
                                                        style="width:150px; height:150px; object-fit:cover;">
                                                </div>
                                                <div class="mt-3 d-flex flex-column gap-2">
                                                    <label class="btn btn-outline-primary btn-sm mb-0">
                                                        <i class="fa fa-upload"></i> Change Photo
                                                        <input type="file"
                                                            name="customer_photo"
                                                            hidden
                                                            accept="image/*"
                                                            onchange="previewImage(event)">
                                                    </label>
                                                    <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#webcamModal">
                                                        <i class="fa fa-camera"></i> Capture Photo
                                                    </button>
                                                    <input type="hidden" name="customer_photo_captured" id="customer_photo_captured">
                                                    @error('customer_photo')
                                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Addresses -->
                                            <div class="col-12 mt-4">
                                                <div class="row g-3">
                                               


                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Residential Address <span class="text-danger">*</span></label>
                                                        <textarea name="residential_address"
                                                            class="form-control @error('residential_address') is-invalid @enderror"
                                                            rows="3">{{ old('residential_address', $customer->addresses()->where('address_type', 'correspondence')->where('is_current', 1)->first()?->address ?? '') }}</textarea>
                                                        @error('residential_address')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Permanent Address</label>
                                                        <textarea name="permanent_address"
                                                            class="form-control @error('permanent_address') is-invalid @enderror"
                                                            rows="3">{{ old('permanent_address', $customer->addresses()->where('address_type', 'permanent')->where('is_current', 1)->first()?->address ?? '') }}</textarea>
                                                        @error('permanent_address')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Nominee & Reference -->
                            <div class="accordion-item border rounded mb-3 shadow-sm">
                                <h2 class="accordion-header" id="headingNominee">
                                    <button class="accordion-button collapsed bg-light text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNominee">
                                        Nominee & Reference Details
                                    </button>
                                </h2>
                                <div id="collapseNominee" class="accordion-collapse collapse show" data-bs-parent="#kycAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Nominee Name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="nominee_name"
                                                    class="form-control @error('nominee_name') is-invalid @enderror"
                                                    value="{{ old('nominee_name', $nominee?->nominee_name) }}">
                                                @error('nominee_name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Relationship <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="nominee_relationship"
                                                    class="form-control @error('nominee_relationship') is-invalid @enderror"
                                                    value="{{ old('nominee_relationship', $nominee?->relationship) }}">
                                                @error('nominee_relationship')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Nominee Mobile with .mobile class -->
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Nominee Mobile <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="nominee_mobile"
                                                    class="form-control mobile @error('nominee_mobile') is-invalid @enderror"
                                                    maxlength="10"
                                                    value="{{ old('nominee_mobile', $nominee?->mobile) }}"
                                                    placeholder="9876543210">
                                                @error('nominee_mobile')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Nominee DOB</label>
                                                <input type="date"
                                                    name="nominee_dob"
                                                    class="form-control @error('nominee_dob') is-invalid @enderror"
                                                    value="{{ old('nominee_dob', $nominee?->age ? \Carbon\Carbon::today()->subYears($nominee->age)->format('Y-m-d') : '') }}">
                                                @error('nominee_dob')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Reference 1 Name</label>
                                                <input type="text"
                                                    name="reference1_name"
                                                    class="form-control @error('reference1_name') is-invalid @enderror"
                                                    value="{{ old('reference1_name', $customer->reference1_name) }}">
                                                @error('reference1_name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Reference 1 Contact with .mobile class -->
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Reference 1 Contact</label>
                                                <input type="text"
                                                    name="reference1_contact"
                                                    class="form-control mobile @error('reference1_contact') is-invalid @enderror"
                                                    maxlength="10"
                                                    value="{{ old('reference1_contact', $customer->reference1_contact) }}"
                                                    placeholder="9876543210">
                                                @error('reference1_contact')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Reference 2 Name</label>
                                                <input type="text"
                                                    name="reference2_name"
                                                    class="form-control @error('reference2_name') is-invalid @enderror"
                                                    value="{{ old('reference2_name', $customer->reference2_name) }}">
                                                @error('reference2_name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Reference 2 Contact with .mobile class -->
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Reference 2 Contact</label>
                                                <input type="text"
                                                    name="reference2_contact"
                                                    class="form-control mobile @error('reference2_contact') is-invalid @enderror"
                                                    maxlength="10"
                                                    value="{{ old('reference2_contact', $customer->reference2_contact) }}"
                                                    placeholder="9876543210">
                                                @error('reference2_contact')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Details -->
                            <div class="accordion-item border rounded mb-3 shadow-sm">
                                <h2 class="accordion-header" id="headingBank">
                                    <button class="accordion-button collapsed bg-light text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBank">
                                        Bank Details
                                    </button>
                                </h2>
                                <div id="collapseBank" class="accordion-collapse collapse show" data-bs-parent="#kycAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Account Name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="customer_name"
                                                    class="form-control @error('customer_name') is-invalid @enderror"
                                                    value="{{ old('customer_name', $bank?->customer_name) }}">
                                                @error('customer_name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Bank Name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="bank_name"
                                                    class="form-control @error('bank_name') is-invalid @enderror"
                                                    value="{{ old('bank_name', $bank?->bank_name) }}">
                                                @error('bank_name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Account No. <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="bank_account_no"
                                                    class="form-control @error('bank_account_no') is-invalid @enderror"
                                                    value="{{ old('bank_account_no', $bank?->account_no) }}">
                                                @error('bank_account_no')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">IFSC Code <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="bank_ifsc"
                                                    class="form-control @error('bank_ifsc') is-invalid @enderror"
                                                    style="text-transform:uppercase"
                                                    value="{{ old('bank_ifsc', $bank?->ifsc_code) }}">
                                                @error('bank_ifsc')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Branch <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    name="bank_branch"
                                                    class="form-control @error('bank_branch') is-invalid @enderror"
                                                    value="{{ old('bank_branch', $bank?->branch) }}">
                                                @error('bank_branch')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Bank Address </label>
                                                <input type="text"
                                                    name="bank_address"
                                                    class="form-control @error('bank_address') is-invalid @enderror"
                                                    value="{{ old('bank_address', $bank?->bank_address) }}">
                                                @error('bank_address')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Uploads -->
                            <div class="accordion-item border rounded mb-3 shadow-sm">
                                <h2 class="accordion-header" id="headingDocs">
                                    <button class="accordion-button collapsed bg-light text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDocs">
                                        KYC Documents (Upload new to replace)
                                    </button>
                                </h2>
                                <div id="collapseDocs" class="accordion-collapse collapse show" data-bs-parent="#kycAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-4">
                                            @php
                                            $docLabels = [
                                            'pan_card' => 'PAN Card',
                                            'aadhaar_card' => 'Aadhaar Card',
                                            'light_bill' => 'Light Bill / Address Proof',
                                            'gas_bill' => 'Gas Bill / Address Proof',
                                            'rent_agreement' => 'Rent Agreement (if rented)',
                                            'account_detail_xerox' => 'Account Detail Xerox',
                                            'other' => 'Other Document',
                                            ];
                                            @endphp

                                            @foreach($docLabels as $key => $label)
                                            <div class="col-md-6 mb-3">
                                                <div class="row align-items-center">
                                                    <div class="col-md-5">
                                                        <label class="form-label fw-bold mb-0">
                                                            {{ $label }}
                                                            @if(in_array($key, ['pan_card', 'aadhaar_card']))
                                                            <span class="text-danger">*</span>
                                                            @endif
                                                        </label>
                                                    </div>
                                                    <div class="col-md-7 d-flex align-items-center">
                                                        @php
                                                        $currentPath = $documents[$key] ?? ($key === 'rent_agreement' || $key === 'other' ? ($documents['other'] ?? null) : null);
                                                        @endphp
                                                         <input type="file"
                                                            name="documents[{{ $key }}]"
                                                            class="form-control me-2 form-control-sm @error('documents.' . $key) is-invalid @enderror"
                                                            accept=".pdf,.jpg,.jpeg,.png">
                                                        @if($currentPath)
                                                        <a href="{{ asset('storage/' . $currentPath) }}" target="_blank" class="btn btn-sm btn-info me-2" title="View Current">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-danger delete-document"
                                                            data-customer-id="{{ $customer->id }}"
                                                            data-document-type="{{ $key }}"
                                                            title="Delete Document">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                        @endif
        
                                                       
                                                    </div>
                                                    @error('documents.' . $key)
                                                    <div class="col-md-7 offset-md-5 mt-1">
                                                        <small class="text-danger">{{ $message }}</small>
                                                    </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            @endforeach
        
                                            <div class="col-md-12 mt-3">
                                                <div class="row align-items-center">
                                                    <div class="col-md-3">
                                                        <label class="form-label fw-bold mb-0">All Documents Are Signed?</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <div class="form-check form-switch">
                                                            <input type="checkbox"
                                                                name="is_signed_document"
                                                                class="form-control form-check-input toggle"
                                                                value="1"
                                                                id="is_signed_document"
                                                                {{ old('is_signed_document', $customer->is_signed_document ?? 0) == 1 ? 'checked' : '' }} style="width: 50px;">
                                                        </div>
                                                        @error('is_signed_document')
                                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="text-center mt-5">
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary btn-lg px-5 me-3">
                                <i class="fa fa-ban"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-dark btn-lg px-5">
                                <i class="fa fa-address-card"></i> Update KYC
                            </button>
                        </div>
                    </form>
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
                <h5 class="modal-title" id="webcamModalLabel"><i class="fa fa-camera"></i> Capture Customer Photo</h5>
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
                    <i class="fa fa-info-circle"></i> Please ensure your face is clearly visible in the frame.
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
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('photo_preview').src = reader.result;
            // Clear captured webcam photo if a file is selected
            if (document.getElementById('customer_photo_captured')) {
                document.getElementById('customer_photo_captured').value = '';
            }
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    // Enforce 10-digit mobile number for fields with class "mobile"
    document.querySelectorAll('.mobile').forEach(function(input) {
        input.addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, ''); // Remove non-digits
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });
    });
    document.querySelectorAll('.aadhar').forEach(function(input) {
        input.addEventListener('input', function(e) {
            // Remove any non-digit characters
            this.value = this.value.replace(/\D/g, '');
            // Limit to 12 digits
            if (this.value.length > 12) {
                this.value = this.value.slice(0, 12);
            }
        });
    });

    // Webcam Handling
    let stream = null;
    const webcamModal = document.getElementById('webcamModal');
    const webcamFeed = document.getElementById('webcam_feed');
    const webcamCanvas = document.getElementById('webcam_canvas');
    const captureBtn = document.getElementById('capture_btn');
    const cameraLoading = document.getElementById('camera_loading');
    const photoPreview = document.getElementById('photo_preview');
    const capturedInput = document.getElementById('customer_photo_captured');
    const fileInput = document.querySelector('input[name="customer_photo"]');

    webcamModal.addEventListener('shown.bs.modal', async function () {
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
            bootstrap.Modal.getInstance(webcamModal).hide();
        }
    });

    webcamModal.addEventListener('hidden.bs.modal', function () {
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
        photoPreview.src = imageData;
        capturedInput.value = imageData;
        
        // Clear file input if a photo was captured via webcam
        fileInput.value = '';
        
        // Close modal
        bootstrap.Modal.getInstance(webcamModal).hide();
    });

    // Handle document deletion
    document.querySelectorAll('.delete-document').forEach(function(button) {
        button.addEventListener('click', function() {
            const customerId = this.getAttribute('data-customer-id');
            const documentType = this.getAttribute('data-document-type');
            const buttonElement = this;

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this document?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send AJAX request to delete
                    fetch(`/admin/customers/${customerId}/documents/${documentType}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Deleted!', data.message, 'success');
                            // Remove the view and delete buttons
                            buttonElement.previousElementSibling.remove(); // Remove view button
                            buttonElement.remove(); // Remove delete button
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error!', 'Failed to delete document.', 'error');
                    });
                }
            });
        });
    });
</script>
@endsection