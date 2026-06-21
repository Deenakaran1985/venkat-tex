{{-- resources/views/productions/bulk-create.blade.php --}}
@extends('layouts.app-test')

@section('page-title', 'Bulk Production Entry')

@push('styles')
<style>
.warp-row-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    transition: box-shadow 0.15s;
    background: #fff;
}
.warp-row-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
.warp-row-card.has-pieces { border-left: 4px solid #10b981; }
.warp-row-card .row-num {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff; font-weight: 700; font-size: 0.75rem;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.loom-badge {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff; border-radius: 8px; padding: 12px 16px;
}
.summary-bar {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 12px; color: #fff;
}
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Bulk Production Entry</h1>
            <p class="text-muted small mb-0">Select a loom person, then enter pieces for their assigned warps</p>
        </div>
        <a href="{{ route('productions.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
    </div>

    {{-- Step 1: Loom Man + Shared Date / Time --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-user-tie text-primary me-1"></i>
                        Loom Person <span class="text-danger">*</span>
                    </label>
                    <select id="loomManSelect" class="form-select form-select-lg" onchange="onLoomManChange()">
                        <option value="">— Select Loom Person —</option>
                        @foreach($loomMen as $lm)
                            <option value="{{ $lm->id }}" data-name="{{ $lm->name }}">{{ $lm->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-calendar text-primary me-1"></i> Date
                    </label>
                    <input type="date" id="sharedDate" class="form-control form-control-lg" value="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-clock text-primary me-1"></i> Time
                    </label>
                    <input type="time" id="sharedTime" class="form-control form-control-lg" value="{{ date('H:i') }}">
                </div>

                <div class="col-md-3">
                    <div id="selectedLoomBadge" class="loom-badge d-none">
                        <div class="fw-bold fs-6" id="selectedLoomName"></div>
                        <div class="small opacity-75" id="selectedLoomCount"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Empty state --}}
    <div id="emptyState" class="text-center py-5">
        <i class="fas fa-user-tie fa-4x text-muted mb-3 opacity-25"></i>
        <h5 class="text-muted">Select a Loom Person above to begin</h5>
        <p class="text-muted small">Their assigned warps will appear here for production entry</p>
    </div>

    {{-- Warp entries section --}}
    <div id="warpEntriesSection" class="d-none">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-list-check text-success me-1"></i>
                Warps assigned to <span id="loomManLabel" class="text-primary"></span>
            </h6>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addExtraRow()">
                <i class="fas fa-plus me-1"></i> Add Extra Warp Row
            </button>
        </div>

        <div id="warpEntriesContainer"></div>

        {{-- Summary --}}
        <div class="summary-bar p-4 mt-4">
            <div class="row text-center">
                <div class="col">
                    <div class="fs-3 fw-bold text-warning" id="summRows">0</div>
                    <div class="small" style="color:#94a3b8">Rows filled</div>
                </div>
                <div class="col">
                    <div class="fs-3 fw-bold text-info" id="summPieces">0</div>
                    <div class="small" style="color:#94a3b8">Pieces</div>
                </div>
                <div class="col">
                    <div class="fs-3 fw-bold text-success" id="summMeters">0.00</div>
                    <div class="small" style="color:#94a3b8">Meters</div>
                </div>
                <div class="col">
                    <div class="fs-3 fw-bold" style="color:#fbbf24" id="summWeight">0.000</div>
                    <div class="small" style="color:#94a3b8">Weight (kg)</div>
                </div>
            </div>
        </div>

        <div class="text-end mt-3 mb-4">
            <button type="button" class="btn btn-success btn-lg px-5 fw-semibold" onclick="saveAllEntries()">
                <i class="fas fa-save me-2"></i> Save All Entries
            </button>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const CSRF     = '{{ csrf_token() }}';
const allWarps = @json($allWarps);

// rowRates[rowId] = { warpId, meterPerQty, weightPerQty }
let rowRates   = {};
let extraCount = 0;

// ─── Loom person selected ─────────────────────────────────────────────────────
function onLoomManChange() {
    const sel  = document.getElementById('loomManSelect');
    const id   = sel.value;
    const name = sel.options[sel.selectedIndex]?.dataset?.name || '';

    if (!id) {
        document.getElementById('warpEntriesSection').classList.add('d-none');
        document.getElementById('emptyState').classList.remove('d-none');
        document.getElementById('selectedLoomBadge').classList.add('d-none');
        return;
    }

    document.getElementById('loomManLabel').textContent = name;
    document.getElementById('selectedLoomName').textContent = name;
    document.getElementById('emptyState').classList.add('d-none');
    document.getElementById('warpEntriesSection').classList.remove('d-none');
    document.getElementById('warpEntriesContainer').innerHTML =
        '<div class="text-center py-4"><div class="spinner-border text-primary"></div>' +
        '<p class="mt-2 text-muted">Loading assigned warps…</p></div>';
    rowRates   = {};
    extraCount = 0;

    $.ajax({
        url: `/productions/warps-for-loom/${id}`,
        success(warps) {
            if (!warps.length) {
                document.getElementById('selectedLoomCount').textContent = 'No active warps assigned';
                document.getElementById('selectedLoomBadge').classList.remove('d-none');
                document.getElementById('warpEntriesContainer').innerHTML =
                    '<div class="text-center py-5 text-muted">' +
                    '<i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>' +
                    '<h5>No active warps assigned to this person</h5>' +
                    '<p class="small">Assign warps in Warp Entry first, or use "Add Extra Warp Row" below.</p></div>';
                updateSummary();
                return;
            }
            document.getElementById('selectedLoomCount').textContent =
                `${warps.length} warp${warps.length !== 1 ? 's' : ''} assigned`;
            document.getElementById('selectedLoomBadge').classList.remove('d-none');

            let html = '';
            warps.forEach((warp, idx) => {
                const rowId = `w${idx}`;
                rowRates[rowId] = {
                    warpId:       warp.id,
                    meterPerQty:  parseFloat(warp.meter_per_qty)  || 0,
                    weightPerQty: parseFloat(warp.weight_per_qty) || 0,
                };
                html += buildAssignedRow(rowId, warp, idx + 1, id);
            });
            document.getElementById('warpEntriesContainer').innerHTML = html;
            updateSummary();
        },
        error() {
            document.getElementById('warpEntriesContainer').innerHTML =
                '<div class="alert alert-danger">Failed to load warps. Please try again.</div>';
        }
    });
}

// ─── Row HTML builders ────────────────────────────────────────────────────────
function buildAssignedRow(rowId, warp, num, loomManId) {
    return `
<div class="warp-row-card mb-3 p-3" id="card_${rowId}">
  <div class="row g-2 align-items-center">

    {{-- Warp info --}}
    <div class="col-md-2 d-flex align-items-center gap-2">
      <div class="row-num">${num}</div>
      <div style="min-width:0">
        <div class="fw-bold text-truncate">${escHtml(warp.warp_no)}</div>
        <div class="small text-muted text-truncate">${escHtml(warp.design_name)}</div>
        <div class="small text-muted">Beam: ${warp.beam_no || '—'}</div>
      </div>
      <input type="hidden" id="warp_id_${rowId}"    value="${warp.id}">
      <input type="hidden" id="loom_man_id_${rowId}" value="${loomManId}">
    </div>

    {{-- Loom No --}}
    <div class="col-md-1">
      <label class="form-label fw-semibold small text-muted mb-1">LOOM NO</label>
      <input type="text" id="loom_no_${rowId}" class="form-control form-control-sm text-uppercase text-center fw-semibold"
        value="${escHtml(warp.assigned_loom_no || '')}" placeholder="L-01"
        style="border-color:#6366f1;"
        oninput="this.value=this.value.toUpperCase()">
    </div>

    {{-- Pieces --}}
    <div class="col-md-1">
      <label class="form-label fw-semibold small text-primary mb-1">PIECES <span class="text-danger">*</span></label>
      <input type="number" id="pieces_${rowId}" class="form-control form-control-lg text-center fw-bold"
        min="0" placeholder="0" oninput="onPiecesChange('${rowId}')">
    </div>

    {{-- m/pc rate (editable) --}}
    <div class="col-md-2">
      <label class="form-label fw-semibold small mb-1" style="color:#6366f1;">
        m/pc RATE
        <span class="text-muted fw-normal">(design)</span>
      </label>
      <input type="number" id="rate_${rowId}" class="form-control form-control-sm text-center"
        step="0.0001" min="0" placeholder="0.0000"
        value="${warp.meter_per_qty || 0}"
        style="border-color:#a5b4fc;"
        oninput="onRateChange('${rowId}')">
      <div class="mt-1 small text-muted">w/pc: ${warp.weight_per_qty || 0}</div>
    </div>

    {{-- Weight (manual entry) --}}
    <div class="col-md-2">
      <label class="form-label fw-semibold small mb-1" style="color:#b45309">
        WEIGHT (kg) <span class="text-danger">*</span>
      </label>
      <input type="number" id="weight_${rowId}" class="form-control text-center"
        step="0.001" min="0" placeholder="Enter weight"
        oninput="updateSummary()">
    </div>

    {{-- Meters (auto-calc, last data column) --}}
    <div class="col-md-2">
      <label class="form-label fw-semibold small mb-1" style="color:#059669">
        METERS
      </label>
      <input type="number" id="meters_${rowId}" class="form-control text-center bg-light fw-bold"
        step="0.01" min="0" placeholder="0.00" value="0" readonly
        style="border-color:#10b981;">
      <div class="mt-1 small text-muted">pieces × m/pc</div>
    </div>

    {{-- Status dot --}}
    <div class="col-md-2 text-center">
      <div id="dot_${rowId}" class="rounded-circle mx-auto mt-4"
        style="width:12px;height:12px;background:#e2e8f0;"></div>
    </div>

  </div>
</div>`;
}

function buildExtraRow(rowId) {
    const opts = allWarps.map(w =>
        `<option value="${w.id}"
            data-mpq="${w.meter_per_qty}"
            data-wpq="${w.weight_per_qty}"
            data-loom-no="${escAttr(w.assigned_loom_no || '')}"
        >${escHtml(w.warp_no)} — ${escHtml(w.design_name)} (${escHtml(w.design_code)})</option>`
    ).join('');

    const lmId = document.getElementById('loomManSelect').value;
    return `
<div class="warp-row-card mb-3 p-3" style="border-color:#f59e0b;" id="card_${rowId}">
  <div class="row g-2 align-items-center">

    {{-- Warp select --}}
    <div class="col-md-2">
      <label class="form-label fw-semibold small text-warning mb-1">WARP <span class="text-danger">*</span></label>
      <select id="warp_sel_${rowId}" class="form-select form-select-sm" onchange="onExtraWarpChange('${rowId}')">
        <option value="">— Choose Warp —</option>
        ${opts}
      </select>
      <input type="hidden" id="warp_id_${rowId}"    value="">
      <input type="hidden" id="loom_man_id_${rowId}" value="${lmId}">
    </div>

    {{-- Loom No --}}
    <div class="col-md-1">
      <label class="form-label fw-semibold small text-muted mb-1">LOOM NO</label>
      <input type="text" id="loom_no_${rowId}" class="form-control form-control-sm text-uppercase text-center fw-semibold"
        placeholder="L-01" style="border-color:#f59e0b;"
        oninput="this.value=this.value.toUpperCase()">
    </div>

    {{-- Pieces --}}
    <div class="col-md-1">
      <label class="form-label fw-semibold small text-primary mb-1">PIECES <span class="text-danger">*</span></label>
      <input type="number" id="pieces_${rowId}" class="form-control form-control-lg text-center fw-bold"
        min="0" placeholder="0" oninput="onPiecesChange('${rowId}')">
    </div>

    {{-- m/pc rate (editable) --}}
    <div class="col-md-2">
      <label class="form-label fw-semibold small mb-1" style="color:#6366f1;">
        m/pc RATE <span class="text-muted fw-normal">(design)</span>
      </label>
      <input type="number" id="rate_${rowId}" class="form-control form-control-sm text-center"
        step="0.0001" min="0" placeholder="0.0000" value="0"
        style="border-color:#a5b4fc;"
        oninput="onRateChange('${rowId}')">
      <div class="mt-1 small text-muted" id="wpq_label_${rowId}">w/pc: 0</div>
    </div>

    {{-- Weight (manual entry) --}}
    <div class="col-md-2">
      <label class="form-label fw-semibold small mb-1" style="color:#b45309">
        WEIGHT (kg) <span class="text-danger">*</span>
      </label>
      <input type="number" id="weight_${rowId}" class="form-control text-center"
        step="0.001" min="0" placeholder="Enter weight"
        oninput="updateSummary()">
    </div>

    {{-- Meters (auto-calc, last data column) --}}
    <div class="col-md-2">
      <label class="form-label fw-semibold small mb-1" style="color:#059669">
        METERS
      </label>
      <input type="number" id="meters_${rowId}" class="form-control text-center bg-light fw-bold"
        step="0.01" min="0" placeholder="0.00" value="0" readonly
        style="border-color:#10b981;">
      <div class="mt-1 small text-muted">pieces × m/pc</div>
    </div>

    {{-- Remove --}}
    <div class="col-md-2 text-center">
      <button type="button" class="btn btn-outline-danger btn-sm mt-3" onclick="removeRow('${rowId}')" title="Remove row">
        <i class="fas fa-times"></i>
      </button>
    </div>

  </div>
</div>`;
}

// ─── Pieces changed → update comparison calc only ─────────────────────────────
function onPiecesChange(rowId) {
    updateCalc(rowId);

    const pieces = parseInt(document.getElementById(`pieces_${rowId}`).value) || 0;
    const card   = document.getElementById(`card_${rowId}`);
    if (card) card.classList.toggle('has-pieces', pieces > 0);
    const dot = document.getElementById(`dot_${rowId}`);
    if (dot)  dot.style.background = pieces > 0 ? '#10b981' : '#e2e8f0';

    updateSummary();
}

// ─── Rate changed → update comparison calc only ───────────────────────────────
function onRateChange(rowId) {
    updateCalc(rowId);
}

// ─── Recompute pieces × rate → auto-fill meters (readonly) ───────────────────
function updateCalc(rowId) {
    const pieces   = parseInt(document.getElementById(`pieces_${rowId}`)?.value) || 0;
    const rate     = parseFloat(document.getElementById(`rate_${rowId}`)?.value)  || 0;
    const metersEl = document.getElementById(`meters_${rowId}`);
    if (metersEl) metersEl.value = (pieces * rate).toFixed(2);
    updateSummary();
}

// ─── Extra row: warp selected ─────────────────────────────────────────────────
function onExtraWarpChange(rowId) {
    const sel = document.getElementById(`warp_sel_${rowId}`);
    const opt = sel.options[sel.selectedIndex];
    if (!opt.value) { rowRates[rowId] = { warpId: '', meterPerQty: 0, weightPerQty: 0 }; return; }

    const mpq    = parseFloat(opt.dataset.mpq) || 0;
    const wpq    = parseFloat(opt.dataset.wpq) || 0;
    const loomNo = opt.dataset.loomNo || '';

    document.getElementById(`warp_id_${rowId}`).value  = opt.value;
    document.getElementById(`loom_no_${rowId}`).value   = loomNo;
    document.getElementById(`rate_${rowId}`).value      = mpq;
    const wpqLabel = document.getElementById(`wpq_label_${rowId}`);
    if (wpqLabel) wpqLabel.textContent = `w/pc: ${wpq}`;

    rowRates[rowId] = { warpId: opt.value, meterPerQty: mpq, weightPerQty: wpq };
    updateCalc(rowId);
}

// ─── Add / remove extra rows ──────────────────────────────────────────────────
function addExtraRow() {
    if (!document.getElementById('loomManSelect').value) {
        Swal.fire('Select Loom Person', 'Choose a loom person first.', 'warning');
        return;
    }
    const rowId = `e${extraCount++}`;
    rowRates[rowId] = { warpId: '', meterPerQty: 0, weightPerQty: 0 };
    document.getElementById('warpEntriesContainer').insertAdjacentHTML('beforeend', buildExtraRow(rowId));
    updateSummary();
}

function removeRow(rowId) {
    document.getElementById(`card_${rowId}`).remove();
    delete rowRates[rowId];
    updateSummary();
}

// ─── Summary bar ──────────────────────────────────────────────────────────────
function updateSummary() {
    let rows = 0, pieces = 0, meters = 0, weight = 0;
    Object.keys(rowRates).forEach(rowId => {
        const pEl = document.getElementById(`pieces_${rowId}`);
        if (!pEl) return;
        const p = parseInt(pEl.value) || 0;
        if (!p) return;
        rows++;
        pieces += p;
        meters += parseFloat(document.getElementById(`meters_${rowId}`)?.value) || 0;
        weight += parseFloat(document.getElementById(`weight_${rowId}`)?.value) || 0;
    });
    document.getElementById('summRows').textContent   = rows;
    document.getElementById('summPieces').textContent = pieces;
    document.getElementById('summMeters').textContent = meters.toFixed(2);
    document.getElementById('summWeight').textContent = weight.toFixed(3);
}

// ─── Save ─────────────────────────────────────────────────────────────────────
function saveAllEntries() {
    const loomManId  = document.getElementById('loomManSelect').value;
    const sharedDate = document.getElementById('sharedDate').value;
    const sharedTime = document.getElementById('sharedTime').value;

    if (!loomManId)  { Swal.fire('Missing', 'Select a loom person.', 'warning'); return; }
    if (!sharedDate) { Swal.fire('Missing', 'Enter a date.', 'warning'); return; }

    const entries = [];
    let hasError  = false;

    Object.keys(rowRates).forEach(rowId => {
        if (hasError) return;
        const pEl = document.getElementById(`pieces_${rowId}`);
        if (!pEl) return;
        const pieces = parseInt(pEl.value) || 0;
        if (!pieces) return;  // skip empty rows

        const warpId  = document.getElementById(`warp_id_${rowId}`)?.value;
        const lmId    = document.getElementById(`loom_man_id_${rowId}`)?.value || loomManId;
        const loomNo  = document.getElementById(`loom_no_${rowId}`).value.trim().toUpperCase();
        const meters  = parseFloat(document.getElementById(`meters_${rowId}`).value) || 0;
        const weight  = parseFloat(document.getElementById(`weight_${rowId}`).value) || 0;

        if (!warpId) {
            Swal.fire('Missing Warp', 'Select a warp for every filled row.', 'warning');
            hasError = true; return;
        }
        if (!loomNo) {
            Swal.fire('Missing Loom No', 'Enter a loom number for every filled row.', 'warning');
            hasError = true; return;
        }
        if (!weight) {
            Swal.fire('Missing Weight', 'Enter weight for every filled row.', 'warning');
            hasError = true; return;
        }
        entries.push({ warp_id: warpId, loom_man_id: lmId, loom_number: loomNo,
            pieces, quantity: meters, weight, date: sharedDate, time: sharedTime || '00:00' });
    });

    if (hasError || !entries.length) {
        if (!hasError) Swal.fire('No Entries', 'Enter pieces for at least one warp.', 'warning');
        return;
    }

    $('#loading').addClass('active');
    $.ajax({
        url: '{{ route("productions.bulk-store-ajax") }}',
        method: 'POST',
        data: { _token: CSRF, entries },
        success(res) {
            $('#loading').removeClass('active');
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    html: `<div>${res.message}</div>` +
                          `<div class="mt-2 fs-5 fw-bold" style="color:#4f46e5;letter-spacing:1px;">` +
                          `Slip No: ${res.slip_number}</div>`,
                    confirmButtonText: 'OK',
                }).then(() => { window.location.href = '{{ route("productions.index") }}'; });
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error(xhr) {
            $('#loading').removeClass('active');
            Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to save. Please try again.', 'error');
        }
    });
}

// ─── Helpers ──────────────────────────────────────────────────────────────────
function escHtml(s)  { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function escAttr(s)  { return String(s).replace(/"/g,'&quot;'); }
</script>
@endpush
