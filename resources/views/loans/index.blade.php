@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Gold Loan Management</h3>
                    <a href="{{ route('admin.loans.create') }}" class="btn btn-dark">
                        <i class="fa fa-plus-circle" aria-hidden="true"></i> New Loan Application
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
                    </div>
                    <div class="card-body">
                        <form id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="filter_status">Status</label>
                                        <select class="form-control" id="filter_status" name="status">
                                            <option value="">All Statuses</option>
                                            <option value="draft">Draft</option>
                                            <option value="pending_approval">Pending Approval</option>
                                            <option value="approved">Approved</option>
                                            <option value="disbursed">Disbursed</option>
                                            <option value="rejected">Rejected</option>
                                            <option value="closed">Closed</option>
                                            <option value="defaulted">Defaulted</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="filter_customer">Customer</label>
                                        <select class="form-control select2" id="filter_customer" name="customer_id">
                                            <option value="">All Customers</option>
                                            @foreach($customers as $cust)
                                                <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->kyc_id }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="filter_start_date">From Date</label>
                                        <input type="date" class="form-control" id="filter_start_date" name="start_date">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="filter_end_date">To Date</label>
                                        <input type="date" class="form-control" id="filter_end_date" name="end_date">
                                    </div>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <div class="form-group w-100">
                                        <button type="button" class="btn btn-primary btn-block" id="btn-filter">
                                            <i class="fa fa-filter"></i> Filter
                                        </button>
                                        <button type="button" class="btn btn-secondary btn-block mt-2" id="btn-reset">
                                            <i class="fa fa-undo"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    @endif

                    <table id="loansTable" class="table table-bordered table-striped w-100">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>App No / Loan No</th>
                                <th>Customer Details</th>
                                <th>Req. Amount</th>
                                <th>Disb. Amount</th>
                                <th>Net Weight</th>
                                <th>Status</th>
                                <th>App Date</th>
                                <th>Disb Date</th>
                                <th>Branch</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(function() {
        // Initialize Select2 if available
        if($.fn.select2) {
            $('.select2').select2({
                placeholder: "Select Customer",
                allowClear: true,
                width: '100%'
            });
        }

        var table = $('#loansTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            scrollX: true,
            // scrollY: "1000px",
            scrollCollapse: true,
            ajax: {
                url: '{{ route("admin.loans.datatable") }}',
                data: function (d) {
                    d.status = $('#filter_status').val();
                    d.customer_id = $('#filter_customer').val();
                    d.start_date = $('#filter_start_date').val();
                    d.end_date = $('#filter_end_date').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'application_no',
                    width: '150px'
                },
                {
                    data: 'customer_details',
                    orderable: false,
                    width: '300px'
                },
                {
                    data: 'requested_amount'
                },
                {
                    data: 'loan_amount'
                },
                {
                    data: 'net_weight'
                },
                {
                    data: 'status_badge',
                    orderable: false
                },
                {
                    data: 'application_date',
                    width: '150px'
                },
                {
                    data: 'loan_date',
                    width: '150px'
                },
                {
                    data: 'branch_name'
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false,
                    width: '150px'
                }
            ],
            order: [
                [9, 'desc']
            ] // Latest applications first
        });
        
        // Filter Button
        $('#btn-filter').click(function(){
            table.draw();
        });
        
        // Reset Button
        $('#btn-reset').click(function(){
            $('#filterForm')[0].reset();
            $('#filter_customer').val(null).trigger('change'); // Reset Select2
            table.draw();
        });
    });
</script>
@endsection