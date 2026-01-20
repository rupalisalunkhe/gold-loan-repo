@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Know Your Customer Form (KYC) View</h3>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-danger">
                        <i class="fa fa-arrow-circle-left"></i> Back
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <table class="table table-bordered kyc-table">
                        <tr>
                            <td colspan="4" class="bg bg-light"><strong>General Details</strong></td>
                            <td rowspan="5" class="text-center align-middle" style="width:180px;">
                                @if($details['customer_photo'])
                                <img src="{{ asset('storage/'.$details['customer_photo']) }}"
                                    style="width:150px;height:180px;object-fit:cover;">
                                @else
                                <div style="width:150px;height:180px;border:1px solid #000;line-height:180px;">
                                    Photo
                                </div>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td><strong>KYC ID No</strong></td>
                            <td>{{ $details['kyc_id'] }}</td>
                            <td><strong>Loan Type</strong></td>
                            <td>{{ $details['loan_type'] }}</td>

                        </tr>

                        <tr>
                            <td><strong>Customer Name</strong></td>
                            <td>{{ $details['name'] }}</td>
                            <td><strong>Customer Age</strong></td>
                            <td>{{ $details['customer_age'] }}</td>
                        </tr>

                        <tr>
                            <td><strong>Father / Husband</strong></td>
                            <td>{{ $details['father_husband_name'] }}</td>
                            <td><strong>Residential Status</strong></td>
                            <td>{{ $details['residential_status'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>PAN No</strong></td>
                            <td>{{ $details['pan_number'] }}</td>
                            <td><strong>Marital Status</strong></td>
                            <td>{{ $details['marital_status'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Aadhar No</strong></td>
                            <td>{{ $details['aadhaar_number'] }}</td>
                            <td><strong>Residential Since</strong></td>
                            <td colspan="2">{{ $details['residential_since'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Date of Birth</strong></td>
                            <td>{{ $details['date_of_birth'] }}</td>
                            <td><strong>Education</strong></td>
                            <td colspan="2">{{ $details['education'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Gender</strong></td>
                            <td>{{ $details['gender'] }}</td>
                            <td><strong>Religion</strong></td>
                            <td colspan="2">{{ $details['religions'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Mobile No</strong></td>
                            <td>{{ $details['mobile_no'] }}</td>
                            <td><strong>Email</strong></td>
                            <td colspan="2">{{ $details['email_id'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Residential Address</strong></td>
                            <td colspan="4">{{ $details['residential_address'] }}</td>
                        </tr>

                        <tr>
                            <td><strong>Permanent Address</strong></td>
                            <td colspan="4">{{ $details['permanent_address'] }}</td>
                        </tr>


                    </table>

                    <!-- Nominee -->
                    <table class="table table-bordered kyc-table mt-4">
                        <tr>
                            <td colspan="6" class="bg bg-light"><strong>Nominee & Reference Details</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Nominee Name</strong></td>
                            <td colspan="4">{{ $details['nominee_name'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Relation</strong></td>
                            <td colspan="4">{{ $details['relationship_with_cust'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>DOB</strong></td>
                            <td colspan="4">{{ $details['nominee_dob'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nominee Mobile</strong></td>
                            <td colspan="4">{{ $details['nominee_mobile'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Reference 1</strong></td>
                            <td>{{ $details['reference_1_name'] }}</td>
                            <td><strong>Contact</strong></td>
                            <td>{{ $details['reference_1_contact'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Reference 2</strong></td>
                            <td>{{ $details['reference_2_name'] }}</td>
                            <td><strong>Contact</strong></td>
                            <td>{{ $details['reference_2_contact'] }}</td>
                        </tr>
                    </table>

                    <!-- Bank -->
                    <table class="table table-bordered kyc-table mt-4">
                        <tr>
                            <td colspan="4" class="bg bg-light"><strong>Bank Details</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Customer Name</strong></td>
                            <td>{{ $details['customer_name'] }}</td>
                            <td><strong>Bank Name</strong></td>
                            <td>{{ $details['bank_name'] }}</td>

                        </tr>
                        <tr>
                            <td><strong>Account No</strong></td>
                            <td>{{ $details['account_no'] }}</td>
                            <td><strong>Branch</strong></td>
                            <td>{{ $details['branch'] }}</td>

                        </tr>
                        <tr>
                            <td><strong>IFSC</strong></td>
                            <td>{{ $details['ifsc_code'] }}</td>
                            <td><strong>Address</strong></td>
                            <td>{{ $details['bank_address'] }}</td>
                        </tr>

                    </table>

                    <!-- Documents -->
                    <table class="table table-bordered kyc-table mt-4">
                        <tr>
                            <td colspan="4" class="bg bg-light"><strong>Borrower Required Documents</strong></td>
                        </tr>
                        <tr>
                            <td>PAN Card</td>
                            <td>
                                {{ $details['pan_card'] ? 'YES' : 'NO' }}
                                @if($details['pan_card'])
                                    <a href="{{ asset('storage/' . $details['pan_card']) }}" target="_blank" class="btn btn-sm btn-info ms-2"><i class="fa fa-eye"></i> </a>
                                @endif
                            </td>
                            <td>Rent Agreement (If Rented)</td>
                            <td>
                                {{ $details['rent_agreement'] ? 'YES' : 'NO' }}
                                @if($details['rent_agreement'])
                                    <a href="{{ asset('storage/' . $details['rent_agreement']) }}" target="_blank" class="btn btn-sm btn-info ms-2"><i class="fa fa-eye"></i></a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Aadhaar Card</td>
                            <td>
                                {{ $details['aadhaar_card'] ? 'YES' : 'NO' }}
                                @if($details['aadhaar_card'])
                                    <a href="{{ asset('storage/' . $details['aadhaar_card']) }}" target="_blank" class="btn btn-sm btn-info ms-2"><i class="fa fa-eye"></i></a>
                                @endif
                            </td>
                            <td>Account Details Xerox</td>
                            <td>
                                {{ $details['account_detail_xerox'] ? 'YES' : 'NO' }}
                                @if($details['account_detail_xerox'])
                                    <a href="{{ asset('storage/' . $details['account_detail_xerox']) }}" target="_blank" class="btn btn-sm btn-info ms-2"><i class="fa fa-eye"></i> </a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Light Bill</td>
                            <td>
                                {{ $details['light_bill'] ? 'YES' : 'NO' }}
                                @if($details['light_bill'])
                                    <a href="{{ asset('storage/' . $details['light_bill']) }}" target="_blank" class="btn btn-sm btn-info ms-2"><i class="fa fa-eye"></i> </a>
                                @endif
                            </td>
                            <td>Gas Bill</td>
                            <td>
                                {{ $details['gas_bill'] ? 'YES' : 'NO' }}
                                @if($details['gas_bill'])
                                    <a href="{{ asset('storage/' . $details['gas_bill']) }}" target="_blank" class="btn btn-sm btn-info ms-2"><i class="fa fa-eye"></i> </a>
                                @endif
                            </td>

                        </tr>
                        <tr>
                            <td>All Documnet Signed?</td>
                            <td colspan="3">{{ $details['is_signed_document'] ? 'YES' : 'NO' }}</td>

                        </tr>
                    </table>

                    <div class="text-center mt-4 no-print">
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                            ← Back
                        </a>
                        <!-- <button onclick="window.print()" class="btn btn-primary ms-2">
                                Print
                            </button> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .kyc-table td {
        font-size: 14px;
        vertical-align: middle;
    }

    @media print {
        .no-print {
            display: none;
        }
    }
</style>
@endsection