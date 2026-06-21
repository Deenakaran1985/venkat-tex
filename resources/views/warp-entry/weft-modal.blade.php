{{-- resources/views/warp-entry/weft-modal.blade.php --}}
<form id="weftForm" action="{{ route('warps.weft-store', $warp->id) }}" method="POST">
    @csrf
    <div class="modal-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Warp:</strong> {{ $warp->warp_no }} |
            <strong>Beam:</strong> {{ $warp->beam_no ?? 'N/A' }} |
            <strong>Total Meters:</strong> {{ number_format($warp->total_meters ?? 0, 2) }} m |
            <strong>Weft Balance:</strong>
            <span class="badge bg-success">{{ number_format($warp->weft_balance ?? 0, 2) }} kg</span>
        </div>

        @if($warp->assignedLoomMan)
        <div class="alert alert-secondary py-2">
            <i class="fas fa-user me-1"></i>
            <strong>Assigned Loom Person:</strong> {{ $warp->assignedLoomMan->name }}
            &nbsp;|&nbsp; <strong>Looms:</strong> {{ $warp->assignedLoomMan->number_of_looms }}
        </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Loom Person <span class="text-danger">*</span></label>
            <select name="loom_man_id" class="form-control" required>
                <option value="">Select Loom Person</option>
                @foreach($loomMen as $loomMan)
                    <option value="{{ $loomMan->id }}"
                        {{ $warp->assigned_loom_man_id == $loomMan->id ? 'selected' : '' }}>
                        {{ $loomMan->name }} ({{ $loomMan->number_of_looms }} looms)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Weft Weight (kg) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="weft_kgs" class="form-control"
                       placeholder="Enter weft quantity in KG" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Weft Color</label>
                <input type="text" name="color" class="form-control" placeholder="e.g. Red, White, Navy Blue">
                <small class="text-muted">Enter the color of the weft yarn</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Time <span class="text-danger">*</span></label>
                <input type="time" name="time" class="form-control" value="{{ date('H:i') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Add Weft Entry</button>
    </div>
</form>

<script>
$('#weftForm').on('submit', function(e) {
    e.preventDefault();
    $('#loading').addClass('active');
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function(res) {
            $('#loading').removeClass('active');
            if (res.success) {
                $('#weftModal').modal('hide');
                Swal.fire('Success!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error: function(xhr) {
            $('#loading').removeClass('active');
            let errs = xhr.responseJSON?.errors;
            let msg  = errs ? Object.values(errs).map(e => e[0]).join('\n') : (xhr.responseJSON?.message || 'Something went wrong');
            Swal.fire('Validation Error!', msg, 'error');
        }
    });
});
</script>
