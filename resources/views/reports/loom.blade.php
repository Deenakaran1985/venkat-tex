{{-- resources/views/reports/loom.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3"><i class="fas fa-user-cog me-2"></i> Loom Person Report</h1>
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print me-1"></i> Print Report
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50">Total Loom People</div>
                            <div class="fs-2 fw-bold">{{ $summary['total_loom_men'] }}</div>
                        </div>
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50">Active</div>
                            <div class="fs-2 fw-bold">{{ $summary['active_loom_men'] }}</div>
                        </div>
                        <i class="fas fa-user-check fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50">Total Production Entries</div>
                            <div class="fs-2 fw-bold">{{ number_format($summary['total_productions']) }}</div>
                        </div>
                        <i class="fas fa-industry fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75">Total Meters Produced</div>
                            <div class="fs-2 fw-bold">{{ number_format($summary['total_meters'], 2) }}</div>
                        </div>
                        <i class="fas fa-ruler fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="card bg-secondary text-white h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50">Total Weft Given (kg)</div>
                            <div class="fs-2 fw-bold">{{ number_format($summary['total_weft'], 2) }}</div>
                        </div>
                        <i class="fas fa-weight fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Loom Person Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-table me-2"></i> Loom Person Performance</span>
            <span class="badge bg-secondary">{{ $loomMen->total() }} records</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="loomReportTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Loom Types</th>
                            <th>No. of Looms</th>
                            <th>Experience (yrs)</th>
                            <th>Status</th>
                            <th class="text-end">Productions</th>
                            <th class="text-end">Meters Produced</th>
                            <th class="text-end">Weft Entries</th>
                            <th class="text-end">Weft Given (kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loomMen as $loomMan)
                        @php
                            $metersProduced = $loomMan->productions->sum('quantity');
                            $weftGiven      = $loomMan->weftEntries->sum('weft_kgs');
                        @endphp
                        <tr>
                            <td>{{ $loomMen->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $loomMan->name }}</strong>
                                @if($loomMan->address && $loomMan->address !== 'N/A')
                                    <br><small class="text-muted">{{ $loomMan->address }}</small>
                                @endif
                            </td>
                            <td>{{ $loomMan->phone }}</td>
                            <td>
                                @php
                                    $loomTypes = is_array($loomMan->loom_types)
                                        ? $loomMan->loom_types
                                        : (is_string($loomMan->loom_types) && $loomMan->loom_types !== ''
                                            ? json_decode($loomMan->loom_types, true) ?? []
                                            : []);
                                @endphp
                                @if($loomTypes)
                                    @foreach($loomTypes as $type)
                                        <span class="badge bg-light text-dark border">{{ ucfirst(str_replace('_', ' ', $type)) }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $loomMan->number_of_looms ?? '—' }}</td>
                            <td class="text-center">{{ $loomMan->experience_years ?? 0 }}</td>
                            <td>
                                @if($loomMan->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($loomMan->productions_count) }}</td>
                            <td class="text-end fw-semibold">
                                {{ number_format($metersProduced, 2) }} m
                            </td>
                            <td class="text-end">{{ number_format($loomMan->weft_entries_count) }}</td>
                            <td class="text-end">{{ number_format($weftGiven, 2) }} kg</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No loom people found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($loomMen->count())
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td colspan="7" class="text-end">Totals:</td>
                            <td class="text-end">{{ number_format($loomMen->sum('productions_count')) }}</td>
                            <td class="text-end">{{ number_format($loomMen->sum(fn($l) => $l->productions->sum('quantity')), 2) }} m</td>
                            <td class="text-end">{{ number_format($loomMen->sum('weft_entries_count')) }}</td>
                            <td class="text-end">{{ number_format($loomMen->sum(fn($l) => $l->weftEntries->sum('weft_kgs')), 2) }} kg</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>

            <div class="mt-3">
                {{ $loomMen->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
