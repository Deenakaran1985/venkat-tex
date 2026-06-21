{{-- resources/views/warp-men/index.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Warp Men Management</h1>
        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
            <i class="fas fa-plus"></i> Add Warp Man
        </button>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-user-tie me-2"></i> Warp Men List
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="warpMenTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Experience</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="warpMenTableBody">
                        @foreach($warpMen as $warpMan)
                        <tr id="row-{{ $warpMan->id }}">
                            <td>{{ $warpMan->id }}</td>
                            <td>
                                <strong>{{ $warpMan->name }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($warpMan->address, 30) }}</small>
                             </td>
                            <td>{{ $warpMan->phone }}</td>
                            <td>{{ $warpMan->email }}</td>
                            <td>{{ $warpMan->experience_years }} years</td>
                            <td>
                                @if($warpMan->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                             </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-info" onclick="viewWarpMan({{ $warpMan->id }})" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="editWarpMan({{ $warpMan->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteWarpMan({{ $warpMan->id }})" title="Delete">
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
                {{ $warpMen->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> Add New Warp Man</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createForm" action="{{ route('warp-men.store') }}" method="POST">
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
                    <button type="submit" class="btn btn-primary">Save Warp Man</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i> Edit Warp Man</h5>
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
                    <button type="submit" class="btn btn-primary">Update Warp Man</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i> Warp Man Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#warpMenTable')) {
            $('#warpMenTable').DataTable().destroy();
        }
        $('#warpMenTable').DataTable({
            responsive: true,
            pageLength: 10,
            destroy: true,
            language: { search: "Search:", lengthMenu: "Show _MENU_ entries" }
        });
    });
    
    function openCreateModal() { $('#createForm')[0].reset(); $('#createModal').modal('show'); }
    
    $('#createForm').on('submit', function(e) {
        e.preventDefault();
        $('#loading').addClass('active');
        $.ajax({
            url: $(this).attr('action'), method: 'POST', data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#createModal').modal('hide');
                    Swal.fire('Success!', response.message, 'success').then(() => location.reload());
                } else { Swal.fire('Error!', response.message, 'error'); }
                $('#loading').removeClass('active');
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMsg = '';
                    Object.values(errors).forEach(error => { errorMsg += error[0] + '\n'; });
                    Swal.fire('Validation Error!', errorMsg, 'error');
                } else { Swal.fire('Error!', 'Something went wrong', 'error'); }
            }
        });
    });
    
    function editWarpMan(id) {
        $('#loading').addClass('active');
        $.ajax({
            url: `/warp-men/${id}/edit-data`, method: 'GET',
            success: function(data) {
                $('#edit_name').val(data.name);
                $('#edit_phone').val(data.phone);
                $('#edit_email').val(data.email);
                $('#edit_experience_years').val(data.experience_years);
                $('#edit_address').val(data.address);
                $('#edit_status').val(data.status);
                $('#editForm').attr('action', `/warp-men/${id}`);
                $('#editModal').modal('show');
                $('#loading').removeClass('active');
            },
            error: function() { $('#loading').removeClass('active'); Swal.fire('Error!', 'Failed to load data', 'error'); }
        });
    }
    
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        $('#loading').addClass('active');
        $.ajax({
            url: $(this).attr('action'), method: 'POST', data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#editModal').modal('hide');
                    Swal.fire('Success!', response.message, 'success').then(() => location.reload());
                } else { Swal.fire('Error!', response.message, 'error'); }
                $('#loading').removeClass('active');
            },
            error: function() { $('#loading').removeClass('active'); Swal.fire('Error!', 'Something went wrong', 'error'); }
        });
    });
    
    function viewWarpMan(id) {
        $('#loading').addClass('active');
        $.ajax({
            url: `/warp-men/${id}/view`, method: 'GET',
            success: function(response) { $('#viewContent').html(response); $('#viewModal').modal('show'); $('#loading').removeClass('active'); },
            error: function() { $('#loading').removeClass('active'); Swal.fire('Error!', 'Failed to load details', 'error'); }
        });
    }
    
    function deleteWarpMan(id) {
        Swal.fire({
            title: 'Delete Warp Man?', text: "This action cannot be undone!", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#loading').addClass('active');
                $.ajax({
                    url: `/warp-men/${id}`, method: 'DELETE', data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) { Swal.fire('Deleted!', response.message, 'success').then(() => location.reload()); }
                        else { Swal.fire('Error!', response.message, 'error'); }
                        $('#loading').removeClass('active');
                    },
                    error: function() { $('#loading').removeClass('active'); Swal.fire('Error!', 'Failed to delete', 'error'); }
                });
            }
        });
    }
</script>
@endpush
@endsection