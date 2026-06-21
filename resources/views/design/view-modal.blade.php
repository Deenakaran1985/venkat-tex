{{-- resources/views/design/view-modal.blade.php --}}
<div class="row">
    <div class="col-md-6">
        <table class="table table-borderless">
            <tr><th>Design Name:</th><td><strong>{{ $design->name }}</strong></td></tr>
            <tr><th>Design Code:</th><td><span class="badge bg-primary">{{ $design->code }}</span></td></tr>
            <tr><th>Meters per KG:</th><td>{{ number_format($design->meters_per_kg, 2) }} meters</td></tr>
            <tr><th>Weight per Meter:</th><td>{{ number_format($design->weight_per_meter, 3) }} kg</td></tr>
        </table>
    </div>
    <div class="col-md-6">
        <table class="table table-borderless">
            <tr><th>Description:</th><td>{{ $design->description ?: 'No description provided' }}</td></tr>
            <tr><th>Total Warps:</th><td><span class="badge bg-info">{{ $design->warps->count() }}</span> warps</td></tr>
            <tr><th>Created At:</th><td>{{ $design->created_at->format('d M Y, h:i A') }}</td></tr>
            <tr><th>Last Updated:</th><td>{{ $design->updated_at->format('d M Y, h:i A') }}</td></tr>
        </table>
    </div>
</div>

@if($design->warps->count() > 0)
    <hr>
    <h6 class="mt-3">Associated Warps (Last 5)</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover">
            <thead>
                <tr><th>Warp No</th><th>Warp Man</th><th>Total Meters</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($design->warps->take(5) as $warp)
                <tr>
                    <td>{{ $warp->warp_no }}</td>
                    <td>{{ $warp->warpMan->name ?? 'N/A' }}</td>
                    <td>{{ number_format($warp->total_meters, 2) }} m</td>
                    <td>{{ $warp->date }}</td>
                    <td>
                        @if($warp->status == 'completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif($warp->status == 'with_loom')
                            <span class="badge bg-info">With Loom</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($design->warps->count() > 5)
        <div class="text-center">
            <small class="text-muted">Showing 5 of {{ $design->warps->count() }} warps</small>
        </div>
    @endif
@else
    <hr>
    <div class="alert alert-info text-center mb-0">
        <i class="fas fa-info-circle"></i> No warps created with this design yet.
    </div>
@endif

<div class="row mt-3">
    <div class="col-md-6">
        <div class="alert alert-success">
            <strong>Production Calculation:</strong><br>
            With 1 KG of yarn, you can produce <strong>{{ number_format($design->meters_per_kg, 2) }} meters</strong>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-info">
            <strong>Fabric Weight:</strong><br>
            Per meter weight: <strong>{{ number_format($design->weight_per_meter, 3) }} kg</strong>
        </div>
    </div>
</div>