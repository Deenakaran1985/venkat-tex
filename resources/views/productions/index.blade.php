{{-- resources/views/productions/index.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Production Entries</h1>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" onclick="openQuickModal()">
                <i class="fas fa-plus-circle me-1"></i> Quick Entry
            </button>
            <a href="{{ route('productions.bulk-create') }}" class="btn btn-success">
                <i class="fas fa-layer-group me-1"></i> Bulk Entry
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3">
            <i class="fas fa-chart-line text-primary"></i>
            <span class="fw-semibold">Production List</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="productionsTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Warp</th>
                            <th>Design</th>
                            <th>Loom Person</th>
                            <th>Loom No</th>
                            <th>Pieces</th>
                            <th>Quantity (m)</th>
                            <th>Weight (kg)</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productions as $production)
                        @php $warpStatus = $production->warp->status ?? 'pending'; @endphp
                        <tr id="row-{{ $production->id }}">
                            <td class="text-muted small">#{{ $production->id }}</td>
                            <td>
                                <strong>{{ $production->warp->warp_no ?? 'N/A' }}</strong>
                                <div class="small text-muted">Beam: {{ $production->warp->beam_no ?? '—' }}</div>
                            </td>
                            <td>
                                {{ $production->warp->design->name ?? 'N/A' }}
                                <div class="small text-muted">{{ $production->warp->design->code ?? '—' }}</div>
                            </td>
                            <td>{{ $production->loomMan->name ?? 'N/A' }}</td>
                            <td><span class="badge bg-info text-white">{{ $production->loom_number }}</span></td>
                            <td class="fw-semibold">{{ $production->pieces ?? '—' }}</td>
                            <td>{{ number_format($production->quantity, 2) }} m</td>
                            <td>{{ number_format($production->weight, 3) }} kg</td>
                            <td>{{ $production->date }}</td>
                            <td class="small">{{ $production->time }}</td>
                            <td>
                                @if($warpStatus === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($warpStatus === 'with_loom')
                                    <span class="badge bg-info text-white">With Loom</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center flex-wrap">
                                    <button class="btn btn-warning btn-sm px-2" onclick="editProduction({{ $production->id }})" title="Edit Entry">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-info btn-sm px-2" onclick="viewProductionDetails({{ $production->id }})" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($warpStatus !== 'completed')
                                    <button class="btn btn-success btn-sm px-2" onclick="completeWarp({{ $production->warp_id }})" title="Complete Warp">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    @endif
                                    <button class="btn btn-danger btn-sm px-2" onclick="deleteProduction({{ $production->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-3 py-2">{{ $productions->links() }}</div>
        </div>
    </div>
</div>

{{-- ─── Quick Entry Modal ─────────────────────────────────────────────────── --}}
<div class="modal fade" id="quickModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Quick Production Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="quickModalContent" style="max-height:70vh;overflow-y:auto;">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                    <p class="mt-2">Loading…</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ─── View Details Modal ─────────────────────────────────────────────────── --}}
<div class="modal fade" id="viewModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i> Production Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewModalContent">
                <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- ─── Edit Production Modal ──────────────────────────────────────────────── --}}
<div class="modal fade" id="editModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-dark" style="background:#fef3c7;border-bottom:2px solid #f59e0b;">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit me-2 text-warning"></i> Edit Production Entry
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editId">

                {{-- Read-only context --}}
                <div class="row g-2 mb-4 p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                    <div class="col-4">
                        <div class="text-muted small mb-1">Warp</div>
                        <div class="fw-bold" id="editWarpNo">—</div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small mb-1">Design</div>
                        <div class="fw-bold" id="editDesignName">—</div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small mb-1">Loom Person</div>
                        <div class="fw-bold" id="editLoomManName">—</div>
                    </div>
                </div>

                {{-- Editable fields --}}
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">LOOM NO <span class="text-danger">*</span></label>
                        <input type="text" id="editLoomNo" class="form-control text-uppercase" placeholder="L-01"
                            style="text-transform:uppercase" oninput="this.value=this.value.toUpperCase()">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small text-primary">PIECES <span class="text-danger">*</span></label>
                        <input type="number" id="editPieces" class="form-control text-center fw-bold"
                            min="0" placeholder="0" oninput="onEditPiecesChange()">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small" style="color:#059669">METERS (m) <span class="text-danger">*</span></label>
                        <input type="number" id="editMeters" class="form-control text-center"
                            step="0.01" min="0" placeholder="0.00" oninput="editMetersManual=true">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small" style="color:#b45309">WEIGHT (kg) <span class="text-danger">*</span></label>
                        <input type="number" id="editWeight" class="form-control text-center"
                            step="0.001" min="0" placeholder="0.000" oninput="editWeightManual=true">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">DATE <span class="text-danger">*</span></label>
                        <input type="date" id="editDate" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">TIME <span class="text-danger">*</span></label>
                        <input type="time" id="editTime" class="form-control">
                    </div>
                </div>

                <div id="editRateHint" class="mt-3 small text-muted d-none">
                    <i class="fas fa-calculator me-1"></i>
                    Auto-calc rates: <strong id="editMpqLabel">—</strong> m/pc &nbsp;·&nbsp; <strong id="editWpqLabel">—</strong> kg/pc
                    <span class="ms-2 text-info">(pieces → meters/weight will recalculate when you change pieces)</span>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning px-5 fw-semibold" onclick="saveEditProduction()">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// ─── DataTable ───────────────────────────────────────────────────────────────
$(document).ready(function () {
    if ($.fn.DataTable.isDataTable('#productionsTable')) {
        $('#productionsTable').DataTable().destroy();
    }
    $('#productionsTable').DataTable({
        responsive: true,
        pageLength: 15,
        order: [[0, 'desc']],
        columnDefs: [{ orderable: false, targets: -1 }],
        language: {
            search: 'Search:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'No entries found',
            emptyTable: 'No production entries yet.',
            paginate: { previous: '‹', next: '›' }
        }
    });
});

// ─── Quick Entry ─────────────────────────────────────────────────────────────
function openQuickModal() {
    $('#quickModal').modal('show');
    $('#quickModalContent').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Loading…</p></div>');
    $.ajax({
        url: '{{ route("productions.quick-modal") }}',
        success(r) { $('#quickModalContent').html(r); },
        error()    { $('#quickModalContent').html('<div class="alert alert-danger m-3">Failed to load. Please refresh.</div>'); }
    });
}

// ─── View Details ─────────────────────────────────────────────────────────────
function viewProductionDetails(id) {
    $('#loading').addClass('active');
    $('#viewModal').modal('show');
    $('#viewModalContent').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>');
    $.ajax({
        url: `/productions/${id}/details`,
        success(r) { $('#loading').removeClass('active'); $('#viewModalContent').html(r); },
        error(xhr) {
            $('#loading').removeClass('active');
            $('#viewModalContent').html('<div class="alert alert-danger m-3">Failed to load details.</div>');
        }
    });
}

// ─── Edit Production ──────────────────────────────────────────────────────────
let editMpq = 0, editWpq = 0, editMetersManual = false, editWeightManual = false;

function editProduction(id) {
    $('#loading').addClass('active');
    // Reset state
    editMpq = 0; editWpq = 0; editMetersManual = false; editWeightManual = false;
    $('#editWarpNo, #editDesignName, #editLoomManName').text('Loading…');
    $('#editLoomNo, #editPieces, #editMeters, #editWeight, #editDate, #editTime').val('');
    $('#editRateHint').addClass('d-none');
    $('#editModal').modal('show');

    $.ajax({
        url: `/productions/${id}/edit-data`,
        success(p) {
            $('#loading').removeClass('active');
            $('#editId').val(p.id);
            $('#editWarpNo').text(p.warp.warp_no + (p.warp.beam_no ? ' · Beam ' + p.warp.beam_no : ''));
            $('#editDesignName').text(p.warp.design.name + ' (' + p.warp.design.code + ')');
            $('#editLoomManName').text(p.loom_man.name);
            $('#editLoomNo').val(p.loom_number || '');
            $('#editPieces').val(p.pieces || '');
            $('#editMeters').val(p.quantity || '');
            $('#editWeight').val(p.weight || '');
            $('#editDate').val(p.date || '');
            $('#editTime').val(p.time || '');
            editMpq = parseFloat(p.warp.design.meter_per_qty) || 0;
            editWpq = parseFloat(p.warp.design.weight_per_qty) || 0;
            if (editMpq || editWpq) {
                $('#editMpqLabel').text(editMpq);
                $('#editWpqLabel').text(editWpq);
                $('#editRateHint').removeClass('d-none');
            }
        },
        error() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load production data.', 'error');
            $('#editModal').modal('hide');
        }
    });
}

function onEditPiecesChange() {
    const pieces = parseInt($('#editPieces').val()) || 0;
    // Changing pieces always recalculates — user can then edit meters/weight manually after
    editMetersManual = false;
    editWeightManual = false;
    if (editMpq > 0) $('#editMeters').val((pieces * editMpq).toFixed(2));
    if (editWpq > 0) $('#editWeight').val((pieces * editWpq).toFixed(3));
}

function saveEditProduction() {
    const id      = $('#editId').val();
    const pieces  = parseInt($('#editPieces').val()) || 0;
    const meters  = parseFloat($('#editMeters').val()) || 0;
    const weight  = parseFloat($('#editWeight').val()) || 0;
    const loomNo  = $('#editLoomNo').val().trim().toUpperCase();
    const date    = $('#editDate').val();
    const time    = $('#editTime').val();

    if (!loomNo || !pieces || !meters || !weight || !date || !time) {
        Swal.fire('Required Fields', 'Please fill in all fields before saving.', 'warning');
        return;
    }

    $('#loading').addClass('active');
    $.ajax({
        url: `/productions/${id}`,
        method: 'PUT',
        data: { _token: '{{ csrf_token() }}', pieces, quantity: meters, weight, loom_number: loomNo, date, time },
        success(res) {
            $('#loading').removeClass('active');
            if (res.success) {
                $('#editModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'Updated!', text: res.message, timer: 1800, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error(xhr) {
            $('#loading').removeClass('active');
            Swal.fire('Error!', xhr.responseJSON?.message || 'Update failed.', 'error');
        }
    });
}

// ─── Delete ───────────────────────────────────────────────────────────────────
function deleteProduction(id) {
    Swal.fire({
        title: 'Delete Production Entry?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then(r => {
        if (!r.isConfirmed) return;
        $('#loading').addClass('active');
        $.ajax({
            url: `/productions/${id}`,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success(res) {
                $('#loading').removeClass('active');
                if (res.success) {
                    Swal.fire('Deleted!', res.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }
            },
            error() { $('#loading').removeClass('active'); Swal.fire('Error!', 'Delete failed.', 'error'); }
        });
    });
}

// ─── Complete Warp ────────────────────────────────────────────────────────────
function completeWarp(warpId) {
    Swal.fire({
        title: 'Mark Warp as Completed?',
        text: 'This will close the warp from further production entries.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        confirmButtonText: 'Yes, complete it!'
    }).then(r => {
        if (!r.isConfirmed) return;
        $('#loading').addClass('active');
        $.ajax({
            url: `/warps/${warpId}/complete`,
            method: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success(res) {
                $('#loading').removeClass('active');
                if (res.success) {
                    Swal.fire('Completed!', res.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }
            },
            error() { $('#loading').removeClass('active'); Swal.fire('Error!', 'Failed to complete warp.', 'error'); }
        });
    });
}
</script>
@endpush
@endsection
