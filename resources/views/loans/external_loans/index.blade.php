@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>External Loans (Gold Pledged to Bank)</h3>
                    <a href="{{ route('admin.external-loans.create') }}" class="btn btn-dark">
                        <i class="fa fa-plus-circle" aria-hidden="true"></i> Take External Loan
                    </a>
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

                    <table id="externalLoansTable" class="table table-bordered table-striped w-100">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Loan No</th>
                                <th>Bank Name</th>
                                <th>Amount</th>
                                <th>Interest Rate</th>
                                <th>Loan Date</th>
                                <th>Status</th>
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
        var table = $('#externalLoansTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: '{{ route("admin.external-loans.index") }}',
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'external_loan_no', name: 'external_loan_no'},
                {data: 'bank_name', name: 'bank_name'},
                {data: 'loan_amount', name: 'loan_amount'},
                {data: 'interest_rate', name: 'interest_rate'},
                {data: 'loan_date', name: 'loan_date'},
                {data: 'status_badge', name: 'status_badge', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ]
        });
    });
</script>
@endsection
