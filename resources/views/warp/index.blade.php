{{-- resources/views/warp/index.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Warp Management</h1>
        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
            <i class="fas fa-plus"></i> Create New Warp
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
            <i class="fas fa-thread me-2"></i> Warp Records
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="warpsTable">
                    <thead>
                        <tr>
                            <th>Warp No</th>
                            <th>Warp Man</th>
                            <th>Design</th>
                            <th>Warp Weight (kg)</th>
                            <th>Total Meters</th>
                            <th>Date</th>
                            <th>Weft Given</th>
                            <th>Production</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="warpsTableBody">
                        @forelse($warps as $warp)
                        @php
                            $totalWeftGiven = $warp->weftEntries->sum('weft_kgs');
                            $totalProduction = $warp->productions->sum('quantity');
                            $completionPercent = $warp->total_meters > 0 ? ($totalProduction / $warp->total_meters) * 100 : 0;
                        @endphp
                        <tr id="row-{{ $warp->id }}">
                            <td><strong>{{ $warp->warp_no }}</strong></td>
                            <td>{{ $warp->warpMan->name ?? 'N/A' }}<br>
                                <small class="text-muted">Exp: {{ $warp->warpMan->experience_years ?? 0 }} yrs</small>
                            </td>
                            <td>{{ $warp->design->name ?? 'N/A' }}<br>
                                <small class="text-muted">{{ $warp->design->code ?? 'N/A' }} | {{ number_format($warp->design->meters_per_kg ?? 0, 2) }} m/kg</small>
                            </td>
                            <td>{{ number_format($warp->warp_weight, 2) }} kg<br>
                                <small class="text-muted">Beam: {{ number_format($warp->beam_paper_weight, 2) }} kg</small>
                            </td>
                            <td>{{ number_format($warp->total_meters, 2) }} m</td>
                            <td>{{ $warp->date }}<br>
                                <small class="text-muted">{{ $warp->time }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ number_format($totalWeftGiven, 2) }} kg</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span>{{ number_format($totalProduction, 2) }} m</span>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $completionPercent }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ number_format($completionPercent, 1) }}% complete</small>
                                </div>
                            </td>
                            <td>
                                @if($warp->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($warp->status == 'with_loom')
                                    <span class="badge bg-info">With Loom</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group-vertical btn-group-sm" role="group">
                                    <button type="button" class="btn btn-info btn-sm" onclick="viewWarp({{ $warp->id }})" title="View Details">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" onclick="addWeftEntry({{ $warp->id }})" title="Add Weft">
                                        <i class="fas fa-plus-circle"></i> Weft
                                    </button>
                                    @if($warp->status != 'completed')
                                        <button type="button" class="btn btn-warning btn-sm" onclick="editWarp({{ $warp->id }})" title="Edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm" onclick="completeWarp({{ $warp->id }})" title="Mark Complete">
                                            <i class="fas fa-check"></i> Complete
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteWarp({{ $warp->id }})" title="Delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-thread fa-3x text-muted mb-3 d-block"></i>
                                <p>No warp records found.</p>
                                <button type="button" class="btn btn-primary" onclick="openCreateModal()">Create Your First Warp</button>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $warps->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Create Warp Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i> Create New Warp
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createForm" action="{{ route('warps.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Instructions:</strong> Select warp man and design, then enter the weights. Warp weight and total meters will be calculated automatically.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Warp Man <span class="text-danger">*</span></label>
                            <select name="warp_man_id" id="warp_man_id" class="form-control" required>
                                <option value="">Select Warp Man</option>
                                @foreach($warpMen as $warpMan)
                                    <option value="{{ $warpMan->id }}">{{ $warpMan->name }} (Exp: {{ $warpMan->experience_years }} yrs)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Design <span class="text-danger">*</span></label>
                            <select name="design_id" id="design_id" class="form-control" required>
                                <option value="">Select Design</option>
                                @foreach($designs as $design)
                                    <option value="{{ $design->id }}" data-meters="{{ $design->meters_per_kg }}" data-code="{{ $design->code }}">
                                        {{ $design->name }} ({{ $design->code }}) - {{ $design->meters_per_kg }} m/kg
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Beam Paper Weight (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="beam_paper_weight" id="beam_paper_weight" class="form-control" value="0" required>
                            <small class="text-muted">Weight of empty beam</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Weight (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="total_weight" id="total_weight" class="form-control" required>
                            <small class="text-muted">Beam + Yarn weight</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label bg-light p-2 rounded">Warp Weight (kg) - Auto</label>
                            <input type="text" id="warp_weight" class="form-control bg-light" readonly>
                            <small class="text-muted">Total - Beam weight</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label bg-light p-2 rounded">Total Meters - Auto</label>
                            <input type="text" id="total_meters" class="form-control bg-light" readonly>
                            <small class="text-muted">Warp Weight × Meters per KG</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Time <span class="text-danger">*</span></label>
                            <input type="time" name="time" class="form-control" value="{{ date('H:i') }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Warp</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Warp Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i> Edit Warp
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Warp Man <span class="text-danger">*</span></label>
                            <select name="warp_man_id" id="edit_warp_man_id" class="form-control" required>
                                <option value="">Select Warp Man</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Design <span class="text-danger">*</span></label>
                            <select name="design_id" id="edit_design_id" class="form-control" required>
                                <option value="">Select Design</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Beam Paper Weight (kg)</label>
                            <input type="number" step="0.01" name="beam_paper_weight" id="edit_beam_paper_weight" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Weight (kg)</label>
                            <input type="number" step="0.01" name="total_weight" id="edit_total_weight" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Warp Weight (kg)</label>
                            <input type="text" id="edit_warp_weight" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Meters</label>
                            <input type="text" id="edit_total_meters" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" id="edit_date" class="form-control">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Time</label>
                            <input type="time" name="time" id="edit_time" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Warp</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Warp Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i> Warp Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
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

<!-- Add Weft Entry Modal -->
<div class="modal fade" id="weftModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i> Add Weft Entry
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="weftContent">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable
        if ($.fn.DataTable.isDataTable('#warpsTable')) {
            $('#warpsTable').DataTable().destroy();
        }
        
        $('#warpsTable').DataTable({
            responsive: true,
            pageLength: 10,
            destroy: true,
            order: [[0, 'desc']],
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
    
    // Auto-calculate functions
    function calculateWarp() {
        let beamWeight = parseFloat($('#beam_paper_weight').val()) || 0;
        let totalWeight = parseFloat($('#total_weight').val()) || 0;
        let warpWeight = totalWeight - beamWeight;
        
        $('#warp_weight').val(warpWeight.toFixed(2));
        
        let selectedDesign = $('#design_id option:selected');
        let metersPerKg = parseFloat(selectedDesign.data('meters')) || 0;
        let totalMeters = warpWeight * metersPerKg;
        
        $('#total_meters').val(totalMeters.toFixed(2));
    }
    
    function calculateEditWarp() {
        let beamWeight = parseFloat($('#edit_beam_paper_weight').val()) || 0;
        let totalWeight = parseFloat($('#edit_total_weight').val()) || 0;
        let warpWeight = totalWeight - beamWeight;
        
        $('#edit_warp_weight').val(warpWeight.toFixed(2));
        
        let selectedDesign = $('#edit_design_id option:selected');
        let metersPerKg = parseFloat(selectedDesign.data('meters')) || 0;
        let totalMeters = warpWeight * metersPerKg;
        
        $('#edit_total_meters').val(totalMeters.toFixed(2));
    }
    
    $('#beam_paper_weight, #total_weight').on('input', calculateWarp);
    $('#design_id').on('change', calculateWarp);
    $('#edit_beam_paper_weight, #edit_total_weight').on('input', calculateEditWarp);
    $('#edit_design_id').on('change', calculateEditWarp);
    
    // Open Create Modal
    function openCreateModal() {
        $('#createForm')[0].reset();
        $('#beam_paper_weight').val(0);
        $('#warp_weight').val('');
        $('#total_meters').val('');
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
    
    // Edit Warp
    function editWarp(id) {
        $('#loading').addClass('active');
        
        $.ajax({
            url: `/warps/${id}/edit-data`,
            method: 'GET',
            success: function(data) {
                if (data.success === false) {
                    Swal.fire('Error!', data.message, 'error');
                    $('#loading').removeClass('active');
                    return;
                }
                
                // Populate warp men dropdown
                let warpManOptions = '<option value="">Select Warp Man</option>';
                data.warpMen.forEach(wm => {
                    warpManOptions += `<option value="${wm.id}" ${wm.id == data.warp.warp_man_id ? 'selected' : ''}>${wm.name}</option>`;
                });
                $('#edit_warp_man_id').html(warpManOptions);
                
                // Populate designs dropdown
                let designOptions = '<option value="">Select Design</option>';
                data.designs.forEach(d => {
                    designOptions += `<option value="${d.id}" data-meters="${d.meters_per_kg}" ${d.id == data.warp.design_id ? 'selected' : ''}>${d.name} (${d.code}) - ${d.meters_per_kg} m/kg</option>`;
                });
                $('#edit_design_id').html(designOptions);
                
                $('#edit_beam_paper_weight').val(data.warp.beam_paper_weight);
                $('#edit_total_weight').val(data.warp.total_weight);
                $('#edit_date').val(data.warp.date);
                $('#edit_time').val(data.warp.time);
                
                calculateEditWarp();
                
                $('#editForm').attr('action', `/warps/${data.warp.id}`);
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
                Swal.fire('Error!', 'Something went wrong', 'error');
            }
        });
    });
    
    // View Warp
    function viewWarp(id) {
        $('#loading').addClass('active');
        
        $.ajax({
            url: `/warps/${id}/view`,
            method: 'GET',
            success: function(response) {
                $('#viewContent').html(response);
                $('#viewModal').modal('show');
                $('#loading').removeClass('active');
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                Swal.fire('Error!', 'Failed to load details', 'error');
            }
        });
    }
    
    // Add Weft Entry
    function addWeftEntry(id) {
        $('#loading').addClass('active');
        
        $.ajax({
            url: `/warps/${id}/weft-create`,
            method: 'GET',
            success: function(response) {
                $('#weftContent').html(response);
                $('#weftModal').modal('show');
                $('#loading').removeClass('active');
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                Swal.fire('Error!', 'Failed to load form', 'error');
            }
        });
    }
    
    // Complete Warp
    function completeWarp(id) {
        Swal.fire({
            title: 'Complete Warp?',
            text: "Are you sure you want to mark this warp as completed?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, complete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#loading').addClass('active');
                
                $.ajax({
                    url: `/warps/${id}/complete`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Completed!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                        $('#loading').removeClass('active');
                    },
                    error: function() {
                        $('#loading').removeClass('active');
                        Swal.fire('Error!', 'Failed to complete warp', 'error');
                    }
                });
            }
        });
    }
    
    // Delete Warp
    function deleteWarp(id) {
        Swal.fire({
            title: 'Delete Warp?',
            text: "This action cannot be undone!",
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
                    url: `/warps/${id}`,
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
                    error: function() {
                        $('#loading').removeClass('active');
                        Swal.fire('Error!', 'Failed to delete', 'error');
                    }
                });
            }
        });
    }
</script>
@endpush
@endsection