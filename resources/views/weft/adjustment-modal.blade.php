{{-- resources/views/weft/adjustment-modal.blade.php --}}
<div class="modal fade" id="adjustmentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-exchange-alt me-2"></i> Adjust Weft Between Warps
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="adjustmentForm" action="{{ route('weft.adjustment.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Source Warp:</strong> {{ $sourceWarp->warp_no }} | 
                        <strong>Available Weft Balance:</strong> <span class="badge bg-success">{{ number_format($sourceWarp->weft_balance ?? 0, 2) }} kg</span>
                    </div>
                    
                    <input type="hidden" name="source_warp_id" value="{{ $sourceWarp->id }}">
                    
                    <div class="mb-3">
                        <label class="form-label">Select Target Warp <span class="text-danger">*</span></label>
                        <select name="target_warp_id" class="form-control" required>
                            <option value="">Select Warp</option>
                            @foreach($targetWarps as $warp)
                                <option value="{{ $warp->id }}">
                                    {{ $warp->warp_no }} - {{ $warp->design->name ?? 'N/A' }} 
                                    (Current Balance: {{ number_format($warp->weft_balance ?? 0, 2) }} kg)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Select Loom Man <span class="text-danger">*</span></label>
                        <select name="loom_man_id" class="form-control" required>
                            <option value="">Select Loom Man</option>
                            @foreach($loomMen as $loomMan)
                                <option value="{{ $loomMan->id }}">{{ $loomMan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Adjustment Quantity (kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="adjustment_kgs" class="form-control" placeholder="Enter weft quantity to transfer" required>
                        <small class="text-muted">Maximum available: {{ number_format($sourceWarp->weft_balance ?? 0, 2) }} kg</small>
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
                        <textarea name="notes" class="form-control" rows="2" placeholder="Reason for adjustment..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Confirm Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $('#adjustmentForm').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        
        $('#loading').addClass('active');
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#adjustmentModal').modal('hide');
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
                Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong', 'error');
            }
        });
    });
</script>