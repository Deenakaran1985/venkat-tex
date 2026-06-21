{{-- resources/views/reports/production.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Production Report</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <label>Filter Type</label>
                    <select name="filter" class="form-control" onchange="this.form.submit()">
                        <option value="daily" {{ $filter == 'daily' ? 'selected' : '' }}>Today</option>
                        <option value="weekly" {{ $filter == 'weekly' ? 'selected' : '' }}>This Week</option>
                        <option value="monthly" {{ $filter == 'monthly' ? 'selected' : '' }}>This Month</option>
                        <option value="custom" {{ $filter == 'custom' ? 'selected' : '' }}>Custom Range</option>
                    </select>
                </div>
                @if($filter == 'custom')
                <div class="col-md-3">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-3">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Apply Filter</button>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Total Production (m)</h6>
                    <h3>{{ number_format($summary['total_quantity'], 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Total Weight (kg)</h6>
                    <h3>{{ number_format($summary['total_weight'], 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Total Entries</h6>
                    <h3>{{ $summary['total_entries'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Unique Warps</h6>
                    <h3>{{ $summary['unique_warps'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Loom Men -->
    <div class="card mb-4">
        <div class="card-header">Top 5 Loom Men</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr><th>Loom Man</th><th>Total Production (m)</th></tr>
                    </thead>
                    <tbody>
                        @foreach($topLoomMen as $loomMan)
                        <tr>
                            <td>{{ $loomMan->loomMan->name ?? 'N/A' }}</td>
                            <td>{{ number_format($loomMan->total_quantity, 2) }} m</td>
                        </table>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Productions Table -->
    <div class="card">
        <div class="card-header">Production Details</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="reportTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Warp No</th>
                            <th>Loom Man</th>
                            <th>Loom No</th>
                            <th>Quantity (m)</th>
                            <th>Weight (kg)</th>
                            <th>Date</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productions as $production)
                        <tr>
                            <td>{{ $production->id }}</td>
                            <td>{{ $production->warp->warp_no ?? 'N/A' }}<br>
                                <small>{{ $production->warp->design->name ?? '' }}</small>
                            </td>
                            <td>{{ $production->loomMan->name ?? 'N/A' }}</td>
                            <td>{{ $production->loom_number }}</td>
                            <td>{{ number_format($production->quantity, 2) }}</td>
                            <td>{{ number_format($production->weight, 2) }}</td>
                            <td>{{ $production->date }}</td>
                            <td>{{ $production->time }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $productions->links() }}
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