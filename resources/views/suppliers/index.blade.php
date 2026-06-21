{{-- resources/views/suppliers/index.blade.php --}}
@extends('layouts.app-test')
@section('page-title', 'Suppliers')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Suppliers</h1>
            <p class="text-muted small mb-0">Manage weft yarn and cone suppliers</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#supplierModal" onclick="openAdd()">
            <i class="fas fa-plus me-1"></i> Add Supplier
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="supplierTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>GST No</th>
                            <th>Purchases</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suppliers as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $s->name }}</strong><br><small class="text-muted">{{ Str::limit($s->address, 40) }}</small></td>
                            <td>{{ $s->phone ?: '—' }}</td>
                            <td>{{ $s->email ?: '—' }}</td>
                            <td>{{ $s->gst_no ?: '—' }}</td>
                            <td><span class="badge bg-secondary">{{ $s->weft_purchases_count }}</span></td>
                            <td>
                                @if($s->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="openEdit({{ $s->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteSupplier({{ $s->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $suppliers->links() }}</div>
        </div>
    </div>
</div>

{{-- Add / Edit Modal --}}
<div class="modal fade" id="supplierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="supplierModalTitle">Add Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="supplierForm">
                <div class="modal-body">
                    <input type="hidden" id="supplierId">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" id="sName" class="form-control" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" id="sPhone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" id="sEmail" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3 mt-2">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea id="sAddress" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">GST No</label>
                            <input type="text" id="sGst" class="form-control text-uppercase">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select id="sStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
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
@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';

function openAdd() {
    document.getElementById('supplierModalTitle').textContent = 'Add Supplier';
    document.getElementById('supplierId').value = '';
    document.getElementById('supplierForm').reset();
}

function openEdit(id) {
    document.getElementById('supplierModalTitle').textContent = 'Edit Supplier';
    $.get(`/suppliers/${id}/edit-data`, function(d) {
        document.getElementById('supplierId').value = d.id;
        document.getElementById('sName').value    = d.name;
        document.getElementById('sPhone').value   = d.phone || '';
        document.getElementById('sEmail').value   = d.email || '';
        document.getElementById('sAddress').value = d.address || '';
        document.getElementById('sGst').value     = d.gst_no || '';
        document.getElementById('sStatus').value  = d.status;
        new bootstrap.Modal(document.getElementById('supplierModal')).show();
    });
}

document.getElementById('supplierForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const id  = document.getElementById('supplierId').value;
    const url = id ? `/suppliers/${id}` : '/suppliers';
    const data = {
        _token: CSRF, name: document.getElementById('sName').value,
        phone: document.getElementById('sPhone').value, email: document.getElementById('sEmail').value,
        address: document.getElementById('sAddress').value, gst_no: document.getElementById('sGst').value,
        status: document.getElementById('sStatus').value,
    };
    if (id) data._method = 'PUT';

    $.post(url, data, function(r) {
        if (r.success) {
            Swal.fire({ icon:'success', title:'Saved!', text: r.message, timer: 1500, showConfirmButton: false })
                .then(() => location.reload());
        } else { Swal.fire('Error', r.message, 'error'); }
    }).fail(xhr => Swal.fire('Error', xhr.responseJSON?.message || 'Save failed.', 'error'));
});

function deleteSupplier(id) {
    Swal.fire({ title:'Delete supplier?', icon:'warning', showCancelButton:true, confirmButtonColor:'#dc3545' })
        .then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url:`/suppliers/${id}`, method:'POST', data:{ _token:CSRF, _method:'DELETE' },
                success(r) {
                    if (r.success) { Swal.fire({ icon:'success', text: r.message, timer:1500, showConfirmButton:false }).then(()=>location.reload()); }
                    else Swal.fire('Error', r.message, 'error');
                },
                error(xhr) { Swal.fire('Error', xhr.responseJSON?.message||'Delete failed.','error'); }
            });
        });
}
</script>
@endpush
