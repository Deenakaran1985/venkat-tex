{{-- resources/views/warp-entry/index.blade.php --}}
@extends('layouts.app-test')

@push('styles')
<style>
@media print {
    /* hide everything except the report table */
    nav, .sidebar, header, footer,
    .btn, .btn-group, .btn-group-vertical,
    .modal, #loading,
    .d-flex.justify-content-between .d-flex,   /* top-right buttons */
    .dataTables_filter, .dataTables_length,
    .dataTables_info, .dataTables_paginate,
    .mt-3 a, /* pagination links */
    .alert-dismissible .btn-close { display: none !important; }

    body, .container-fluid { margin: 0; padding: 0; }
    .card { border: none !important; box-shadow: none !important; }
    .card-header { background: none !important; color: #000 !important; font-size: 1rem; font-weight: bold; }
    table { font-size: 0.78rem; }
    thead { background: #f0f0f0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .badge { border: 1px solid #999; color: #000 !important; background: none !important; }

    /* print header */
    .print-header { display: block !important; }
}
.print-header { display: none; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    {{-- Print-only header --}}
    <div class="print-header text-center mb-3">
        <h4 class="mb-0">Warp Entry Report</h4>
        <small>Printed: {{ now()->format('d M Y, h:i A') }}</small>
        <hr>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Warp Entry Management</h1>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Print Report
            </button>
            <button type="button" class="btn btn-outline-success" onclick="openWarpOcrModal()">
                <i class="fas fa-camera me-1"></i> Scan Warp Slip
            </button>
            <button type="button" class="btn btn-primary" onclick="openCreateModal()">
                <i class="fas fa-plus"></i> Create New Warp Entry
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <i class="fas fa-thread me-2"></i> Warp Entries List
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="warpsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Warp No</th>
                            <th>Beam No</th>
                            <th>Warp Man</th>
                            <th>Loom Man</th>
                            <th>Design</th>
                            <th>Total Weight (kg)</th>
                            <th>Total Meters (m)</th>
                            <th>Weft Balance (kg)</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warps as $warp)
                        <tr id="row-{{ $warp->id }}">
                            <td>{{ $warp->id }}</td>
                            <td><strong>{{ $warp->warp_no }}</strong></td>
                            <td>{{ $warp->beam_no ?? 'N/A' }}</td>
                            <td>{{ $warp->warpMan->name ?? 'N/A' }}</td>
                            <td>
                                @if($warp->assignedLoomMan)
                                    <span class="badge bg-info text-dark">{{ $warp->assignedLoomMan->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                {{ $warp->design->name ?? 'N/A' }}
                                @if($warp->design)
                                    <br><small class="text-muted">{{ $warp->design->code ?? '' }}</small>
                                @endif
                            </td>
                            <td>{{ number_format($warp->total_weight ?? 0, 2) }}</td>
                            <td>{{ number_format($warp->total_meters ?? 0, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ ($warp->weft_balance ?? 0) > 0 ? 'success' : 'secondary' }}">
                                    {{ number_format($warp->weft_balance ?? 0, 2) }} kg
                                </span>
                            </td>
                            <td>{{ $warp->date ?? 'N/A' }}</td>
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
                                <div class="btn-group-vertical btn-group-sm">
                                    <button class="btn btn-info btn-sm" onclick="viewWarp({{ $warp->id }})" title="View">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn btn-primary btn-sm" onclick="addWeftEntry({{ $warp->id }})" title="Add Weft">
                                        <i class="fas fa-plus-circle"></i> Weft
                                    </button>
                                    <button class="btn btn-warning btn-sm" onclick="adjustWeft({{ $warp->id }})" title="Adjust Weft">
                                        <i class="fas fa-exchange-alt"></i> Adjust
                                    </button>
                                    @if($warp->status != 'completed')
                                        <button class="btn btn-secondary btn-sm" onclick="openAssignLoomModal({{ $warp->id }})" title="Assign Loom Person">
                                            <i class="fas fa-link"></i>
                                            {{ $warp->assignedLoomMan ? 'Reassign Loom' : 'Assign Loom' }}
                                        </button>
                                        <button class="btn btn-warning btn-sm" onclick="editWarp({{ $warp->id }})" title="Edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-success btn-sm" onclick="openCloseModal({{ $warp->id }})" title="Close Warp">
                                            <i class="fas fa-check-circle"></i> Close
                                        </button>
                                    @endif
                                    <button class="btn btn-danger btn-sm" onclick="deleteWarp({{ $warp->id }})" title="Delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $warps->links() }}</div>
        </div>
    </div>
</div>

{{-- ===================== CREATE MODAL ===================== --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Create New Warp Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createForm" action="{{ route('warps.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Formula:</strong> Total Weight = Beam Weight + Paper Weight + Warp Weight (Auto-calculated)
                    </div>

                    <div class="row">
                        {{-- Warp No --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warp Number <span class="text-danger">*</span></label>
                            <input type="text" name="warp_no" id="warp_no" class="form-control" placeholder="WARP-001" required>
                        </div>
                        {{-- Beam No --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Beam Number <span class="text-danger">*</span></label>
                            <input type="text" name="beam_no" id="beam_no" class="form-control" placeholder="BEAM-001" required>
                        </div>

                        {{-- Warp Man --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warp Person <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select name="warp_man_id" id="warp_man_id" class="form-control" required>
                                    <option value="">Select Warp Person</option>
                                    @foreach($warpMen as $wm)
                                        <option value="{{ $wm->id }}">{{ $wm->name }} ({{ $wm->experience_years }} yrs)</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleQuickAdd('warpman')" title="Add New Warp Person">
                                    <i class="fas fa-user-plus"></i>
                                </button>
                            </div>
                            {{-- Inline quick-add panel --}}
                            <div id="quickAddWarpman" class="border rounded p-3 mt-2 bg-light d-none">
                                <p class="mb-2 fw-semibold text-primary"><i class="fas fa-user-plus me-1"></i> Add New Warp Person</p>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="text" id="qa_warp_name" class="form-control form-control-sm" placeholder="Full Name *">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" id="qa_warp_phone" class="form-control form-control-sm" placeholder="Phone *">
                                    </div>
                                    <div class="col-6">
                                        <input type="email" id="qa_warp_email" class="form-control form-control-sm" placeholder="Email (optional)">
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group input-group-sm">
                                            <input type="number" id="qa_warp_experience" class="form-control form-control-sm"
                                                   placeholder="Experience" min="0" max="60" step="1" value="0">
                                            <span class="input-group-text">yrs</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2 d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-primary" onclick="quickAddPerson('warpman')">
                                        <i class="fas fa-save"></i> Save
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="toggleQuickAdd('warpman')">Cancel</button>
                                </div>
                            </div>
                        </div>

                        {{-- Design --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Design <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select name="design_id" id="design_id" class="form-control" required>
                                    <option value="">Select Design</option>
                                    @foreach($designs as $design)
                                        <option value="{{ $design->id }}"
                                            data-meter-per-qty="{{ $design->meter_per_qty }}"
                                            data-weight-per-qty="{{ $design->weight_per_qty }}">
                                            {{ $design->name }} ({{ $design->code }})
                                            @if($design->meter_per_qty > 0)
                                                — {{ number_format($design->meter_per_qty, 4) }} m/pc
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleQuickAdd('design')" title="Add New Design">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            {{-- Inline quick-add for design --}}
                            <div id="quickAddDesign" class="border rounded-3 p-3 mt-2 d-none" style="background:#f8fafc;">
                                <p class="mb-2 fw-semibold text-primary small"><i class="fas fa-plus me-1"></i> Add New Design</p>

                                <div class="row g-2">
                                    {{-- Name & Code --}}
                                    <div class="col-7">
                                        <input type="text" id="qa_design_name" class="form-control form-control-sm" placeholder="Design Name *">
                                    </div>
                                    <div class="col-5">
                                        <input type="text" id="qa_design_code" class="form-control form-control-sm text-uppercase" placeholder="Code * e.g. P50" oninput="this.value=this.value.toUpperCase()">
                                    </div>

                                    {{-- Production rate terms (PRIMARY - highlighted) --}}
                                    <div class="col-12">
                                        <div class="rounded-2 p-2 mt-1" style="background:#eff6ff;border:1px solid #bfdbfe;">
                                            <div class="small fw-semibold mb-1" style="color:#1e40af;">
                                                <i class="fas fa-ruler-combined me-1"></i> Production Rate Terms
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label form-label-sm mb-1 small text-muted">Meter per Qty <span class="text-danger">*</span></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" id="qa_design_mpq" class="form-control"
                                                               placeholder="e.g. 9.1440" min="0.0001" step="0.0001" required>
                                                        <span class="input-group-text">m/pc</span>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label form-label-sm mb-1 small text-muted">Weight per Qty <span class="text-danger">*</span></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" id="qa_design_wpq" class="form-control"
                                                               placeholder="e.g. 0.3200" min="0.0001" step="0.0001" required>
                                                        <span class="input-group-text">kg/pc</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Warp calc terms (secondary / optional) --}}
                                    <div class="col-6">
                                        <label class="form-label form-label-sm mb-1 small text-muted">Meters / kg <span class="text-muted">(warp calc)</span></label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" id="qa_design_mpk" class="form-control"
                                                   placeholder="0.00" min="0" step="0.01">
                                            <span class="input-group-text">m/kg</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label form-label-sm mb-1 small text-muted">Weight / meter <span class="text-muted">(warp calc)</span></label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" id="qa_design_wpm" class="form-control"
                                                   placeholder="0.000" min="0" step="0.001">
                                            <span class="input-group-text">kg/m</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-primary rounded-2" onclick="quickAddDesign()">
                                        <i class="fas fa-save me-1"></i> Save Design
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary rounded-2" onclick="toggleQuickAdd('design')">Cancel</button>
                                </div>
                            </div>
                        </div>

                        {{-- Weights --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Beam Weight (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="beam_weight" id="beam_weight" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Paper Weight (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="paper_weight" id="paper_weight" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Warp Weight (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="warp_weight" id="warp_weight_input" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label bg-light p-2 rounded">Total Weight (kg) — Auto</label>
                            <input type="text" id="total_weight" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Meters (m) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="total_meters" id="total_meters_input" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Surrender Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Surrender Time <span class="text-danger">*</span></label>
                            <input type="time" name="time" class="form-control" value="{{ date('H:i') }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Warp Entry</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== EDIT MODAL ===================== --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Warp Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warp Number</label>
                            <input type="text" name="warp_no" id="edit_warp_no" class="form-control" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Beam Number</label>
                            <input type="text" name="beam_no" id="edit_beam_no" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warp Person</label>
                            <select name="warp_man_id" id="edit_warp_man_id" class="form-control" required></select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Design</label>
                            <select name="design_id" id="edit_design_id" class="form-control" required></select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Beam Weight (kg)</label>
                            <input type="number" step="0.01" name="beam_weight" id="edit_beam_weight" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Paper Weight (kg)</label>
                            <input type="number" step="0.01" name="paper_weight" id="edit_paper_weight" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Warp Weight (kg)</label>
                            <input type="number" step="0.01" name="warp_weight" id="edit_warp_weight_input" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label bg-light p-2 rounded">Total Weight (kg) — Auto</label>
                            <input type="text" id="edit_total_weight" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Meters (m)</label>
                            <input type="number" step="0.01" name="total_meters" id="edit_total_meters_input" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Surrender Date</label>
                            <input type="date" name="date" id="edit_date" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Surrender Time</label>
                            <input type="time" name="time" id="edit_time" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Warp Entry</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== VIEW MODAL ===================== --}}
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i> Warp Entry Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" id="printWarpBtn" onclick="printCurrentWarpDetail()">
                    <i class="fas fa-print me-1"></i> Print
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- ===================== WEFT MODAL ===================== --}}
<div class="modal fade" id="weftModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Add Weft Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="weftContent"></div>
        </div>
    </div>
</div>

{{-- ===================== CLOSE WARP MODAL ===================== --}}
<div class="modal fade" id="closeWarpModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i> Close Warp</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="closeWarpContent"></div>
        </div>
    </div>
</div>

{{-- ===================== ASSIGN LOOM MODAL ===================== --}}
<div class="modal fade" id="assignLoomModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title"><i class="fas fa-link me-2"></i> Assign Loom Person</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="assignLoomContent"></div>
        </div>
    </div>
</div>

{{-- ===================== OCR SCAN MODAL (Yellow Warp Slip) ===================== --}}
<div class="modal fade" id="warpOcrModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-camera me-2"></i> Scan Warp Slip (Yellow Sheet)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    {{-- Left: image upload + preview --}}
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Upload or Capture Slip Image</label>
                        <input type="file" id="warpSlipFile" accept="image/*" capture="environment" class="form-control mb-2">
                        <small class="text-muted d-block mb-3">Take a photo with your camera or upload from gallery. Use a bright, clear shot with minimal shadow.</small>
                        <div id="warpSlipPreviewWrap" style="display:none">
                            <img id="warpSlipPreview" class="img-fluid rounded border mb-2" style="max-height:360px;width:100%;object-fit:contain;background:#f8f9fa">
                            <button id="processWarpOcrBtn" class="btn btn-success w-100">
                                <i class="fas fa-magic me-1"></i> Extract Data with OCR
                            </button>
                        </div>
                        <div id="warpOcrProgressWrap" class="mt-2" style="display:none">
                            <div class="progress" style="height:8px">
                                <div id="warpOcrBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width:0%"></div>
                            </div>
                            <small class="text-muted d-block mt-1" id="warpOcrStatus">Starting…</small>
                        </div>
                    </div>

                    {{-- Right: extracted fields --}}
                    <div class="col-md-7">
                        <div class="alert alert-info py-2 small mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            After OCR finishes, review the extracted values (correct if needed), then click
                            <strong>Apply to Create Form</strong>.
                        </div>

                        <label class="form-label small text-muted fw-semibold">Raw OCR Output</label>
                        <textarea id="warpOcrRaw" class="form-control form-control-sm font-monospace mb-3" rows="4"
                            placeholder="(extracted text appears here after processing)" readonly></textarea>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Warp Number (பாவு எண்)</label>
                                <input type="text" id="ocr_warp_no" class="form-control form-control-sm" placeholder="e.g. V.493">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Beam Number (பீம் எண்)</label>
                                <input type="text" id="ocr_beam_no" class="form-control form-control-sm" placeholder="e.g. PV-27">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Beam Weight (kg)</label>
                                <input type="number" step="0.001" id="ocr_beam_weight" class="form-control form-control-sm"
                                    placeholder="11.800" oninput="calcOcrWarpTotal()">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Paper Weight (kg)</label>
                                <input type="number" step="0.001" id="ocr_paper_weight" class="form-control form-control-sm"
                                    placeholder="2.700" oninput="calcOcrWarpTotal()">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Warp Weight (kg)</label>
                                <input type="number" step="0.001" id="ocr_warp_weight_val" class="form-control form-control-sm"
                                    placeholder="54.200" oninput="calcOcrWarpTotal()">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Total Weight (auto)</label>
                                <input type="text" id="ocr_total_wt_disp" class="form-control form-control-sm bg-light" readonly>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Time (நேரம்)</label>
                                <input type="time" id="ocr_time_val" class="form-control form-control-sm" value="{{ date('H:i') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="applyWarpOcrToForm()">
                    <i class="fas fa-check me-1"></i> Apply to Create Form
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5.1.1/dist/tesseract.min.js"></script>
<script>
// DataTable for #warpsTable is initialised by the shared layout (initializeWarpsDataTable).

// ---- Weight calculation ----
function calculateTotals() {
    let total = (parseFloat($('#beam_weight').val()) || 0)
              + (parseFloat($('#paper_weight').val()) || 0)
              + (parseFloat($('#warp_weight_input').val()) || 0);
    $('#total_weight').val(total.toFixed(2));
}
function calculateEditTotals() {
    let total = (parseFloat($('#edit_beam_weight').val()) || 0)
              + (parseFloat($('#edit_paper_weight').val()) || 0)
              + (parseFloat($('#edit_warp_weight_input').val()) || 0);
    $('#edit_total_weight').val(total.toFixed(2));
}
$('#beam_weight, #paper_weight, #warp_weight_input').on('input', calculateTotals);
$(document).on('input', '#edit_beam_weight, #edit_paper_weight, #edit_warp_weight_input', calculateEditTotals);

// ---- Quick-add toggle ----
function toggleQuickAdd(type) {
    const map = { warpman: '#quickAddWarpman', design: '#quickAddDesign' };
    $(map[type]).toggleClass('d-none');
}

// ---- Quick-add save ----
// Quick-add warp person from the create form
function quickAddPerson(type) {
    const name       = $('#qa_warp_name').val().trim();
    const phone      = $('#qa_warp_phone').val().trim();
    const email      = $('#qa_warp_email').val().trim();
    const experience = $('#qa_warp_experience').val() || 0;

    if (!name || !phone) {
        Swal.fire('Missing Fields', 'Name and Phone are required.', 'warning');
        return;
    }

    $.ajax({
        url: '{{ route("warp-men.quick-store") }}',
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', name, phone, email, experience_years: experience },
        success: function(res) {
            if (res.success) {
                const label = experience > 0
                    ? `${res.name} (${experience} yrs)`
                    : res.name;
                $('#warp_man_id').append(`<option value="${res.id}" selected>${label}</option>`);
                toggleQuickAdd('warpman');
                $('#qa_warp_name, #qa_warp_phone, #qa_warp_email').val('');
                $('#qa_warp_experience').val(0);
                Swal.fire({ icon: 'success', title: res.message, timer: 1500, showConfirmButton: false });
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error: function(xhr) {
            let msg = xhr.responseJSON?.message || 'Something went wrong';
            let errs = xhr.responseJSON?.errors;
            if (errs) msg = Object.values(errs).map(e => e[0]).join('\n');
            Swal.fire('Error!', msg, 'error');
        }
    });
}

// Quick-add design from the create form
function quickAddDesign() {
    const name = $('#qa_design_name').val().trim();
    const code = $('#qa_design_code').val().trim().toUpperCase();
    const mpq  = $('#qa_design_mpq').val();   // meter per qty  (PRIMARY)
    const wpq  = $('#qa_design_wpq').val();   // weight per qty (PRIMARY)
    const mpk  = $('#qa_design_mpk').val() || 0;
    const wpm  = $('#qa_design_wpm').val() || 0;

    if (!name || !code || !mpq || !wpq) {
        Swal.fire('Missing Fields', 'Name, Code, Meter per Qty and Weight per Qty are required.', 'warning');
        return;
    }

    $.ajax({
        url: '{{ route("designs.quick-store") }}',
        method: 'POST',
        data: {
            _token:           '{{ csrf_token() }}',
            name, code,
            meter_per_qty:    mpq,
            weight_per_qty:   wpq,
            meters_per_kg:    mpk,
            weight_per_meter: wpm,
        },
        success: function(res) {
            if (res.success) {
                // Label shows the production rate term now
                const label = `${res.name} (${res.code}) — ${res.meter_per_qty} m/pc`;
                $('#design_id').append(`<option value="${res.id}" selected>${label}</option>`);
                toggleQuickAdd('design');
                $('#qa_design_name, #qa_design_code, #qa_design_mpq, #qa_design_wpq, #qa_design_mpk, #qa_design_wpm').val('');
                Swal.fire({ icon: 'success', title: res.message, timer: 1500, showConfirmButton: false });
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error: function(xhr) {
            let msg = xhr.responseJSON?.message || 'Something went wrong';
            let errs = xhr.responseJSON?.errors;
            if (errs) msg = Object.values(errs).map(e => e[0]).join('\n');
            Swal.fire('Error!', msg, 'error');
        }
    });
}

// ---- Open Create Modal ----
function openCreateModal() {
    $('#createForm')[0].reset();
    $('#beam_weight').val(0);
    $('#paper_weight').val(0);
    $('#total_weight').val('');
    $('#quickAddWarpman, #quickAddDesign').addClass('d-none');
    $('#createModal').modal('show');
}

// ---- Create Form Submit ----
$('#createForm').on('submit', function(e) {
    e.preventDefault();
    $('#loading').addClass('active');
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function(res) {
            $('#loading').removeClass('active');
            if (res.success) {
                $('#createModal').modal('hide');
                Swal.fire('Success!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error: function(xhr) {
            $('#loading').removeClass('active');
            let errs = xhr.responseJSON?.errors;
            let msg  = errs ? Object.values(errs).map(e => e[0]).join('\n') : (xhr.responseJSON?.message || 'Something went wrong');
            Swal.fire('Error!', msg, 'error');
        }
    });
});

// ---- Edit Warp ----
function editWarp(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/warps/${id}/edit-data`,
        method: 'GET',
        success: function(data) {
            $('#loading').removeClass('active');
            if (data.success === false) { Swal.fire('Error!', data.message, 'error'); return; }

            $('#edit_warp_no').val(data.warp.warp_no);
            $('#edit_beam_no').val(data.warp.beam_no);
            $('#edit_beam_weight').val(data.warp.beam_weight || 0);
            $('#edit_paper_weight').val(data.warp.paper_weight || 0);
            $('#edit_warp_weight_input').val(data.warp.warp_weight || 0);
            $('#edit_total_meters_input').val(data.warp.total_meters || 0);
            $('#edit_date').val(data.warp.date);
            $('#edit_time').val(data.warp.time);

            let wmOpts = '<option value="">Select Warp Person</option>';
            data.warpMen.forEach(wm => {
                wmOpts += `<option value="${wm.id}" ${wm.id == data.warp.warp_man_id ? 'selected' : ''}>${wm.name}</option>`;
            });
            $('#edit_warp_man_id').html(wmOpts);

            let dOpts = '<option value="">Select Design</option>';
            data.designs.forEach(d => {
                dOpts += `<option value="${d.id}" ${d.id == data.warp.design_id ? 'selected' : ''}>${d.name} (${d.code})</option>`;
            });
            $('#edit_design_id').html(dOpts);

            calculateEditTotals();
            $('#editForm').attr('action', `/warps/${data.warp.id}`);
            $('#editModal').modal('show');
        },
        error: function() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load edit data', 'error');
        }
    });
}

$('#editForm').on('submit', function(e) {
    e.preventDefault();
    $('#loading').addClass('active');
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function(res) {
            $('#loading').removeClass('active');
            if (res.success) {
                $('#editModal').modal('hide');
                Swal.fire('Success!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error: function() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Something went wrong', 'error');
        }
    });
});

// ---- View Warp ----
function viewWarp(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/warps/${id}/view`,
        success: function(html) {
            $('#viewContent').html(html);
            $('#viewModal').modal('show');
            $('#loading').removeClass('active');
        },
        error: function() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load details', 'error');
        }
    });
}

// ---- Add Weft Entry ----
function addWeftEntry(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/warps/${id}/weft-create`,
        success: function(html) {
            $('#weftContent').html(html);
            $('#weftModal').modal('show');
            $('#loading').removeClass('active');
        },
        error: function() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load weft form', 'error');
        }
    });
}

// ---- Assign Loom Person ----
function openAssignLoomModal(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/warps/${id}/assign-loom-modal`,
        success: function(html) {
            $('#assignLoomContent').html(html);
            $('#assignLoomModal').modal('show');
            $('#loading').removeClass('active');
        },
        error: function() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load assign form', 'error');
        }
    });
}

// ---- Close / Complete Warp ----
function openCloseModal(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/warps/${id}/close-modal`,
        success: function(html) {
            $('#closeWarpContent').html(html);
            $('#closeWarpModal').modal('show');
            $('#loading').removeClass('active');
        },
        error: function() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load close form', 'error');
        }
    });
}

// ---- Delete Warp ----
function deleteWarp(id) {
    Swal.fire({
        title: 'Delete Warp Entry?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
    }).then((result) => {
        if (result.isConfirmed) {
            $('#loading').addClass('active');
            $.ajax({
                url: `/warps/${id}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    $('#loading').removeClass('active');
                    if (res.success) {
                        Swal.fire('Deleted!', res.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error!', res.message, 'error');
                    }
                },
                error: function() {
                    $('#loading').removeClass('active');
                    Swal.fire('Error!', 'Failed to delete', 'error');
                }
            });
        }
    });
}

// ---- Adjust Weft ----
function adjustWeft(id) {
    $('#loading').addClass('active');
    $.ajax({
        url: `/weft/adjustment/${id}/create`,
        success: function(html) {
            if ($('#adjustmentModal').length) $('#adjustmentModal').remove();
            $('body').append(html);
            $('#adjustmentModal').modal('show');
            $('#loading').removeClass('active');
        },
        error: function() {
            $('#loading').removeClass('active');
            Swal.fire('Error!', 'Failed to load adjustment form', 'error');
        }
    });
}

// ======== WARP SLIP OCR ========

function openWarpOcrModal() {
    $('#warpSlipFile').val('');
    $('#warpSlipPreviewWrap').hide();
    $('#warpOcrProgressWrap').hide();
    $('#warpOcrRaw').val('');
    $('#ocr_warp_no, #ocr_beam_no, #ocr_beam_weight, #ocr_paper_weight, #ocr_warp_weight_val, #ocr_total_wt_disp').val('');
    $('#ocr_time_val').val('{{ date("H:i") }}');
    $('#warpOcrModal').modal('show');
}

$('#warpSlipFile').on('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        $('#warpSlipPreview').attr('src', e.target.result);
        $('#warpSlipPreviewWrap').show();
    };
    reader.readAsDataURL(file);
});

// Convert image to B&W for better OCR on colored paper (yellow / green slips)
function preprocessForOCR(dataUrl) {
    return new Promise(resolve => {
        const img = new Image();
        img.onload = () => {
            const maxDim = 2400;
            const scale  = (img.width > maxDim || img.height > maxDim)
                ? maxDim / Math.max(img.width, img.height) : 1;
            const canvas = document.createElement('canvas');
            canvas.width  = Math.round(img.width  * scale);
            canvas.height = Math.round(img.height * scale);
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            const id = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const d  = id.data;
            for (let i = 0; i < d.length; i += 4) {
                const gray = 0.299 * d[i] + 0.587 * d[i+1] + 0.114 * d[i+2];
                const bw   = gray < 160 ? 0 : 255;
                d[i] = d[i+1] = d[i+2] = bw;
                d[i+3] = 255;
            }
            ctx.putImageData(id, 0, 0);
            resolve(canvas.toDataURL('image/png'));
        };
        img.onerror = () => resolve(dataUrl);
        img.src = dataUrl;
    });
}

$('#processWarpOcrBtn').on('click', async function () {
    const file = $('#warpSlipFile')[0].files[0];
    if (!file) return;

    $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Processing…');
    $('#warpOcrProgressWrap').show();
    $('#warpOcrBar').css('width', '5%').addClass('progress-bar-animated');
    $('#warpOcrStatus').text('Preparing image…');

    try {
        // Read file → data URL
        const dataUrl = await new Promise((res, rej) => {
            const fr = new FileReader();
            fr.onload  = e => res(e.target.result);
            fr.onerror = rej;
            fr.readAsDataURL(file);
        });

        // Preprocess: grayscale + threshold (removes colored paper background)
        $('#warpOcrStatus').text('Preprocessing image…');
        const processed = await preprocessForOCR(dataUrl);

        // Run OCR
        $('#warpOcrStatus').text('Loading OCR engine…');
        const { data: { text } } = await Tesseract.recognize(
            processed,
            'eng',
            {
                logger: m => {
                    if (m.status === 'recognizing text') {
                        const pct = Math.round(m.progress * 100);
                        $('#warpOcrBar').css('width', Math.max(10, pct) + '%');
                        $('#warpOcrStatus').text('Recognizing… ' + pct + '%');
                    } else if (m.status) {
                        $('#warpOcrStatus').text(
                            m.status.charAt(0).toUpperCase() + m.status.slice(1).replace(/-/g,' ') + '…'
                        );
                    }
                }
            }
        );

        $('#warpOcrRaw').val(text);

        const parsed = parseWarpSlipText(text);
        if (parsed.warp_no)      $('#ocr_warp_no').val(parsed.warp_no);
        if (parsed.beam_no)      $('#ocr_beam_no').val(parsed.beam_no);
        if (parsed.beam_weight)  $('#ocr_beam_weight').val(parsed.beam_weight);
        if (parsed.paper_weight) $('#ocr_paper_weight').val(parsed.paper_weight);
        if (parsed.warp_weight)  $('#ocr_warp_weight_val').val(parsed.warp_weight);
        if (parsed.time)         $('#ocr_time_val').val(parsed.time);
        calcOcrWarpTotal();

        $('#warpOcrBar').css('width', '100%').removeClass('progress-bar-animated');
        $('#warpOcrStatus').html(
            '<span class="text-success fw-semibold"><i class="fas fa-check-circle me-1"></i>Done — review values below</span>'
        );

    } catch (err) {
        console.error('Warp OCR error:', err);
        $('#warpOcrStatus').html(
            '<span class="text-danger"><i class="fas fa-times-circle me-1"></i>OCR failed: ' + (err.message || 'Unknown error') + '</span>'
        );
    }

    $(this).prop('disabled', false).html('<i class="fas fa-magic me-1"></i> Extract Data with OCR');
});

function calcOcrWarpTotal() {
    const bw = parseFloat($('#ocr_beam_weight').val())    || 0;
    const pw = parseFloat($('#ocr_paper_weight').val())   || 0;
    const ww = parseFloat($('#ocr_warp_weight_val').val())|| 0;
    const t  = bw + pw + ww;
    $('#ocr_total_wt_disp').val(t > 0 ? t.toFixed(3) : '');
}

function parseWarpSlipText(text) {
    const res = {};

    // Warp no: V.493, U.200, P.123 patterns
    const warpM = text.match(/\b([VUPvup])[.\s]?(\d{3,})\s*[-–]?\s*(\d+)?/);
    if (warpM) {
        res.warp_no = warpM[1].toUpperCase() + '.' + warpM[2]
                    + (warpM[3] ? '-' + warpM[3] : '');
    }

    // Beam no: "PV. No: 27" / "No : 27"
    const beamM = text.match(/(?:PV|pv)[\s.\-]*(?:No|no)?[\s.:]*(\d+)/i)
               || text.match(/No[\s.:]+(\d+)/i);
    if (beamM) res.beam_no = 'PV-' + beamM[1];

    // Extract all plausible weight decimals (1–200 kg range)
    const decimals = [];
    let dm;
    const dpat = /\b(\d{1,3})[.,](\d{2,3})\b/g;
    while ((dm = dpat.exec(text)) !== null) {
        const val = parseFloat(dm[1] + '.' + dm[2]);
        if (val >= 0.5 && val <= 200) decimals.push(val);
    }

    // Look for total = sum of three others (beam + paper + warp = total)
    let assigned = false;
    outer:
    for (let i = 0; i < decimals.length; i++)
    for (let j = i + 1; j < decimals.length; j++)
    for (let k = j + 1; k < decimals.length; k++) {
        const sum = +(decimals[i] + decimals[j] + decimals[k]).toFixed(3);
        const ti  = decimals.findIndex((v, idx) =>
            idx !== i && idx !== j && idx !== k && Math.abs(v - sum) < 0.15);
        if (ti !== -1) {
            const trio = [decimals[i], decimals[j], decimals[k]].sort((a, b) => b - a);
            res.warp_weight  = trio[0]; // largest = warp weight
            res.beam_weight  = trio[1];
            res.paper_weight = trio[2];
            assigned = true;
            break outer;
        }
    }

    // Fallback: assign by descending order
    if (!assigned && decimals.length >= 3) {
        const s = [...decimals].sort((a, b) => b - a);
        res.warp_weight  = s[0];
        res.beam_weight  = s[1];
        res.paper_weight = s[2];
    }

    // Time: "AM - 8.16" / "PM-14:30"
    const tm = text.match(/([AaPp][Mm])\s*[-–]\s*(\d{1,2})[.:,](\d{2})/);
    if (tm) {
        let h = parseInt(tm[2]);
        const mn = tm[3];
        const ap = tm[1].toLowerCase();
        if (ap === 'pm' && h !== 12) h += 12;
        if (ap === 'am' && h === 12) h = 0;
        res.time = String(h).padStart(2, '0') + ':' + mn;
    }

    return res;
}

// ---- Print individual warp detail ----
function printCurrentWarpDetail() {
    const content = document.getElementById('viewContent').innerHTML;
    if (!content.trim()) return;

    const win = window.open('', '_blank', 'width=900,height=700');
    win.document.write(`<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Warp Detail Report</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { font-size: 0.82rem; padding: 24px; }
    .print-header { text-align: center; margin-bottom: 16px; }
    .print-header h4 { margin: 0; }
    .progress { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    .badge { border: 1px solid #999; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    table { font-size: 0.78rem; }
    thead { background: #f0f0f0 !important; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    .card { border: 1px solid #dee2e6 !important; }
    @media print {
      .no-print { display: none !important; }
    }
  </style>
</head>
<body>
  <div class="print-header">
    <h4>Warp Entry Detail Report</h4>
    <small>Printed: ${new Date().toLocaleString('en-IN', { day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit' })}</small>
    <hr>
  </div>
  ${content}
  <div class="text-center mt-4 no-print">
    <button onclick="window.print()" class="btn btn-primary me-2">
      <i class="fas fa-print"></i> Print
    </button>
    <button onclick="window.close()" class="btn btn-secondary">Close</button>
  </div>
</body>
</html>`);
    win.document.close();
    win.focus();
}

function applyWarpOcrToForm() {
    const vals = {
        warp_no:      $('#ocr_warp_no').val().trim(),
        beam_no:      $('#ocr_beam_no').val().trim(),
        beam_weight:  $('#ocr_beam_weight').val(),
        paper_weight: $('#ocr_paper_weight').val(),
        warp_weight:  $('#ocr_warp_weight_val').val(),
        time:         $('#ocr_time_val').val(),
    };

    const applyAndOpen = () => {
        if (vals.warp_no)      $('#warp_no').val(vals.warp_no);
        if (vals.beam_no)      $('#beam_no').val(vals.beam_no);
        if (vals.beam_weight)  $('#beam_weight').val(vals.beam_weight);
        if (vals.paper_weight) $('#paper_weight').val(vals.paper_weight);
        if (vals.warp_weight)  $('#warp_weight_input').val(vals.warp_weight);
        if (vals.time)         $('input[name="time"]').val(vals.time);
        calculateTotals();
    };

    if ($('#createModal').hasClass('show')) {
        applyAndOpen();
        $('#warpOcrModal').modal('hide');
    } else {
        $('#warpOcrModal').modal('hide');
        setTimeout(() => {
            openCreateModal();
            setTimeout(applyAndOpen, 100);
        }, 350);
    }
}
</script>
@endpush
@endsection
