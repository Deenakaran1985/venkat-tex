{{-- warp-entry/assign-loom-modal.blade.php --}}
<form id="assignLoomForm" action="{{ route('warps.assign-loom', $warp->id) }}" method="POST">
    @csrf
    <div class="modal-body">

        {{-- Warp info bar --}}
        <div class="rounded-3 p-3 mb-3 d-flex flex-wrap gap-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
            <div><span class="text-muted small">Warp No</span><br><strong>{{ $warp->warp_no }}</strong></div>
            <div><span class="text-muted small">Beam No</span><br><strong>{{ $warp->beam_no ?? '—' }}</strong></div>
            <div><span class="text-muted small">Warp Person</span><br><strong>{{ $warp->warpMan->name ?? '—' }}</strong></div>
            <div><span class="text-muted small">Total Meters</span><br><strong>{{ number_format($warp->total_meters, 2) }} m</strong></div>
            <div><span class="text-muted small">Design</span><br><strong>{{ $warp->design->name ?? '—' }}</strong></div>
        </div>

        @if($warp->assignedLoomMan)
        <div class="alert alert-warning py-2 rounded-3 border-0 mb-3" style="background:#fef3c7;color:#92400e;">
            <i class="fas fa-rotate me-1"></i>
            Currently assigned to <strong>{{ $warp->assignedLoomMan->name }}</strong>
            @if($warp->assigned_loom_no)
                — Loom <strong>{{ $warp->assigned_loom_no }}</strong>
            @endif.
            Saving will reassign.
        </div>
        @endif

        <div class="row g-3">
            {{-- Loom Person --}}
            <div class="col-md-7">
                <label class="form-label fw-semibold">Loom Person <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <select name="loom_man_id" id="assign_loom_man_id" class="form-select" required>
                        <option value="">— Choose Loom Person —</option>
                        @foreach($loomMen as $lm)
                            <option value="{{ $lm->id }}"
                                {{ $warp->assigned_loom_man_id == $lm->id ? 'selected' : '' }}>
                                {{ $lm->name }}
                                ({{ $lm->number_of_looms }} {{ Str::plural('loom', $lm->number_of_looms) }})
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-outline-secondary" onclick="toggleAssignQuickAdd()" title="Add New">
                        <i class="fas fa-user-plus"></i>
                    </button>
                </div>
            </div>

            {{-- Loom Number --}}
            <div class="col-md-5">
                <label class="form-label fw-semibold">Loom Number <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                    <input type="text" name="assigned_loom_no" id="assign_loom_no"
                        class="form-control text-uppercase"
                        value="{{ $warp->assigned_loom_no ?? '' }}"
                        placeholder="e.g. L-01" required
                        style="text-transform:uppercase;">
                </div>
                <div class="form-text">Enter the physical loom number (e.g. L-01, LOOM-3)</div>
            </div>
        </div>

        {{-- Quick-add loom person panel --}}
        <div id="assignQuickAddPanel" class="border rounded-3 p-3 mt-3 d-none" style="background:#f8fafc;">
            <p class="mb-2 fw-semibold text-primary small">
                <i class="fas fa-user-plus me-1"></i> Add New Loom Person
            </p>
            <div class="row g-2">
                <div class="col-6">
                    <input type="text" id="aq_loom_name" class="form-control form-control-sm" placeholder="Full Name *">
                </div>
                <div class="col-6">
                    <input type="text" id="aq_loom_phone" class="form-control form-control-sm" placeholder="Phone *">
                </div>
                <div class="col-12">
                    <input type="email" id="aq_loom_email" class="form-control form-control-sm" placeholder="Email (optional)">
                </div>
            </div>
            <div class="mt-2 d-flex gap-2">
                <button type="button" class="btn btn-sm btn-primary" onclick="quickAddAssignLoom()">
                    <i class="fas fa-save"></i> Save
                </button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAssignQuickAdd()">Cancel</button>
            </div>
        </div>

    </div>
    <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary rounded-3 px-4">
            <i class="fas fa-link me-1"></i> Assign &amp; Save
        </button>
    </div>
</form>

<script>
function toggleAssignQuickAdd() {
    $('#assignQuickAddPanel').toggleClass('d-none');
}

function quickAddAssignLoom() {
    const name  = $('#aq_loom_name').val().trim();
    const phone = $('#aq_loom_phone').val().trim();
    const email = $('#aq_loom_email').val().trim();
    if (!name || !phone) {
        Swal.fire('Missing Fields', 'Name and Phone are required.', 'warning');
        return;
    }
    $.ajax({
        url: '{{ route("loom-men.quick-store") }}',
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', name, phone, email },
        success(res) {
            if (res.success) {
                $('#assign_loom_man_id').append(`<option value="${res.id}" selected>${res.name}</option>`);
                toggleAssignQuickAdd();
                $('#aq_loom_name, #aq_loom_phone, #aq_loom_email').val('');
                Swal.fire({ icon: 'success', title: res.message, timer: 1500, showConfirmButton: false });
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error(xhr) {
            const errs = xhr.responseJSON?.errors;
            const msg  = errs ? Object.values(errs).map(e => e[0]).join('\n') : (xhr.responseJSON?.message || 'Error');
            Swal.fire('Error!', msg, 'error');
        }
    });
}

// Auto-uppercase loom number
document.getElementById('assign_loom_no').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});

$('#assignLoomForm').off('submit').on('submit', function(e) {
    e.preventDefault();
    if (!$('#assign_loom_no').val().trim()) {
        Swal.fire('Required', 'Please enter the Loom Number.', 'warning');
        return;
    }
    $('#loading').addClass('active');
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success(res) {
            $('#loading').removeClass('active');
            if (res.success) {
                $('#assignLoomModal').modal('hide');
                Swal.fire({ icon: 'success', title: res.message, timer: 1800, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error(xhr) {
            $('#loading').removeClass('active');
            const msg = xhr.responseJSON?.message || 'Something went wrong';
            Swal.fire('Error!', msg, 'error');
        }
    });
});
</script>
