{{-- resources/views/reports/warp.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Warp Report</h1>
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Print Report
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Warps</h5>
                    <h2>{{ $summary['total_warps'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Pending</h5>
                    <h2>{{ $summary['pending_warps'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">With Loom</h5>
                    <h2>{{ $summary['with_loom_warps'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Completed</h5>
                    <h2>{{ $summary['completed_warps'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Warps Table -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-thread me-2"></i> All Warps
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="reportTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Warp No</th>
                            <th>Beam No</th>
                            <th>Warp Man</th>
                            <th>Loom Person</th>
                            <th>Design</th>
                            <th>Total Weight</th>
                            <th>Total Meters</th>
                            <th>Weft Given</th>
                            <th>Production</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($warps as $warp)
                        @php
                            $totalWeft = $warp->weftEntries->sum('weft_kgs');
                            $totalProduction = $warp->productions->sum('quantity');
                        @endphp
                        <tr>
                            <td>{{ $warp->id }}</td>
                            <td>{{ $warp->warp_no }}</td>
                            <td>{{ $warp->beam_no ?? 'N/A' }}</td>
                            <td>{{ $warp->warpMan->name ?? 'N/A' }}</td>
                            <td>
                                @if($warp->assignedLoomMan)
                                    <span class="badge bg-info text-dark">{{ $warp->assignedLoomMan->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $warp->design->name ?? 'N/A' }}<br>
                                <small class="text-muted">{{ $warp->design->code ?? '' }}</small>
                            </td>
                            <td>{{ number_format($warp->total_weight, 2) }} kg</td>
                            <td>{{ number_format($warp->total_meters, 2) }} m</td>
                            <td>{{ number_format($totalWeft, 2) }} kg</td>
                            <td>{{ number_format($totalProduction, 2) }} m</td>
                            <td>
                                @if($warp->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($warp->status == 'with_loom')
                                    <span class="badge bg-info">With Loom</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $warp->date }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $warps->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#reportTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [[0, 'desc']]
        });
    });
</script>
@endpush
@endsection