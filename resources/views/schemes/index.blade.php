@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Gold Loan Schemes</h3>
                <a href="{{ route('admin.schemes.create') }}" class="btn btn-dark">
                    <i class="fa fa-plus-circle"></i> Add Scheme
                </a>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">

                    <table id="schemeTable" class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Scheme Name</th>
                                <th>Interest %</th>
                                <th>Tenure (Days)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>

        </div>
</section>

<script>
    $(function() {
        $('#schemeTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("admin.schemes.datatable") }}',
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false
                },
                {
                    data: 'scheme_name'
                },
                {
                    data: 'monthly_interest_rate'
                },
                {
                    data: 'tenure_days'
                },
                {
                    data: 'status',
                    orderable: false
                },
                {
                    data: 'action',
                    orderable: false
                }
            ]
        });

        $(document).on('click', '.delete-btn', function() {
            if (!confirm('Delete this scheme?')) return;

            $.ajax({
                url: '/admin/schemes/' + $(this).data('id'),
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    $('#schemeTable').DataTable().ajax.reload();
                }
            });
        });
    });
</script>
@endsection