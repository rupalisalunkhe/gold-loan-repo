@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Loan Closing History</h3>
                    <a href="{{ route('admin.loan-closing.select') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Loan Closing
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
                                <div class="col-md-4">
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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="filter_start_date">From Date</label>
                                        <input type="date" class="form-control" id="filter_start_date" name="start_date">
                                    </div>
                                </div>
                                <div class="col-md-3">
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
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    @endif

                    <table id="closingTable" class="table table-bordered table-striped w-100">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Loan No</th>
                                <th>Customer</th>
                                <th>Loan Amount</th>
                                <th>Loan Date</th>
                                <th>Status</th>
                                <th>Action</th>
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
        if($.fn.select2) {
            $('.select2').select2({
                placeholder: "Select Customer",
                allowClear: true,
                width: '100%'
            });
        }

        var table = $('#closingTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("admin.loan-closing.datatable") }}',
                data: function (d) {
                    d.customer_id = $('#filter_customer').val();
                    d.start_date = $('#filter_start_date').val();
                    d.end_date = $('#filter_end_date').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'loan_no' },
                { data: 'customer_details', orderable: false },
                { data: 'loan_amount' },
                { data: 'loan_date' },
                { data: 'status_badge', orderable: false, searchable: false },
                { data: 'action', orderable: false, searchable: false }
            ],
            order: [[4, 'desc']]
        });
        
        $('#btn-filter').click(function(){
            table.draw();
        });
    });
</script>
@endsection
