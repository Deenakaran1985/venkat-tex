{{-- resources/views/warp-entry/close-modal.blade.php --}}
<form id="closeWarpForm" action="{{ route('warps.complete', $warp->id) }}" method="POST">
    @csrf
    <div class="modal-body">

        {{-- Summary --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card border-0 bg-light h-100">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-3">Warp Details</h6>
                        <dl class="row mb-0 small">
                            <dt class="col-6">Warp No</dt>
                            <dd class="col-6"><strong>{{ $warp->warp_no }}</strong></dd>
                            <dt class="col-6">Beam No</dt>
                            <dd class="col-6">{{ $warp->beam_no ?? '—' }}</dd>
                            <dt class="col-6">Warp Person</dt>
                            <dd class="col-6">{{ $warp->warpMan->name ?? '—' }}</dd>
                            <dt class="col-6">Loom Person</dt>
                            <dd class="col-6">
                                @if($warp->assignedLoomMan)
                                    <span class="badge bg-info text-dark">{{ $warp->assignedLoomMan->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </dd>
                            <dt class="col-6">Total Meters (planned)</dt>
                            <dd class="col-6">{{ number_format($warp->total_meters, 2) }} m</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 bg-light h-100">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-3">Production Summary</h6>
                        <dl class="row mb-0 small">
                            <dt class="col-7">Total Produced (m)</dt>
                            <dd class="col-5">
                                <strong class="text-success fs-6">{{ number_format($totalProduced, 2) }}</strong>
                            </dd>
                            <dt class="col-7">Remaining (m)</dt>
                            <dd class="col-5">
                                @php $remaining = $warp->total_meters - $totalProduced; @endphp
                                <span class="{{ $remaining > 0 ? 'text-warning' : 'text-success' }}">
                                    {{ number_format($remaining, 2) }}
                                </span>
                            </dd>
                            <dt class="col-7">Weft Given (kg)</dt>
                            <dd class="col-5">{{ number_format($totalWeftGiven, 2) }}</dd>
                            <dt class="col-7">Current Weft Balance (kg)</dt>
                            <dd class="col-5">
                                <span class="badge bg-{{ ($warp->weft_balance ?? 0) > 0 ? 'success' : 'secondary' }}">
                                    {{ number_format($warp->weft_balance ?? 0, 2) }}
                                </span>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        {{-- Progress bar --}}
        @php
            $pct = $warp->total_meters > 0 ? min(100, ($totalProduced / $warp->total_meters) * 100) : 0;
        @endphp
        <div class="mb-3">
            <label class="form-label small text-muted">Production completion</label>
            <div class="progress" style="height:18px;">
                <div class="progress-bar bg-{{ $pct >= 100 ? 'success' : 'info' }}"
                     style="width: {{ number_format($pct, 1) }}%">
                    {{ number_format($pct, 1) }}%
                </div>
            </div>
        </div>

        @if($pct < 100)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Production is only <strong>{{ number_format($pct, 1) }}%</strong> complete.
            You can still close the warp if needed.
        </div>
        @endif

        {{-- Optional weft closing balance --}}
        <div class="mb-3">
            <label class="form-label">
                Weft Closing Balance (kg)
                <span class="text-muted fw-normal">— optional</span>
            </label>
            <input type="number" step="0.01" min="0" name="weft_closing_balance"
                   class="form-control"
                   placeholder="Enter remaining weft balance returned (if any)"
                   value="{{ $warp->weft_balance > 0 ? number_format($warp->weft_balance, 2, '.', '') : '' }}">
            <small class="text-muted">
                Enter the weft balance returned by the loom person when closing.
                Current balance shown as default.
            </small>
        </div>

        <div class="alert alert-danger mb-0">
            <i class="fas fa-lock me-1"></i>
            <strong>Warning:</strong> Closing a warp is permanent. No further weft entries or
            production records can be added after closing.
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">
            <i class="fas fa-check-circle me-1"></i> Confirm &amp; Close Warp
        </button>
    </div>
</form>

<script>
$('#closeWarpForm').off('submit').on('submit', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Close this Warp?',
        text: 'This will permanently mark the warp as completed. Continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, close it!',
    }).then((result) => {
        if (!result.isConfirmed) return;
        $('#loading').addClass('active');
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#loading').removeClass('active');
                if (res.success) {
                    $('#closeWarpModal').modal('hide');
                    Swal.fire('Closed!', res.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                let msg = xhr.responseJSON?.message || 'Something went wrong';
                Swal.fire('Error!', msg, 'error');
            }
        });
    });
});
</script>
