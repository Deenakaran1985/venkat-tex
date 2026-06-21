{{-- resources/views/loom/index.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Loom Men Management</h1>
        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
            <i class="fas fa-plus"></i> Add Loom Man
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
            <i class="fas fa-industry me-2"></i> Loom Men List
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="loomMenTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th># Looms</th>
                            <th>Loom Types</th>
                            <th>Experience</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="loomMenTableBody">
                        @foreach($loomMen as $loomMan)
                        <tr id="row-{{ $loomMan->id }}">
                            <td>{{ $loomMan->id }}</td>
                            <td>
                                <strong>{{ $loomMan->name }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($loomMan->address, 30) }}</small>
                            </td>
                            <td>{{ $loomMan->phone }}</td>
                            <td>{{ $loomMan->email }}</td>
                            <td><span class="badge bg-info">{{ $loomMan->number_of_looms }}</span></td>
                            <td>
                                @php
                                    $types = is_array($loomMan->loom_types) ? $loomMan->loom_types : json_decode($loomMan->loom_types, true);
                                @endphp
                                @foreach($types as $type)
                                    <span class="badge bg-secondary">{{ $type }}</span>
                                @endforeach
                            </td>
                            <td>{{ $loomMan->experience_years }} years</td>
                            <td>
                                @if($loomMan->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-info" onclick="viewLoomMan({{ $loomMan->id }})" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="editLoomMan({{ $loomMan->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteLoomMan({{ $loomMan->id }})" title="Delete">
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
                {{ $loomMen->links() }}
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
                    <i class="fas fa-user-plus me-2"></i> Add New Loom Man
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createForm" action="{{ route('loom-men.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Number of Looms <span class="text-danger">*</span></label>
                            <input type="number" name="number_of_looms" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Loom Types <span class="text-danger">*</span></label>
                            <select name="loom_types[]" class="form-control" multiple required>
                                <option value="Air Jet">Air Jet Loom</option>
                                <option value="Water Jet">Water Jet Loom</option>
                                <option value="Rapier">Rapier Loom</option>
                                <option value="Projectile">Projectile Loom</option>
                                <option value="Shuttle">Shuttle Loom</option>
                                <option value="Circular">Circular Loom</option>
                            </select>
                            <small class="text-muted">Hold Ctrl to select multiple types</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Experience (Years) <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="experience_years" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Loom Man</button>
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
                    <i class="fas fa-user-edit me-2"></i> Edit Loom Man
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" id="edit_phone" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Number of Looms <span class="text-danger">*</span></label>
                            <input type="number" name="number_of_looms" id="edit_number_of_looms" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Loom Types <span class="text-danger">*</span></label>
                            <select name="loom_types[]" id="edit_loom_types" class="form-control" multiple required>
                                <option value="Air Jet">Air Jet Loom</option>
                                <option value="Water Jet">Water Jet Loom</option>
                                <option value="Rapier">Rapier Loom</option>
                                <option value="Projectile">Projectile Loom</option>
                                <option value="Shuttle">Shuttle Loom</option>
                                <option value="Circular">Circular Loom</option>
                            </select>
                            <small class="text-muted">Hold Ctrl to select multiple types</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Experience (Years) <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="experience_years" id="edit_experience_years" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="edit_address" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Loom Man</button>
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
                    <i class="fas fa-user-tie me-2"></i> Loom Man Details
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
        if ($.fn.DataTable.isDataTable('#loomMenTable')) {
            $('#loomMenTable').DataTable().destroy();
        }
        
        $('#loomMenTable').DataTable({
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
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMsg = '';
                    Object.values(errors).forEach(error => {
                        errorMsg += error[0] + '\n';
                    });
                    Swal.fire('Error!', errorMsg, 'error');
                } else {
                    Swal.fire('Error!', 'Something went wrong', 'error');
                }
            }
        });
    });
    
    // Edit Loom Man
    // View Loom Man
function viewLoomMan(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/loom-men/${id}/view`,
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

// Edit Loom Man
function editLoomMan(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/loom-men/${id}/edit-data`,
        method: 'GET',
        success: function(data) {
            if (data.success === false) {
                Swal.fire('Error!', data.message, 'error');
                $('#loading').removeClass('active');
                return;
            }
            
            $('#edit_name').val(data.name);
            $('#edit_phone').val(data.phone);
            $('#edit_email').val(data.email);
            $('#edit_number_of_looms').val(data.number_of_looms);
            $('#edit_experience_years').val(data.experience_years);
            $('#edit_address').val(data.address);
            $('#edit_status').val(data.status);
            
            // Handle multi-select loom types
            let loomTypes = data.loom_types;
            if (typeof loomTypes === 'string') {
                try {
                    loomTypes = JSON.parse(loomTypes);
                } catch(e) {
                    loomTypes = [];
                }
            }
            $('#edit_loom_types').val(loomTypes);
            
            $('#editForm').attr('action', `/loom-men/${id}`);
            $('#editModal').modal('show');
            $('#loading').removeClass('active');
        },
        error: function(xhr) {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load data for editing', 'error');
        }
    });
}
    
    // Delete Loom Man
    function deleteLoomMan(id) {
        Swal.fire({
            title: 'Delete Loom Man?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/loom-men/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to delete', 'error');
                    }
                });
            }
        });
    }
</script>
@endpush
@endsection