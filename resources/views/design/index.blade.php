{{-- resources/views/design/index.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Design Master</h1>
        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
            <i class="fas fa-plus"></i> Add Design
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <i class="fas fa-palette me-2"></i> Designs List
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="designsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Meters/KG</th>
                            <th>Weight/Meter (kg)</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="designsTableBody">
                        @foreach($designs as $design)
                        <tr id="row-{{ $design->id }}">
                            <td>{{ $design->id }}</td>
                            <td><strong>{{ $design->code }}</strong></td>
                            <td>{{ $design->name }}</td>
                            <td>{{ number_format($design->meters_per_kg, 2) }} m</td>
                            <td>{{ number_format($design->weight_per_meter, 3) }} kg</td>
                            <td>{{ Str::limit($design->description, 50) }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-info" onclick="viewDesign({{ $design->id }})" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="editDesign({{ $design->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteDesign({{ $design->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $designs->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i> Add New Design
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createForm" action="{{ route('designs.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Design Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                            <small class="text-muted">Example: Cotton Plain, Polyester Satin</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Design Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" required>
                            <small class="text-muted">Example: CP-001, PS-002</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Meters per KG <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="meters_per_kg" class="form-control" required>
                            <small class="text-muted">How many meters from 1 KG of yarn</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Weight per Meter (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.001" name="weight_per_meter" class="form-control" required>
                            <small class="text-muted">Weight of 1 meter of fabric</small>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Enter design description..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Design</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i> Edit Design
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Design Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Design Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="edit_code" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Meters per KG <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="meters_per_kg" id="edit_meters_per_kg" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Weight per Meter (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.001" name="weight_per_meter" id="edit_weight_per_meter" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Design</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i> Design Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent">
                <!-- Content loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable
        if ($.fn.DataTable.isDataTable('#designsTable')) {
            $('#designsTable').DataTable().destroy();
        }
        
        $('#designsTable').DataTable({
            responsive: true,
            pageLength: 10,
            destroy: true,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    previous: "<",
                    next: ">"
                }
            }
        });
    });
    
    // Open Create Modal
    function openCreateModal() {
        $('#createForm')[0].reset();
        $('#createModal').modal('show');
    }
    
    // Submit Create Form
    $('#createForm').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        
        $('#loading').addClass('active');
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#createModal').modal('hide');
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
                $('#loading').removeClass('active');
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMsg = '';
                    Object.values(errors).forEach(error => {
                        errorMsg += error[0] + '\n';
                    });
                    Swal.fire('Validation Error!', errorMsg, 'error');
                } else {
                    Swal.fire('Error!', 'Something went wrong', 'error');
                }
            }
        });
    });
    
    // Edit Design
    function editDesign(id) {
        $('#loading').addClass('active');
        
        $.ajax({
            url: `/designs/${id}/edit-data`,
            method: 'GET',
            success: function(data) {
                if (data.success === false) {
                    Swal.fire('Error!', data.message, 'error');
                    $('#loading').removeClass('active');
                    return;
                }
                
                $('#edit_name').val(data.name);
                $('#edit_code').val(data.code);
                $('#edit_meters_per_kg').val(data.meters_per_kg);
                $('#edit_weight_per_meter').val(data.weight_per_meter);
                $('#edit_description').val(data.description);
                
                $('#editForm').attr('action', `/designs/${id}`);
                $('#editModal').modal('show');
                $('#loading').removeClass('active');
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                Swal.fire('Error!', 'Failed to load data for editing', 'error');
            }
        });
    }
    
    // Submit Edit Form
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        let url = $(this).attr('action');
        
        $('#loading').addClass('active');
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#editModal').modal('hide');
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
                $('#loading').removeClass('active');
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMsg = '';
                    Object.values(errors).forEach(error => {
                        errorMsg += error[0] + '\n';
                    });
                    Swal.fire('Validation Error!', errorMsg, 'error');
                } else {
                    Swal.fire('Error!', 'Something went wrong', 'error');
                }
            }
        });
    });
    
    // View Design
    function viewDesign(id) {
        $('#loading').addClass('active');
        
        $.ajax({
            url: `/designs/${id}/view`,
            method: 'GET',
            success: function(response) {
                $('#viewContent').html(response);
                $('#viewModal').modal('show');
                $('#loading').removeClass('active');
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                let errorMsg = 'Failed to load details';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire('Error!', errorMsg, 'error');
            }
        });
    }
    
    // Delete Design
    function deleteDesign(id) {
        Swal.fire({
            title: 'Delete Design?',
            text: "This action cannot be undone! Associated warps will also be affected.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#loading').addClass('active');
                
                $.ajax({
                    url: `/designs/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                        $('#loading').removeClass('active');
                    },
                    error: function(xhr) {
                        $('#loading').removeClass('active');
                        let errorMsg = 'Failed to delete';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error!', errorMsg, 'error');
                    }
                });
            }
        });
    }
</script>
@endpush
@endsection