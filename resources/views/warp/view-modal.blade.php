{{-- resources/views/warp/view-modal.blade.php --}}
<div class="row">
    <div class="col-md-6">
        <h6 class="border-bottom pb-2">Warp Information</h6>
        <table class="table table-borderless">
            <tr><th>Warp Number:</th><td><strong>{{ $warp->warp_no }}</strong></td></tr>
            <tr><th>Warp Man:</th><td>{{ $warp->warpMan->name ?? 'N/A' }} ({{ $warp->warpMan->experience_years ?? 0 }} yrs)</td></tr>
            <tr><th>Design:</th><td>{{ $warp->design->name ?? 'N/A' }} ({{ $warp->design->code ?? 'N/A' }})</td></tr>
            <tr><th>Beam Paper Weight:</th><td>{{ number_format($warp->beam_paper_weight, 2) }} kg</td></tr>
            <tr><th>Total Weight:</th><td>{{ number_format($warp->total_weight, 2) }} kg</td></tr>
            <tr><th>Warp Weight:</th><td>{{ number_format($warp->warp_weight, 2) }} kg</td></tr>
            <tr><th>Total Meters:</th><td>{{ number_format($warp->total_meters, 2) }} meters</td></tr>
            <tr><th>Date & Time:</th><td>{{ $warp->date }} at {{ $warp->time }}</td></tr>
        </table>
    </div>
    <div class="col-md-6">
        <h6 class="border-bottom pb-2">Production Summary</h6>
        <table class="table table-borderless">
            <tr><th>Total Weft Given:</th><td>{{ number_format($totalWeftGiven, 2) }} kg</td></tr>
            <tr><th>Total Production:</th><td>{{ number_format($totalProduction, 2) }} meters</td></tr>
            <tr><th>Total Production Weight:</th><td>{{ number_format($totalProductionWeight, 2) }} kg</td></tr>
            <tr><th>Remaining Meters:</th>
                <td>
                    @if($remainingMeters > 0)
                        <span class="text-warning">{{ number_format($remainingMeters, 2) }} meters</span>
                    @else
                        <span class="text-success">Completed</span>
                    @endif
                 </td>
            </tr>
            <tr><th>Status:</th>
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
            <tr><th>Completion:</th>
                <td>
                    @php
                        $completionPercentage = $warp->total_meters > 0 ? ($totalProduction / $warp->total_meters) * 100 : 0;
                    @endphp
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $completionPercentage }}%" 
                             aria-valuenow="{{ $completionPercentage }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($completionPercentage, 1) }}%
                        </div>
                    </div>
                 </td>
            </tr>
        </table>
    </div>
</div>

@if($warp->weftEntries->count() > 0)
    <hr>
    <h6 class="mt-3">Weft Entry History</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover">
            <thead>
                <tr><th>Date</th><th>Time</th><th>Loom Man</th><th>Weft (KGS)</th><th>Notes</th></tr>
            </thead>
            <tbody>
                @foreach($warp->weftEntries as $entry)
                <tr>
                    <td>{{ $entry->date }}</td>
                    <td>{{ $entry->time }}</td>
                    <td>{{ $entry->loomMan->name ?? 'N/A' }}</td>
                    <td>{{ number_format($entry->weft_kgs, 2) }}</td>
                    <td>{{ $entry->notes ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@if($warp->productions->count() > 0)
    <hr>
    <h6 class="mt-3">Production History</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover">
            <thead>
                <tr><th>Date</th><th>Time</th><th>Loom Man</th><th>Loom No</th><th>Quantity (m)</th><th>Weight (kg)</th></tr>
            </thead>
            <tbody>
                @foreach($warp->productions as $production)
                <tr>
                    <td>{{ $production->date }}</td>
                    <td>{{ $production->time }}</td>
                    <td>{{ $production->loomMan->name ?? 'N/A' }}</td>
                    <td>{{ $production->loom_number }}</td>
                    <td>{{ number_format($production->quantity, 2) }}</td>
                    <td>{{ number_format($production->weight, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif