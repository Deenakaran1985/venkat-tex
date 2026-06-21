{{-- resources/views/productions/details-modal.blade.php --}}
<div class="row">
    <div class="col-md-6">
        <h6 class="border-bottom pb-2 mb-3 text-primary">Production Information</h6>
        <table class="table table-bordered table-sm">
            <tr>
                <th width="40%">Production ID:</th>
                <td><strong>{{ $production->id }}</strong></td>
            </tr>
            <tr>
                <th>Date & Time:</th>
                <td>{{ $production->date }} at {{ $production->time }}</td>
            </tr>
            <tr>
                <th>Loom Man:</th>
                <td>{{ $production->loomMan->name ?? 'N/A' }} ({{ $production->loomMan->experience_years ?? 0 }} yrs exp)</td>
            </tr>
            <tr>
                <th>Loom Number:</th>
                <td><span class="badge bg-info">{{ $production->loom_number }}</span></td>
            </tr>
            <tr>
                <th>Quantity Produced:</th>
                <td><strong class="text-success">{{ number_format($production->quantity, 2) }} meters</strong></td>
            </tr>
            <tr>
                <th>Weight Produced:</th>
                <td><strong class="text-info">{{ number_format($production->weight, 2) }} kg</strong></td>
            </tr>
        </table>
    </div>
    
    <div class="col-md-6">
        <h6 class="border-bottom pb-2 mb-3 text-primary">Warp Information</h6>
        <table class="table table-bordered table-sm">
            <tr>
                <th width="40%">Warp Number:</th>
                <td><strong>{{ $production->warp->warp_no ?? 'N/A' }}</strong></td>
            </tr>
            <tr>
                <th>Beam Number:</th>
                <td>{{ $production->warp->beam_no ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Design:</th>
                <td>{{ $production->warp->design->name ?? 'N/A' }} 
                    <small class="text-muted">({{ $production->warp->design->code ?? 'N/A' }})</small>
                </td>
            </tr>
            <tr>
                <th>Warp Man:</th>
                <td>{{ $production->warp->warpMan->name ?? 'N/A' }} 
                    <small class="text-muted">({{ $production->warp->warpMan->experience_years ?? 0 }} yrs)</small>
                </td>
            </tr>
            <tr>
                <th>Total Warp Meters:</th>
                <td>{{ number_format($production->warp->total_meters ?? 0, 2) }} m
                    <br><small>Beam: {{ number_format($production->warp->beam_weight ?? 0, 2) }} kg | 
                           Paper: {{ number_format($production->warp->paper_weight ?? 0, 2) }} kg |
                           Warp: {{ number_format($production->warp->warp_weight ?? 0, 2) }} kg</small>
                </td>
            </tr>
            <tr>
                <th>Warp Status:</th>
                <td>
                    @php $status = $production->warp->status ?? 'pending'; @endphp
                    @if($status == 'completed')
                        <span class="badge bg-success">Completed</span>
                        @if($production->warp->completed_at)
                            <br><small>on {{ date('d M Y', strtotime($production->warp->completed_at)) }}</small>
                        @endif
                    @elseif($status == 'with_loom')
                        <span class="badge bg-info">With Loom</span>
                    @else
                        <span class="badge bg-warning">Pending</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <h6 class="border-bottom pb-2 mb-3 text-success">Production Summary for this Warp</h6>
        <div class="row">
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center py-2">
                        <small>Total Weft Given</small>
                        <h4 class="mb-0">{{ number_format($totalWeftGiven ?? 0, 2) }} kg</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center py-2">
                        <small>Total Production</small>
                        <h4 class="mb-0">{{ number_format($totalProductionForWarp ?? 0, 2) }} m</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center py-2">
                        <small>Remaining Meters</small>
                        <h4 class="mb-0">{{ number_format($remainingMeters ?? 0, 2) }} m</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center py-2">
                        <small>Completion</small>
                        <h4 class="mb-0">{{ number_format($completionPercentage ?? 0, 1) }}%</h4>
                        <div class="progress mt-1" style="height: 4px;">
                            <div class="progress-bar bg-light" style="width: {{ $completionPercentage ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($production->warp && $production->warp->productions && $production->warp->productions->count() > 1)
<div class="row mt-3">
    <div class="col-md-12">
        <h6 class="border-bottom pb-2 mb-3 text-info">All Productions for Warp: {{ $production->warp->warp_no }}</h6>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Loom Man</th>
                        <th>Loom No</th>
                        <th>Quantity (m)</th>
                        <th>Weight (kg)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($production->warp->productions->sortByDesc('date')->sortByDesc('time') as $prod)
                    <tr>
                        <td>{{ $prod->date }}</td>
                        <td>{{ $prod->time }}</td>
                        <td>{{ $prod->loomMan->name ?? 'N/A' }}</td>
                        <td>{{ $prod->loom_number }}</td>
                        <td>{{ number_format($prod->quantity, 2) }} m</small></td>
                        <td>{{ number_format($prod->weight, 2) }} kg</small></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@if($production->warp && $production->warp->weftEntries && $production->warp->weftEntries->count() > 0)
<div class="row mt-3">
    <div class="col-md-12">
        <h6 class="border-bottom pb-2 mb-3 text-warning">Weft Entry History</h6>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Loom Man</th>
                        <th>Weft (kg)</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($production->warp->weftEntries->sortByDesc('date')->sortByDesc('time') as $weft)
                    <tr>
                        <td>{{ $weft->date }}</td>
                        <td>{{ $weft->time }}</td>
                        <td>{{ $weft->loomMan->name ?? 'N/A' }}</td>
                        <td>{{ number_format($weft->weft_kgs, 2) }} kg</small></td>
                        <td>{{ $weft->notes ?? '-' }}</small></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif