{{-- resources/views/warp/weft-modal.blade.php --}}
<form id="weftForm" action="{{ route('warps.weft-store', $warp->id) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Warp Number</label>
        <input type="text" class="form-control" value="{{ $warp->warp_no }}" readonly>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Select Loom Man <span class="text-danger">*</span></label>
        <select name="loom_man_id" class="form-control" required>
            <option value="">Select Loom Man</option>
            @foreach($loomMen as $loomMan)
                <option value="{{ $loomMan->id }}">{{ $loomMan->name }} ({{ $loomMan->number_of_looms }} looms)</option>
            @endforeach
        </select>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Weft (KGS) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="weft_kgs" class="form-control" required>
        <small class="text-muted">Enter the amount of weft yarn given to loom man</small>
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
    
    <div class="alert alert-info">
        <strong>Warp Info:</strong> Total Meters: {{ number_format($warp->total_meters, 2) }} m | Status: {{ ucfirst($warp->status) }}
    </div>
    
    <div class="modal-footer px-0 pb-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Weft Entry</button>
    </div>
</form>

<script>
    $('#weftForm').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        
        $('#loading').addClass('active');
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#weftModal').modal('hide');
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
</script>