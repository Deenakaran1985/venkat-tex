{{-- resources/views/weft-inventory/index.blade.php --}}
@extends('layouts.app-test')
@section('page-title', 'Weft Inventory')

@push('styles')
<style>
.stock-card { border-left: 4px solid; border-radius: 10px; }
.stock-card.primary  { border-color: #6366f1; }
.stock-card.success  { border-color: #10b981; }
.stock-card.warning  { border-color: #f59e0b; }
.inv-badge { font-size: .7rem; padding: 2px 8px; border-radius: 20px; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Weft Inventory</h1>
            <p class="text-muted small mb-0">Manage weft yarn stock with supplier details and purchase records</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-success btn-sm" onclick="openPurchase()">
                <i class="fas fa-cart-plus me-1"></i> Record Purchase
            </button>
            <button class="btn btn-primary btn-sm" onclick="openAddWeft()">
                <i class="fas fa-plus me-1"></i> New Weft Item
            </button>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stock-card primary">
                <div class="card-body py-3">
                    <div class="text-muted small">Total Stock on Hand</div>
                    <div class="fs-3 fw-bold text-primary">{{ number_format($totalStock, 2) }} kg</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stock-card success">
                <div class="card-body py-3">
                    <div class="text-muted small">Active Weft Items</div>
                    <div class="fs-3 fw-bold text-success">{{ $weftMasters->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stock-card warning">
                <div class="card-body py-3">
                    <div class="text-muted small">Low Stock Items <small class="fw-normal">(below 100 kg)</small></div>
                    <div class="fs-3 fw-bold {{ $lowStock ? 'text-danger' : 'text-secondary' }}">
                        {{ $lowStock }}
                        @if($lowStock)<i class="fas fa-triangle-exclamation fa-sm ms-1"></i>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stock table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-layer-group me-2 text-primary"></i>Weft Stock List</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="weftTable">
                    <thead class="table-light" style="font-size:.8rem;">
                        <tr>
                            <th>Code</th>
                            <th>Type / Quality</th>
                            <th>Count</th>
                            <th>Color</th>
                            <th>Supplier</th>
                            <th class="text-end">Opening (kg)</th>
                            <th class="text-end">Current Stock (kg)</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($weftMasters as $weft)
                        <tr>
                            <td><span class="fw-semibold" style="color:#4f46e5">{{ $weft->weft_code }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $weft->weft_type }}</div>
                                @if($weft->quality)<div class="small text-muted">{{ $weft->quality }}</div>@endif
                            </td>
                            <td>{{ $weft->count ? $weft->count.'s' : '—' }}</td>
                            <td>{{ $weft->color ?: '—' }}</td>
                            <td>
                                @if($weft->supplier)
                                    <div class="fw-semibold small">{{ $weft->supplier->name }}</div>
                                    <div class="small text-muted">{{ $weft->supplier->phone }}</div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($weft->opening_balance, 2) }}</td>
                            <td class="text-end">
                                <span class="fw-bold {{ $weft->current_balance < 100 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($weft->current_balance, 2) }}
                                </span>
                                @if($weft->current_balance < 100 && $weft->status == 'active')
                                    <span class="inv-badge bg-danger bg-opacity-10 text-danger ms-1">Low</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="inv-badge {{ $weft->status == 'active' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                    {{ ucfirst($weft->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-success me-1" onclick="openPurchaseFor({{ $weft->id }})" title="Add stock">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-info me-1" onclick="viewHistory({{ $weft->id }}, '{{ $weft->weft_code }}')" title="Purchase history">
                                    <i class="fas fa-history"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-primary" onclick="editWeft({{ $weft->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No weft items yet. <a href="#" onclick="openAddWeft()">Add your first item.</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-3 py-2 border-top">{{ $weftMasters->links() }}</div>
        </div>
    </div>
</div>

{{-- ═══════════════ NEW WEFT ITEM MODAL ═══════════════ --}}
<div class="modal fade" id="weftModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="weftModalTitle"><i class="fas fa-plus me-2"></i>New Weft Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="weftForm">
                <div class="modal-body">
                    <input type="hidden" id="weftId">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Weft Code <span class="text-danger">*</span></label>
                            <input type="text" id="wCode" class="form-control text-uppercase" placeholder="e.g. WFT-001" required
                                   oninput="this.value=this.value.toUpperCase()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                            <input type="text" id="wType" class="form-control" placeholder="Cotton / Polyester…" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quality</label>
                            <input type="text" id="wQuality" class="form-control" placeholder="e.g. Super Fine">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Count</label>
                            <div class="input-group">
                                <input type="text" id="wCount" class="form-control" placeholder="2/40">
                                <span class="input-group-text">s</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Color</label>
                            <input type="text" id="wColor" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Primary Supplier</label>
                            <select id="wSupplier" class="form-select">
                                <option value="">— None —</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Opening Balance (kg) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" id="wOpening" class="form-control" step="0.01" min="0" value="0" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Unit</label>
                            <select id="wUnit" class="form-select">
                                <option value="kg">kg</option>
                                <option value="g">g</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select id="wStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea id="wDesc" class="form-control" rows="2" placeholder="Optional notes…"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════ RECORD PURCHASE MODAL ═══════════════ --}}
<div class="modal fade" id="purchaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-cart-plus me-2"></i>Record Purchase — Stock In</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="purchaseForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Weft Item <span class="text-danger">*</span></label>
                            <select id="pWeft" class="form-select" required onchange="showCurrentStock()">
                                <option value="">— Choose Weft —</option>
                                @foreach($allWeftItems as $w)
                                    <option value="{{ $w->id }}" data-balance="{{ $w->current_balance }}">
                                        {{ $w->weft_code }} — {{ $w->weft_type }}
                                        {{ $w->count ? '('.$w->count.'s)' : '' }}
                                        {{ $w->color ? '/ '.$w->color : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="currentStockHint" class="mt-1 small text-muted"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                            <select id="pSupplier" class="form-select" required>
                                <option value="">— Choose Supplier —</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Invoice No</label>
                            <input type="text" id="pInvoice" class="form-control" placeholder="INV-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" id="pDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantity (kg) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" id="pQty" class="form-control" step="0.001" min="0.001" oninput="calcTotal()" required placeholder="0.000">
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Price / kg (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" id="pPrice" class="form-control" step="0.01" min="0" oninput="calcTotal()" placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Total Amount (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" id="pTotal" class="form-control bg-light" readonly placeholder="auto">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Notes</label>
                            <input type="text" id="pNotes" class="form-control" placeholder="Optional…">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i> Record Purchase</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════ PURCHASE HISTORY MODAL ═══════════════ --}}
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="historyTitle">Purchase History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="historyBody">
                <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';

// ── New Weft Item ──
function openAddWeft() {
    document.getElementById('weftModalTitle').innerHTML = '<i class="fas fa-plus me-2"></i>New Weft Item';
    document.getElementById('weftId').value = '';
    document.getElementById('weftForm').reset();
    document.getElementById('wStatus').value = 'active';
    new bootstrap.Modal(document.getElementById('weftModal')).show();
}

function editWeft(id) {
    document.getElementById('weftModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Weft Item';
    $.get(`/weft-inventory/${id}/edit-data`, function(d) {
        document.getElementById('weftId').value    = d.id;
        document.getElementById('wCode').value     = d.weft_code;
        document.getElementById('wType').value     = d.weft_type;
        document.getElementById('wQuality').value  = d.quality  || '';
        document.getElementById('wCount').value    = d.count    || '';
        document.getElementById('wColor').value    = d.color    || '';
        document.getElementById('wSupplier').value = d.supplier_id || '';
        document.getElementById('wOpening').value  = d.opening_balance;
        document.getElementById('wDesc').value     = d.description || '';
        document.getElementById('wStatus').value   = d.status;
        new bootstrap.Modal(document.getElementById('weftModal')).show();
    });
}

document.getElementById('weftForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const id  = document.getElementById('weftId').value;
    const url = id ? `/weft-inventory/${id}` : '/weft-inventory';
    const data = {
        _token: CSRF,
        weft_code:       document.getElementById('wCode').value,
        weft_type:       document.getElementById('wType').value,
        quality:         document.getElementById('wQuality').value,
        count:           document.getElementById('wCount').value,
        color:           document.getElementById('wColor').value,
        supplier_id:     document.getElementById('wSupplier').value,
        opening_balance: document.getElementById('wOpening').value,
        unit:            document.getElementById('wUnit').value,
        description:     document.getElementById('wDesc').value,
        status:          document.getElementById('wStatus').value,
    };
    if (id) data._method = 'PUT';
    $.post(url, data, function(r) {
        if (r.success) {
            Swal.fire({ icon:'success', text: r.message, timer:1500, showConfirmButton:false })
                .then(() => location.reload());
        } else { Swal.fire('Error', r.message, 'error'); }
    }).fail(xhr => Swal.fire('Error', xhr.responseJSON?.message || 'Save failed.', 'error'));
});

// ── Purchase ──
function openPurchase() {
    document.getElementById('purchaseForm').reset();
    document.getElementById('pDate').value = new Date().toISOString().slice(0,10);
    document.getElementById('currentStockHint').textContent = '';
    new bootstrap.Modal(document.getElementById('purchaseModal')).show();
}

function openPurchaseFor(id) {
    openPurchase();
    setTimeout(() => {
        document.getElementById('pWeft').value = id;
        showCurrentStock();
    }, 100);
}

function showCurrentStock() {
    const sel = document.getElementById('pWeft');
    const opt = sel.options[sel.selectedIndex];
    const bal = opt?.dataset?.balance;
    const hint = document.getElementById('currentStockHint');
    hint.textContent = bal !== undefined ? `Current stock: ${parseFloat(bal).toFixed(2)} kg` : '';
}

function calcTotal() {
    const qty   = parseFloat(document.getElementById('pQty').value)   || 0;
    const price = parseFloat(document.getElementById('pPrice').value) || 0;
    document.getElementById('pTotal').value = qty && price ? (qty * price).toFixed(2) : '';
}

document.getElementById('purchaseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    $.post('/weft-inventory/purchase', {
        _token:         CSRF,
        weft_master_id: document.getElementById('pWeft').value,
        supplier_id:    document.getElementById('pSupplier').value,
        quantity:       document.getElementById('pQty').value,
        price_per_kg:   document.getElementById('pPrice').value,
        purchase_date:  document.getElementById('pDate').value,
        invoice_no:     document.getElementById('pInvoice').value,
        notes:          document.getElementById('pNotes').value,
    }, function(r) {
        if (r.success) {
            Swal.fire({ icon:'success', text: r.message, timer:1500, showConfirmButton:false })
                .then(() => location.reload());
        } else { Swal.fire('Error', r.message, 'error'); }
    }).fail(xhr => Swal.fire('Error', xhr.responseJSON?.message || 'Failed.', 'error'));
});

// ── History ──
function viewHistory(id, code) {
    document.getElementById('historyTitle').textContent = `Purchase History — ${code}`;
    document.getElementById('historyBody').innerHTML =
        '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
    new bootstrap.Modal(document.getElementById('historyModal')).show();

    $.get(`/weft-inventory/${id}/purchases`, function(rows) {
        if (!rows.length) {
            document.getElementById('historyBody').innerHTML =
                '<p class="text-center text-muted py-3">No purchases recorded yet.</p>';
            return;
        }
        let totQty = 0, totAmt = 0;
        let html = `<div class="table-responsive">
            <table class="table table-sm table-hover align-middle">
            <thead class="table-light"><tr>
                <th>Date</th><th>Invoice</th><th>Supplier</th>
                <th class="text-end">Qty (kg)</th>
                <th class="text-end">₹/kg</th>
                <th class="text-end">Total (₹)</th>
                <th>Notes</th>
            </tr></thead><tbody>`;
        rows.forEach(r => {
            const qty = parseFloat(r.quantity);
            const amt = r.total_amount ? parseFloat(r.total_amount) : 0;
            totQty += qty; totAmt += amt;
            html += `<tr>
                <td>${r.purchase_date}</td>
                <td>${r.invoice_no || '—'}</td>
                <td>${r.supplier?.name || '—'}</td>
                <td class="text-end">${qty.toFixed(3)}</td>
                <td class="text-end">${r.price_per_kg ? '₹'+parseFloat(r.price_per_kg).toFixed(2) : '—'}</td>
                <td class="text-end">${amt ? '₹'+amt.toFixed(2) : '—'}</td>
                <td>${r.notes || '—'}</td>
            </tr>`;
        });
        html += `</tbody><tfoot class="table-light fw-semibold"><tr>
            <td colspan="3" class="text-end">Total:</td>
            <td class="text-end">${totQty.toFixed(3)} kg</td>
            <td></td>
            <td class="text-end">${totAmt ? '₹'+totAmt.toFixed(2) : '—'}</td>
            <td></td>
        </tr></tfoot></table></div>`;
        document.getElementById('historyBody').innerHTML = html;
    });
}

$(function () { initDT('weftTable', { order:[[0,'asc']], columnDefs:[{orderable:false,targets:[-1,-2]}] }); });
</script>
@endpush
