{{-- resources/views/warp-cone-stock/index.blade.php --}}
@extends('layouts.app-test')
@section('page-title', 'Warp Cone Stock')

@push('styles')
<style>
.balance-card { border-radius: 12px; border: 1px solid #e5e7eb; }
.balance-card .bal-cones { font-size: 1.8rem; font-weight: 700; color: #4f46e5; }
.balance-card .bal-weight { font-size: 1.1rem; color: #6b7280; }
.tx-badge { font-size: .72rem; padding: 3px 10px; border-radius: 20px; font-weight: 600; letter-spacing:.02em; }
.tx-stock_in  { background: #d1fae5; color: #065f46; }
.tx-issued    { background: #fef3c7; color: #92400e; }
.tx-returned  { background: #cffafe; color: #164e63; }
.tx-adjusted  { background: #ede9fe; color: #4c1d95; }
.debit  { color: #dc2626; font-weight: 700; }
.credit { color: #16a34a; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Warp Cone Stock</h1>
            <p class="text-muted small mb-0">Track cone inventory: stock-in from suppliers, issue to warp men, returns and adjustments</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-warning btn-sm" onclick="openIssue()">
                <i class="fas fa-share me-1"></i> Issue to Warp Man
            </button>
            <button class="btn btn-primary btn-sm" onclick="openStockIn()">
                <i class="fas fa-plus me-1"></i> Stock In
            </button>
        </div>
    </div>

    {{-- Balance Summary --}}
    @if($summary->count())
    <div class="mb-4">
        <div class="d-flex align-items-center mb-2">
            <span class="fw-semibold text-muted small text-uppercase me-2">Current Balance by Type</span>
            <hr class="flex-grow-1 m-0">
        </div>
        <div class="row g-3">
            @foreach($summary as $s)
            <div class="col-md-3 col-sm-6">
                <div class="card balance-card p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small fw-semibold text-muted text-uppercase mb-1">
                                {{ $s->cone_type }}
                                @if($s->count) <span class="text-primary ms-1">{{ $s->count }}s</span>@endif
                                @if($s->color) <span class="ms-1 text-secondary">/ {{ $s->color }}</span>@endif
                            </div>
                            <div class="bal-cones">{{ number_format($s->balance_cones, 0) }}
                                <small class="fs-6 fw-normal text-muted">cones</small>
                            </div>
                            <div class="bal-weight">{{ number_format($s->balance_weight, 3) }} kg</div>
                        </div>
                        <span class="{{ $s->balance_cones > 0 ? 'text-success' : 'text-danger' }} fs-2">
                            <i class="fas {{ $s->balance_cones > 0 ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                        </span>
                    </div>
                    @if($s->balance_cones <= 0)
                    <div class="mt-2 small text-danger"><i class="fas fa-triangle-exclamation me-1"></i>Out of stock</div>
                    @elseif($s->balance_cones < 50)
                    <div class="mt-2 small text-warning"><i class="fas fa-triangle-exclamation me-1"></i>Low stock</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Transaction ledger --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-list-ul me-2 text-primary"></i>Transaction Ledger</span>
            <span class="small text-muted">Most recent first</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:.85rem">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Cone Type / Count</th>
                            <th>Color</th>
                            <th>Lot / Ref</th>
                            <th>Party</th>
                            <th class="text-end">Debit (−)</th>
                            <th class="text-end">Credit (+)</th>
                            <th class="text-end">Balance Cones</th>
                            <th class="text-end">Balance Wt (kg)</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                        @php
                            $isOut = $tx->transaction_type === 'issued';
                            $isIn  = in_array($tx->transaction_type, ['stock_in','returned']);
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($tx->transaction_date)->format('d-M-Y') }}</td>
                            <td>
                                <span class="tx-badge tx-{{ $tx->transaction_type }}">
                                    {{ str_replace('_',' ', ucfirst($tx->transaction_type)) }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $tx->cone_type }}</span>
                                @if($tx->count)<span class="text-muted ms-1">{{ $tx->count }}s</span>@endif
                            </td>
                            <td>{{ $tx->color ?: '—' }}</td>
                            <td class="small">
                                @if($tx->lot_no)<div>Lot: {{ $tx->lot_no }}</div>@endif
                                @if($tx->reference_no)<div class="text-muted">{{ $tx->reference_no }}</div>@endif
                            </td>
                            <td>
                                @if($isOut && $tx->warpMan)
                                    <i class="fas fa-person me-1 text-warning"></i>{{ $tx->warpMan->name }}
                                @elseif($isIn && $tx->supplier)
                                    <i class="fas fa-truck me-1 text-success"></i>{{ $tx->supplier->name }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end">
                                @if($isOut)
                                    <span class="debit">−{{ number_format($tx->cones, 0) }}</span>
                                    <div class="small text-muted">{{ number_format($tx->weight_kg, 3) }} kg</div>
                                @else — @endif
                            </td>
                            <td class="text-end">
                                @if($isIn)
                                    <span class="credit">+{{ number_format($tx->cones, 0) }}</span>
                                    <div class="small text-muted">{{ number_format($tx->weight_kg, 3) }} kg</div>
                                @else — @endif
                            </td>
                            <td class="text-end fw-semibold {{ $tx->balance_cones <= 0 ? 'text-danger' : '' }}">
                                {{ number_format($tx->balance_cones, 0) }}
                            </td>
                            <td class="text-end text-muted">{{ number_format($tx->balance_weight_kg, 3) }}</td>
                            <td class="small text-muted">{{ $tx->notes ?: '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="11" class="text-center text-muted py-4">
                            No transactions yet. <a href="#" onclick="openStockIn()">Record first stock-in.</a>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-3 py-2 border-top">{{ $transactions->links() }}</div>
        </div>
    </div>
</div>

{{-- ══════════════ STOCK IN MODAL ══════════════ --}}
<div class="modal fade" id="stockInModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Stock In — Receive Cones</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="stockInForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Cone Type <span class="text-danger">*</span></label>
                            <input type="text" id="siType" class="form-control" placeholder="e.g. Cotton, Polyester" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Count</label>
                            <div class="input-group">
                                <input type="text" id="siCount" class="form-control" placeholder="2/40">
                                <span class="input-group-text">s</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Color</label>
                            <input type="text" id="siColor" class="form-control" placeholder="Natural / White…">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select id="siSupplier" class="form-select">
                                <option value="">— None —</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lot No</label>
                            <input type="text" id="siLot" class="form-control" placeholder="LOT-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">No. of Cones <span class="text-danger">*</span></label>
                            <input type="number" id="siCones" class="form-control" step="1" min="1" required placeholder="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Weight (kg) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" id="siWeight" class="form-control" step="0.001" min="0.001" required placeholder="0.000">
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                            <input type="date" id="siDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Reference No</label>
                            <input type="text" id="siRef" class="form-control" placeholder="DC / Invoice no.">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Notes</label>
                            <input type="text" id="siNotes" class="form-control" placeholder="Optional…">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Record Stock-In</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══════════════ ISSUE MODAL ══════════════ --}}
<div class="modal fade" id="issueModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-share me-2"></i>Issue Cones to Warp Man</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="issueForm">
                <div class="modal-body">
                    @if($summary->count())
                    <div class="alert alert-info py-2 mb-3 small">
                        <strong>Available Stock:</strong>
                        @foreach($summary as $s)
                            {{ $s->cone_type }}{{ $s->count ? ' '.$s->count.'s' : '' }}{{ $s->color ? ' ('.$s->color.')' : '' }}
                            — <strong>{{ number_format($s->balance_cones,0) }} cones / {{ number_format($s->balance_weight,3) }} kg</strong>
                            @if(!$loop->last) &nbsp;|&nbsp; @endif
                        @endforeach
                    </div>
                    @endif
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Cone Type <span class="text-danger">*</span></label>
                            <input type="text" id="isType" class="form-control" placeholder="e.g. Cotton" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Count</label>
                            <div class="input-group">
                                <input type="text" id="isCount" class="form-control" placeholder="2/40">
                                <span class="input-group-text">s</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Color</label>
                            <input type="text" id="isColor" class="form-control" placeholder="Natural / White…">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Warp Man <span class="text-danger">*</span></label>
                            <select id="isWarpMan" class="form-select" required>
                                <option value="">— Select Warp Man —</option>
                                @foreach($warpMen as $wm)
                                    <option value="{{ $wm->id }}">{{ $wm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                            <input type="date" id="isDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">No. of Cones <span class="text-danger">*</span></label>
                            <input type="number" id="isCones" class="form-control" step="1" min="1" required placeholder="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Weight (kg) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" id="isWeight" class="form-control" step="0.001" min="0.001" required placeholder="0.000">
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Reference No</label>
                            <input type="text" id="isRef" class="form-control" placeholder="Warp Order no.">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <input type="text" id="isNotes" class="form-control" placeholder="Optional…">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-share me-1"></i> Issue Cones</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';

function openStockIn() {
    document.getElementById('stockInForm').reset();
    document.getElementById('siDate').value = new Date().toISOString().slice(0,10);
    new bootstrap.Modal(document.getElementById('stockInModal')).show();
}

function openIssue() {
    document.getElementById('issueForm').reset();
    document.getElementById('isDate').value = new Date().toISOString().slice(0,10);
    new bootstrap.Modal(document.getElementById('issueModal')).show();
}

document.getElementById('stockInForm').addEventListener('submit', function(e) {
    e.preventDefault();
    $.post('/warp-cone-stock/stock-in', {
        _token:           CSRF,
        cone_type:        document.getElementById('siType').value,
        count:            document.getElementById('siCount').value,
        color:            document.getElementById('siColor').value,
        supplier_id:      document.getElementById('siSupplier').value,
        lot_no:           document.getElementById('siLot').value,
        cones:            document.getElementById('siCones').value,
        weight_kg:        document.getElementById('siWeight').value,
        transaction_date: document.getElementById('siDate').value,
        reference_no:     document.getElementById('siRef').value,
        notes:            document.getElementById('siNotes').value,
    }, function(r) {
        if (r.success) {
            Swal.fire({ icon:'success', text: r.message, timer:1500, showConfirmButton:false })
                .then(() => location.reload());
        } else { Swal.fire('Error', r.message, 'error'); }
    }).fail(function(xhr) {
        const msg = xhr.responseJSON?.message || Object.values(xhr.responseJSON?.errors || {}).flat().join('\n');
        Swal.fire('Error', msg || 'Save failed.', 'error');
    });
});

document.getElementById('issueForm').addEventListener('submit', function(e) {
    e.preventDefault();
    $.post('/warp-cone-stock/issue', {
        _token:           CSRF,
        cone_type:        document.getElementById('isType').value,
        count:            document.getElementById('isCount').value,
        color:            document.getElementById('isColor').value,
        warp_man_id:      document.getElementById('isWarpMan').value,
        cones:            document.getElementById('isCones').value,
        weight_kg:        document.getElementById('isWeight').value,
        transaction_date: document.getElementById('isDate').value,
        reference_no:     document.getElementById('isRef').value,
        notes:            document.getElementById('isNotes').value,
    }, function(r) {
        if (r.success) {
            Swal.fire({ icon:'success', text: r.message, timer:1500, showConfirmButton:false })
                .then(() => location.reload());
        } else { Swal.fire('Error', r.message, 'error'); }
    }).fail(function(xhr) {
        const msg = xhr.responseJSON?.message || Object.values(xhr.responseJSON?.errors || {}).flat().join('\n');
        Swal.fire('Error', msg || 'Issue failed.', 'error');
    });
});
</script>
@endpush
