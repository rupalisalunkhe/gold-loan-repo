@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Gold Rates Management</h3>
                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#goldRateModal">
                        <i class="fa fa-plus"></i> Add New Rate
                    </button>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="p-3">
                <table id="goldRatesTable" class="table table-bordered table-striped w-100">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>No</th>
                            <th>Caret</th>
                            <th>Rate per Gram (₹)</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="goldRateModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="goldRateForm">
                    @csrf
                    <input type="hidden" id="rate_id" name="rate_id">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add Gold Rate</h5>
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="caret">Caret <span class="text-danger">*</span></label>
                            <select name="caret" id="caret" class="form-control" required>
                                <option value="">Select Caret</option>
                                <option value="18">18K</option>
                                <option value="20">20K</option>
                                <option value="21">21K</option>
                                <option value="22">22K</option>
                                <option value="24">24K</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="rate_per_gram">Rate per Gram (₹) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="rate_per_gram" id="rate_per_gram"
                                class="form-control" placeholder="e.g. 5500.50" required>
                        </div>

                        <div class="form-group">
                            <label for="rate_date">Date <span class="text-danger">*</span></label>
                            <input type="date" name="rate_date" id="rate_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active">
                                <label class="custom-control-label" for="is_active">
                                    Set as Active Rate for this Caret
                                </label>
                                <small class="form-text text-muted">
                                    If checked, this rate will become the current active rate for the selected caret.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Toastr CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    // Toastr Configuration
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        preventDuplicates: true,
        timeOut: 5000
    };

    function reloadTable() {
        $('#goldRatesTable').DataTable().ajax.reload(null, false);
    }

    $(document).ready(function() {

        // Initialize DataTable with scrollX for horizontal scrolling
        $('#goldRatesTable').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            ajax: '{{ route("admin.gold_rates.fetch") }}',
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'caret',
                    render: function(data) {
                        return data + 'K';
                    }
                },
                {
                    data: 'rate_per_gram'
                },
                {
                    data: 'rate_date'
                },
                {
                    data: 'is_active',
                    name: 'is_active'
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            order: [
                [3, 'desc']
            ]
        });

        // Open modal for Add New
        $('[data-bs-target="#goldRateModal"]').on('click', function() {
            $('#goldRateForm')[0].reset();
            $('#rate_id').val('');
            $('#modalTitle').text('Add Gold Rate');
            $('#submitBtn').text('Save');
            $('#is_active').prop('checked', false);
        });

        // Edit Button
        $(document).on('click', '.edit-btn', function() {
            let id = $(this).data('id');
            let url = '{{ route("admin.gold_rates.edit", ":id") }}'.replace(':id', id);

            $.get(url, function(data) {
                $('#modalTitle').text('Edit Gold Rate');
                $('#rate_id').val(data.id);
                $('#caret').val(data.caret);
                $('#rate_per_gram').val(data.rate_per_gram);
                $('#rate_date').val(data.rate_date);
                $('#is_active').prop('checked', data.is_active == 1);
                $('#submitBtn').text('Update');
                $('#goldRateModal').modal('show');
            }).fail(function() {
                toastr.error('Failed to load rate data.');
            });
        });

        // Form Submit (Add or Update)
        $('#goldRateForm').on('submit', function(e) {
            e.preventDefault();

            let id = $('#rate_id').val();
            let url = id ?
                '{{ route("admin.gold_rates.update", ":id") }}'.replace(':id', id) :
                '{{ route("admin.gold_rates.store") }}';
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#goldRateModal').modal('hide');
                        reloadTable();
                        toastr.success(response.message);
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Something went wrong!';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = Object.values(xhr.responseJSON.errors);
                        errorMsg = errors[0][0] || errors[0];
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    toastr.error(errorMsg);
                }
            });
        });

        // Activate Button
        $(document).on('click', '.activate-btn', function() {
            let id = $(this).data('id');
            let url = '{{ route("admin.gold_rates.activate", ":id") }}'.replace(':id', id);

            if (confirm('Set this rate as active? All other rates for this caret will be deactivated.')) {
                $.post(url, {
                    _token: '{{ csrf_token() }}'
                }, function(response) {
                    reloadTable();
                    toastr.success(response.message);
                }).fail(function() {
                    toastr.error('Failed to activate rate.');
                });
            }
        });

        // Delete Button
        $(document).on('click', '.delete-btn', function() {
            if (confirm('Are you sure you want to delete this gold rate?')) {
                let id = $(this).data('id');
                let url = '{{ route("admin.gold_rates.destroy", ":id") }}'.replace(':id', id);

                $.ajax({
                    url: url,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        reloadTable();
                        toastr.success(response.message);
                    },
                    error: function() {
                        toastr.error('Failed to delete rate.');
                    }
                });
            }
        });

    });
</script>
@endsection