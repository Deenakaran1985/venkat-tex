@extends('layouts.app-test')
@section('page-title', 'Design Master')

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Design Master</h4>
        <p class="text-muted mb-0" style="font-size:.82rem;">Manage fabric designs with production rate terms</p>
    </div>
    <button class="btn btn-primary rounded-3 px-3" onclick="openCreateModal()">
        <i class="fas fa-plus me-1"></i> Add Design
    </button>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle" id="designsTable">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="ps-4" style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;">Code</th>
                        <th style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;">Design Name</th>
                        <th style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;">Meter / Qty</th>
                        <th style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;">Weight / Qty</th>
                        <th style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;">Warps</th>
                        <th style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($designs as $design)
                    <tr>
                        <td class="ps-4">
                            <span class="badge rounded-pill" style="background:#ede9fe;color:#7c3aed;font-size:.78rem;font-weight:700;padding:5px 12px;">
                                {{ $design->code }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.875rem;">{{ $design->name }}</div>
                            @if($design->description)
                                <div class="text-muted" style="font-size:.75rem;">{{ Str::limit($design->description, 50) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold text-primary">{{ number_format($design->meter_per_qty, 4) }}</span>
                            <span class="text-muted ms-1" style="font-size:.75rem;">m/pc</span>
                        </td>
                        <td>
                            <span class="fw-bold text-success">{{ number_format($design->weight_per_qty, 4) }}</span>
                            <span class="text-muted ms-1" style="font-size:.75rem;">kg/pc</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $design->warps_count ?? $design->warps()->count() }}</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1" title="Edit"
                                onclick="openEditModal({{ $design->id }})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" title="Delete"
                                onclick="deleteDesign({{ $design->id }}, '{{ addslashes($design->name) }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($designs->hasPages())
    <div class="card-footer d-flex justify-content-end">
        {{ $designs->links() }}
    </div>
    @endif
</div>

{{-- ══ Create / Edit Modal ══ --}}
<div class="modal fade" id="designModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold" id="designModalTitle">Add Design</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pb-2">

                <div class="alert alert-info py-2 small mb-3 rounded-3 border-0" style="background:#eff6ff;color:#1e40af;">
                    <i class="fas fa-info-circle me-1"></i>
                    <strong>Meter per Qty</strong> = how many metres one piece produces.
                    <strong>Weight per Qty</strong> = how many kg one piece weighs.
                    These are used to auto-calculate in Production Entry.
                </div>

                <form id="designForm">
                    @csrf
                    <input type="hidden" id="design_id">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Design Name <span class="text-danger">*</span></label>
                            <input type="text" id="d_name" class="form-control rounded-3" placeholder="e.g. Plain Dhoti 9 Yard" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
                            <input type="text" id="d_code" class="form-control rounded-3 text-uppercase" placeholder="e.g. P50" required>
                        </div>

                        {{-- Production terms (primary) --}}
                        <div class="col-12">
                            <div class="p-3 rounded-3 border" style="background:#f8fafc;">
                                <div class="fw-semibold mb-2" style="font-size:.85rem;color:#6366f1;">
                                    <i class="fas fa-ruler-combined me-1"></i> Production Rate Terms
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Meter per Quantity <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" step="0.0001" min="0.0001" id="d_meter_per_qty"
                                                class="form-control rounded-start-3" placeholder="e.g. 9.1440" required>
                                            <span class="input-group-text rounded-end-3">m/pc</span>
                                        </div>
                                        <div class="form-text">Metres produced per 1 piece</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Weight per Quantity <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" step="0.0001" min="0.0001" id="d_weight_per_qty"
                                                class="form-control rounded-start-3" placeholder="e.g. 0.3200" required>
                                            <span class="input-group-text rounded-end-3">kg/pc</span>
                                        </div>
                                        <div class="form-text">Weight of 1 piece in kg</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Warp calculation terms (secondary) --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Meters per KG <span class="text-muted fw-normal">(warp calc)</span></label>
                            <div class="input-group">
                                <input type="number" step="0.0001" min="0" id="d_meters_per_kg"
                                    class="form-control rounded-start-3" placeholder="0.0000">
                                <span class="input-group-text rounded-end-3">m/kg</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Weight per Meter <span class="text-muted fw-normal">(warp calc)</span></label>
                            <div class="input-group">
                                <input type="number" step="0.0001" min="0" id="d_weight_per_meter"
                                    class="form-control rounded-start-3" placeholder="0.0000">
                                <span class="input-group-text rounded-end-3">kg/m</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea id="d_description" class="form-control rounded-3" rows="2" placeholder="Optional notes…"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 px-4 pt-0 pb-4">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-3 px-4" id="saveDesignBtn" onclick="saveDesign()">
                    <i class="fas fa-save me-1"></i> Save Design
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openCreateModal() {
    $('#design_id').val('');
    $('#designModalTitle').text('Add Design');
    $('#designForm')[0].reset();
    $('#designModal').modal('show');
}

function openEditModal(id) {
    $.get(`/designs/${id}/edit-data`, function(d) {
        $('#design_id').val(d.id);
        $('#designModalTitle').text('Edit Design');
        $('#d_name').val(d.name);
        $('#d_code').val(d.code);
        $('#d_meter_per_qty').val(d.meter_per_qty);
        $('#d_weight_per_qty').val(d.weight_per_qty);
        $('#d_meters_per_kg').val(d.meters_per_kg);
        $('#d_weight_per_meter').val(d.weight_per_meter);
        $('#d_description').val(d.description);
        $('#designModal').modal('show');
    });
}

function saveDesign() {
    const id   = $('#design_id').val();
    const url  = id ? `/designs/${id}` : '/designs';
    const data = {
        _token:           '{{ csrf_token() }}',
        name:             $('#d_name').val().trim(),
        code:             $('#d_code').val().trim().toUpperCase(),
        meter_per_qty:    $('#d_meter_per_qty').val(),
        weight_per_qty:   $('#d_weight_per_qty').val(),
        meters_per_kg:    $('#d_meters_per_kg').val() || 0,
        weight_per_meter: $('#d_weight_per_meter').val() || 0,
        description:      $('#d_description').val(),
    };
    if (id) data._method = 'PUT';

    if (!data.name || !data.code || !data.meter_per_qty || !data.weight_per_qty) {
        Swal.fire('Missing Fields', 'Name, Code, Meter/Qty and Weight/Qty are required.', 'warning');
        return;
    }

    $('#saveDesignBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving…');

    $.ajax({
        url, method: 'POST', data,
        success(res) {
            $('#saveDesignBtn').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Design');
            if (res.success) {
                $('#designModal').modal('hide');
                Swal.fire({ icon: 'success', title: res.message, timer: 1500, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        },
        error(xhr) {
            $('#saveDesignBtn').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Design');
            const errs = xhr.responseJSON?.errors;
            const msg  = errs ? Object.values(errs).map(e => e[0]).join('\n') : (xhr.responseJSON?.message || 'Something went wrong');
            Swal.fire('Error', msg, 'error');
        }
    });
}

function deleteDesign(id, name) {
    Swal.fire({
        title: `Delete "${name}"?`,
        text: 'Cannot be undone if no warps are linked.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6366f1',
        confirmButtonText: 'Yes, delete',
    }).then(r => {
        if (!r.isConfirmed) return;
        $.ajax({
            url: `/designs/${id}`, method: 'POST',
            data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
            success(res) {
                if (res.success) {
                    Swal.fire({ icon: 'success', title: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    Swal.fire('Cannot Delete', res.message, 'warning');
                }
            },
            error(xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
            }
        });
    });
}

// Auto-uppercase code
$('#d_code').on('input', function() { this.value = this.value.toUpperCase(); });
</script>
@endpush
