{{-- resources/views/warp-entry/view-modal.blade.php --}}
<div class="row">
    <div class="col-md-6">
        <h6 class="border-bottom pb-2 mb-3">Warp Information</h6>
        <table class="table table-bordered table-sm">
            <tr>
                <th width="40%">Warp Number:</th>
                <td><strong>{{ $warp->warp_no }}</strong></td>
            </tr>
            <tr>
                <th>Beam Number:</th>
                <td>{{ $warp->beam_no ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Warp Man:</th>
                <td>{{ $warp->warpMan->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Design:</th>
                <td>{{ $warp->design->name ?? 'N/A' }} ({{ $warp->design->code ?? 'N/A' }})</td>
            </tr>
            <tr>
                <th>Surrender Date:</th>
                <td>{{ $warp->date ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Surrender Time:</th>
                <td>{{ $warp->time ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Status:</th>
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
        </table>
    </div>

    <div class="col-md-6">
        <h6 class="border-bottom pb-2 mb-3">Weight Details</h6>
        <table class="table table-bordered table-sm">
            <tr>
                <th width="40%">Beam Weight:</th>
                <td>{{ number_format($warp->beam_weight ?? 0, 2) }} kg</td>
            </tr>
            <tr>
                <th>Paper Weight:</th>
                <td>{{ number_format($warp->paper_weight ?? 0, 2) }} kg</td>
            </tr>
            <tr>
                <th>Warp Weight:</th>
                <td>{{ number_format($warp->warp_weight ?? 0, 2) }} kg</td>
            </tr>
            <tr>
                <th>Total Weight:</th>
                <td><strong>{{ number_format($warp->total_weight ?? 0, 2) }} kg</strong></td>
            </tr>
            <tr>
                <th>Total Meters:</th>
                <td><strong>{{ number_format($warp->total_meters ?? 0, 2) }} m</strong></td>
            </tr>
        </table>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <h6 class="border-bottom pb-2 mb-3">Production Summary</h6>
        <div class="row">
            <div class="col-md-3">
                <div class="alert alert-info mb-2">
                    <small>Total Weft Given</small>
                    <h5 class="mb-0">{{ number_format($totalWeftGiven ?? 0, 2) }} kg</h5>
                </div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-success mb-2">
                    <small>Total Production</small>
                    <h5 class="mb-0">{{ number_format($totalProduction ?? 0, 2) }} m</h5>
                </div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-warning mb-2">
                    <small>Remaining Meters</small>
                    <h5 class="mb-0">{{ number_format($remainingMeters ?? 0, 2) }} m</h5>
                </div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-secondary mb-2">
                    <small>Total Prod. Weight</small>
                    <h5 class="mb-0">{{ number_format($totalProductionWeight ?? 0, 2) }} kg</h5>
                </div>
            </div>
        </div>

        @if(isset($completionPercentage))
        <div class="mt-2">
            <small>Completion Progress</small>
            <div class="progress">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ min($completionPercentage,100) }}%">
                    {{ number_format($completionPercentage, 1) }}%
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Weft analysis — only shown when warp is completed --}}
@if($warp->status == 'completed')
@php
    $warpWeight          = $warp->warp_weight ?? 0;
    $weftUsedInProd      = ($totalProductionWeight ?? 0) - $warpWeight;
    $remainingWeft       = ($totalWeftGiven ?? 0) - max($weftUsedInProd, 0);
@endphp
<div class="row mt-3">
    <div class="col-md-12">
        <div class="card border-success">
            <div class="card-header bg-success text-white py-2">
                <i class="fas fa-check-circle me-1"></i>
                Weft Analysis — Warp Completed
            </div>
            <div class="card-body py-2">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="border rounded p-2">
                            <small class="text-muted d-block">Total Weft Given</small>
                            <strong class="fs-5">{{ number_format($totalWeftGiven ?? 0, 3) }} kg</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-2">
                            <small class="text-muted d-block">Warp Weight</small>
                            <strong class="fs-5">{{ number_format($warpWeight, 3) }} kg</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-2 border-primary">
                            <small class="text-muted d-block">Weft in Production
                                <span class="text-muted fw-normal">(prod.wt − warp.wt)</span>
                            </small>
                            <strong class="fs-5 text-primary">{{ number_format(max($weftUsedInProd, 0), 3) }} kg</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-2 {{ $remainingWeft > 0 ? 'border-warning' : 'border-secondary' }}">
                            <small class="text-muted d-block">Remaining Weft
                                <span class="text-muted fw-normal">(to accumulate)</span>
                            </small>
                            <strong class="fs-5 {{ $remainingWeft > 0 ? 'text-warning' : 'text-secondary' }}">
                                {{ number_format(max($remainingWeft, 0), 3) }} kg
                            </strong>
                        </div>
                    </div>
                </div>
                @if($remainingWeft > 0)
                <div class="alert alert-warning mt-2 mb-0 py-1 small">
                    <i class="fas fa-info-circle me-1"></i>
                    <strong>{{ number_format($remainingWeft, 3) }} kg</strong> remaining weft should be accumulated — transfer to next warp or return to inventory.
                </div>
                @endif
                @if($warp->weft_closing_balance)
                <div class="alert alert-info mt-2 mb-0 py-1 small">
                    <i class="fas fa-box me-1"></i>
                    Recorded closing balance: <strong>{{ number_format($warp->weft_closing_balance, 3) }} kg</strong>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

@if($warp->weftEntries && $warp->weftEntries->count() > 0)
<div class="row mt-4">
    <div class="col-md-12">
        <h6 class="border-bottom pb-2 mb-3">Weft Entry History</h6>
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
                    @foreach($warp->weftEntries as $entry)
                    <tr>
                        <td>{{ $entry->date }}</td>
                        <td>{{ $entry->time }}</td>
                        <td>{{ $entry->loomMan->name ?? 'N/A' }}</td>
                        <td>{{ number_format($entry->weft_kgs, 3) }}</td>
                        <td>{{ $entry->notes ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-semibold">
                    <tr>
                        <td colspan="3" class="text-end">Total:</td>
                        <td>{{ number_format($totalWeftGiven ?? 0, 3) }} kg</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endif

@if($warp->productions && $warp->productions->count() > 0)
<div class="row mt-4">
    <div class="col-md-12">
        <h6 class="border-bottom pb-2 mb-3">Production History</h6>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Slip No</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Loom Man</th>
                        <th>Loom No</th>
                        <th class="text-center">Pieces</th>
                        <th class="text-center">m/pc</th>
                        <th class="text-center">Total Meters</th>
                        <th class="text-center">Weight (kg)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($warp->productions as $prod)
                    @php
                        $mpc = ($prod->pieces > 0) ? ($prod->quantity / $prod->pieces) : 0;
                    @endphp
                    <tr>
                        <td>
                            @if($prod->slip_number)
                                <span class="badge bg-indigo text-white" style="background:#4f46e5;font-size:0.7rem;letter-spacing:.5px">
                                    {{ $prod->slip_number }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $prod->date }}</td>
                        <td>{{ $prod->time }}</td>
                        <td>{{ $prod->loomMan->name ?? 'N/A' }}</td>
                        <td>{{ $prod->loom_number }}</td>
                        <td class="text-center fw-semibold">{{ $prod->pieces }}</td>
                        <td class="text-center text-muted">{{ number_format($mpc, 4) }}</td>
                        <td class="text-center fw-semibold text-success">{{ number_format($prod->quantity, 2) }}</td>
                        <td class="text-center">{{ number_format($prod->weight, 3) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-semibold">
                    <tr>
                        <td colspan="5" class="text-end">Total:</td>
                        <td class="text-center">{{ $warp->productions->sum('pieces') }}</td>
                        <td></td>
                        <td class="text-center text-success">{{ number_format($totalProduction ?? 0, 2) }} m</td>
                        <td class="text-center">{{ number_format($totalProductionWeight ?? 0, 3) }} kg</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endif
