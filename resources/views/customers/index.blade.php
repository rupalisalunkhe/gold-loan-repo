@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Customer KYC Management</h3>
                    <a href="{{ route('admin.customers.create') }}" class="btn btn-dark">
                        <i class="fa fa-plus-circle" aria-hidden="true"></i> Add New Customer
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <!-- @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif -->

                    <table id="customersTable" class="table table-bordered table-striped w-100">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th width="150px">KYC ID</th>
                                <th width="120px">KYC Date</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Aadhaar</th>
                                <th>PAN</th>
                                <!-- <th>Created</th> -->
                                <th width="180px">Action</th>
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
        $('#customersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("admin.customers.datatable") }}',
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'kyc_id'
                },
                {
                    data: 'kyc_date',
                    name: 'kyc_date'
                },
                {
                    data: 'name'
                },
                {
                    data: 'mobile_number'
                },
                {
                    data: 'aadhaar_number'
                },
                {
                    data: 'pan_number'
                },
                // {
                //     data: 'created_at',
                // },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });

    $(document).on('click', '.delete-customer', function() {
        const customerId = $(this).data('id');
        const customerName = $(this).data('name');

        Swal.fire({
            title: 'Are you sure?',
            text: `You want to permanently delete "${customerName}"? This cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // AJAX Delete
                $.ajax({
                    url: `/admin/customers/${customerId}/delete`,
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                // Remove row from DataTable
                                $('#customers-table').DataTable().ajax.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Something went wrong. Please try again.', 'error');
                    }
                });
            }
        });
    });
</script>
@endsection