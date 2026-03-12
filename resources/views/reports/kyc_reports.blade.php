@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-id-card"></i> KYC Reports</h3>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.kyc') }}">
                <div class="row">
                    <!-- <div class="col-md-3">
                        <div class="form-group">
                            <label>KYC Status</label>
                            <select name="kyc_status" class="form-control">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('kyc_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="verified" {{ request('kyc_status') == 'verified' ? 'selected' : '' }}>Verified</option>
                                <option value="rejected" {{ request('kyc_status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                    </div> -->
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Name, ID, Mobile..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" class="btn btn-primary btn-block mb-2"><i class="fa fa-filter"></i> Filter</button>
                            <button type="submit" name="export" value="1" class="btn btn-success btn-block"><i class="fa fa-file-excel"></i> Export Excel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">KYC Details ({{ $customers->count() }} Records)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="reportTable" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>KYC Date</th>
                            <th>KYC ID</th>
                            <th>Name</th>
                            <th>Father/Husband</th>
                            <!-- <th>Mother</th> -->
                            <th>DOB</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Marital Status</th>
                            <th>Education</th>
                            <th>Occupation</th>
                            <th>Religion</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Aadhaar</th>
                            <th>PAN</th>
                            <th>Resident Status</th>
                            <th>Resident Since</th>
                            <th>Permanent Address</th>
                            <th>Correspondence Address</th>
                            <th>Ref 1 Name</th>
                            <th>Ref 1 Contact</th>
                            <th>Ref 2 Name</th>
                            <th>Ref 2 Contact</th>
                            <th>Reg. Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $index => $customer)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $customer->kyc_date ? date('d-m-Y', strtotime($customer->kyc_date)) : '-' }}</td>
                            <td>{{ $customer->kyc_id ?? '-' }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->father_husband_name ?? '-' }}</td>
                            <!-- <td>{{ $customer->mother_name ?? '-' }}</td> -->
                            <td>{{ $customer->date_of_birth ?? '-' }}</td>
                            <td>{{ ucfirst($customer->gender ?? '-') }}</td>
                            <td>{{ $customer->age ?? '-' }}</td>
                            <td>{{ ucfirst($customer->marital_status ?? '-') }}</td>
                            <td>{{ $customer->education ?? '-' }}</td>
                            <td>{{ $customer->occupation ?? '-' }}</td>
                            <td>{{ $customer->religions ?? '-' }}</td>
                            <td>{{ $customer->mobile_number }}</td>
                            <td>{{ $customer->email ?? '-' }}</td>
                            <td>{{ $customer->aadhaar_number ?? '-' }}</td>
                            <td>{{ $customer->pan_number ?? '-' }}</td>
                            <td>{{ ucfirst($customer->residential_status ?? '-') }}</td>
                            <td>{{ $customer->residential_since ?? '-' }}</td>
                            <td class="small">{{ $customer->permanent_address ?? '-' }}</td>
                            <td class="small">{{ $customer->correspondence_address ?? '-' }}</td>
                            <td>{{ $customer->reference1_name ?? '-' }}</td>
                            <td>{{ $customer->reference1_contact ?? '-' }}</td>
                            <td>{{ $customer->reference2_name ?? '-' }}</td>
                            <td>{{ $customer->reference2_contact ?? '-' }}</td>
                            <td>{{ $customer->created_at ? $customer->created_at->format('d-m-Y') : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="26" class="text-center">No records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#reportTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
        });
    });
</script>
@endsection
