@extends('layouts.app-test')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    /* ── KPI gradient cards ── */
    .kpi-card {
        border-radius: 16px;
        padding: 22px 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,.12);
        transition: transform .2s, box-shadow .2s;
    }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,.18); }
    .kpi-card .kpi-icon {
        position: absolute; right: 20px; top: 50%;
        transform: translateY(-50%);
        font-size: 3.5rem; opacity: .15;
    }
    .kpi-card .kpi-label { font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; opacity: .85; }
    .kpi-card .kpi-value { font-size: 2.2rem; font-weight: 800; line-height: 1.1; margin: 4px 0; }
    .kpi-card .kpi-sub   { font-size: .78rem; opacity: .8; }
    .kpi-card .kpi-badge {
        display: inline-flex; align-items: center; gap: 4px;
        background: rgba(255,255,255,.2); border-radius: 20px;
        padding: 2px 10px; font-size: .72rem; font-weight: 600; margin-top: 6px;
    }

    .kpi-indigo  { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
    .kpi-emerald { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .kpi-amber   { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .kpi-sky     { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); }
    .kpi-violet  { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
    .kpi-rose    { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); }

    /* ── Stat pill row ── */
    .stat-pill {
        background: #fff;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex; align-items: center; gap: 14px;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
        transition: box-shadow .2s;
    }
    .stat-pill:hover { box-shadow: 0 4px 16px rgba(0,0,0,.1); }
    .stat-pill .sp-icon {
        width: 44px; height: 44px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; flex-shrink: 0;
    }
    .stat-pill .sp-val  { font-size: 1.5rem; font-weight: 800; line-height: 1; color: #1e293b; }
    .stat-pill .sp-lbl  { font-size: .75rem; color: #64748b; font-weight: 500; }

    /* ── Chart cards ── */
    .chart-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
        padding: 20px 24px;
        height: 100%;
    }
    .chart-card .chart-title { font-size: .9rem; font-weight: 700; color: #1e293b; }
    .chart-card .chart-sub   { font-size: .75rem; color: #94a3b8; margin-top: 2px; }

    /* ── Table card ── */
    .table-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
        overflow: hidden;
    }
    .table-card .tc-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; justify-content: space-between;
    }
    .table-card .tc-title { font-size: .9rem; font-weight: 700; color: #1e293b; }
    .table-card table { margin: 0; }
    .table-card table th {
        font-size: .72rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .06em; color: #94a3b8; border-top: none; padding: 10px 16px;
        background: #f8fafc;
    }
    .table-card table td { font-size: .82rem; padding: 10px 16px; vertical-align: middle; color: #374151; border-color: #f1f5f9; }
    .table-card table tr:last-child td { border-bottom: none; }

    /* ── Status badges ── */
    .badge-status {
        padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 600;
    }
    .bs-pending   { background: #fef3c7; color: #92400e; }
    .bs-with-loom { background: #dbeafe; color: #1e40af; }
    .bs-completed { background: #d1fae5; color: #065f46; }

    /* ── Section header ── */
    .section-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 16px;
    }
    .section-header h5 { font-size: 1rem; font-weight: 700; color: #1e293b; margin: 0; }
    .section-header a  { font-size: .8rem; color: #6366f1; text-decoration: none; font-weight: 500; }
    .section-header a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')

{{-- ══ Welcome bar ══ --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-800 mb-0" style="font-size:1.4rem;color:#1e293b;font-weight:800;">
            Welcome back, {{ explode(' ', auth()->user()->name ?? 'User')[0] }} 👋
        </h4>
        <p class="text-muted mb-0" style="font-size:.82rem;">Here's what's happening at Venkat Tex today.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('warps.index') }}" class="btn btn-sm btn-primary rounded-3 px-3">
            <i class="fas fa-plus me-1"></i> New Warp
        </a>
        <a href="{{ route('productions.bulk-create') }}" class="btn btn-sm btn-outline-success rounded-3 px-3">
            <i class="fas fa-plus me-1"></i> Production Entry
        </a>
    </div>
</div>

{{-- ══ KPI Cards ══ --}}
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-indigo">
            <i class="fas fa-layer-group kpi-icon"></i>
            <div class="kpi-label">Total Warps</div>
            <div class="kpi-value" data-count="{{ $stats['total_warps'] }}">{{ $stats['total_warps'] }}</div>
            <div class="kpi-sub">All time entries</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-emerald">
            <i class="fas fa-ruler-combined kpi-icon"></i>
            <div class="kpi-label">Meters Produced</div>
            <div class="kpi-value">{{ number_format($stats['total_productions'], 0) }}</div>
            <div class="kpi-sub">Cumulative production</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-amber">
            <i class="fas fa-clock kpi-icon"></i>
            <div class="kpi-label">Pending Warps</div>
            <div class="kpi-value">{{ $stats['pending_warps'] }}</div>
            <div class="kpi-sub">Awaiting loom assignment</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-sky">
            <i class="fas fa-check-circle kpi-icon"></i>
            <div class="kpi-label">Completed</div>
            <div class="kpi-value">{{ $stats['completed_warps'] }}</div>
            <div class="kpi-sub">Fully processed warps</div>
        </div>
    </div>
</div>

{{-- ══ Secondary stat pills ══ --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-pill">
            <div class="sp-icon" style="background:#ede9fe;color:#7c3aed;"><i class="fas fa-industry"></i></div>
            <div>
                <div class="sp-val">{{ $stats['with_loom_warps'] }}</div>
                <div class="sp-lbl">With Loom</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-pill">
            <div class="sp-icon" style="background:#fce7f3;color:#be185d;"><i class="fas fa-user-tie"></i></div>
            <div>
                <div class="sp-val">{{ $stats['active_warp_men'] }}</div>
                <div class="sp-lbl">Active Warp Men</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-pill">
            <div class="sp-icon" style="background:#dcfce7;color:#15803d;"><i class="fas fa-person-digging"></i></div>
            <div>
                <div class="sp-val">{{ $stats['active_loom_men'] }}</div>
                <div class="sp-lbl">Active Loom Men</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-pill">
            <div class="sp-icon" style="background:#e0f2fe;color:#0369a1;"><i class="fas fa-palette"></i></div>
            <div>
                <div class="sp-val">{{ $stats['total_designs'] }}</div>
                <div class="sp-lbl">Total Designs</div>
            </div>
        </div>
    </div>
</div>

{{-- ══ Charts Row ══ --}}
<div class="row g-3 mb-4">

    {{-- Production Trend ══ --}}
    <div class="col-lg-8">
        <div class="chart-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="chart-title">Production Trend</div>
                    <div class="chart-sub">Monthly meters produced vs warps created — last 6 months</div>
                </div>
                <span class="badge rounded-pill" style="background:#ede9fe;color:#7c3aed;font-size:.72rem;">Last 6 Months</span>
            </div>
            <canvas id="productionChart" style="max-height:280px;"></canvas>
        </div>
    </div>

    {{-- Warp Status Donut ══ --}}
    <div class="col-lg-4">
        <div class="chart-card d-flex flex-column">
            <div class="mb-3">
                <div class="chart-title">Warp Status</div>
                <div class="chart-sub">Current distribution</div>
            </div>
            <div class="d-flex justify-content-center align-items-center flex-grow-1" style="min-height:220px;">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
                <div class="d-flex align-items-center gap-1" style="font-size:.75rem;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#f59e0b;display:inline-block;"></span>
                    Pending ({{ $stats['pending_warps'] }})
                </div>
                <div class="d-flex align-items-center gap-1" style="font-size:.75rem;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#0ea5e9;display:inline-block;"></span>
                    With Loom ({{ $stats['with_loom_warps'] }})
                </div>
                <div class="d-flex align-items-center gap-1" style="font-size:.75rem;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#10b981;display:inline-block;"></span>
                    Completed ({{ $stats['completed_warps'] }})
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══ Bottom Row ══ --}}
<div class="row g-3">

    {{-- Recent Warps ══ --}}
    <div class="col-lg-7">
        <div class="table-card">
            <div class="tc-header">
                <span class="tc-title"><i class="fas fa-layer-group me-2 text-indigo" style="color:#6366f1;"></i>Recent Warp Entries</span>
                <a href="{{ route('warps.index') }}" style="font-size:.78rem;color:#6366f1;text-decoration:none;font-weight:600;">
                    View all <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Warp No</th>
                            <th>Warp Man</th>
                            <th>Design</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentWarps as $warp)
                        <tr>
                            <td><strong style="color:#6366f1;">{{ $warp->warp_no }}</strong></td>
                            <td>{{ $warp->warpMan->name ?? '—' }}</td>
                            <td>{{ $warp->design->name ?? '—' }}</td>
                            <td>
                                @if($warp->status === 'completed')
                                    <span class="badge-status bs-completed">Completed</span>
                                @elseif($warp->status === 'with_loom')
                                    <span class="badge-status bs-with-loom">With Loom</span>
                                @else
                                    <span class="badge-status bs-pending">Pending</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $warp->date ?? $warp->created_at?->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No warp entries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Loom Men ══ --}}
    <div class="col-lg-5">
        <div class="chart-card">
            <div class="mb-3">
                <div class="chart-title"><i class="fas fa-trophy me-2" style="color:#f59e0b;"></i>Top Loom Men</div>
                <div class="chart-sub">By meters produced (all time)</div>
            </div>
            @if($topLoomMen->isNotEmpty())
                <canvas id="loomMenChart" style="max-height:240px;"></canvas>
            @else
                <div class="text-center text-muted py-5" style="font-size:.85rem;">
                    <i class="fas fa-chart-bar fa-2x mb-2 d-block opacity-25"></i>
                    No production data yet.
                </div>
            @endif
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    Chart.defaults.font.family = "'Segoe UI', system-ui, sans-serif";
    Chart.defaults.color       = '#64748b';

    /* ── Production Trend (line + bar combo) ── */
    const prodLabels = @json($monthlyLabels);
    const prodData   = @json($monthlyProduction);
    const warpData   = @json($monthlyWarps);

    new Chart(document.getElementById('productionChart'), {
        data: {
            labels: prodLabels,
            datasets: [
                {
                    type: 'line',
                    label: 'Meters Produced',
                    data: prodData,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99,102,241,.1)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#6366f1',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y',
                },
                {
                    type: 'bar',
                    label: 'Warps Created',
                    data: warpData,
                    backgroundColor: 'rgba(16,185,129,.15)',
                    borderColor: '#10b981',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    yAxisID: 'y1',
                },
            ],
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', labels: { boxWidth: 10, padding: 16, font: { size: 12 } } },
                tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8 },
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                y: {
                    position: 'left',
                    grid: { color: '#f1f5f9' },
                    ticks: { font: { size: 11 } },
                    title: { display: true, text: 'Meters', font: { size: 11 } },
                },
                y1: {
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: { font: { size: 11 }, stepSize: 1 },
                    title: { display: true, text: 'Warps', font: { size: 11 } },
                },
            },
        },
    });

    /* ── Warp Status Donut ── */
    const statusValues = [
        {{ $stats['pending_warps'] }},
        {{ $stats['with_loom_warps'] }},
        {{ $stats['completed_warps'] }},
    ];
    const hasStatus = statusValues.some(v => v > 0);

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'With Loom', 'Completed'],
            datasets: [{
                data: hasStatus ? statusValues : [1, 1, 1],
                backgroundColor: hasStatus
                    ? ['#fbbf24', '#38bdf8', '#34d399']
                    : ['#e2e8f0', '#e2e8f0', '#e2e8f0'],
                borderWidth: 0,
                hoverOffset: 6,
            }],
        },
        options: {
            cutout: '72%',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b', padding: 10, cornerRadius: 8,
                    callbacks: {
                        label: ctx => hasStatus
                            ? ` ${ctx.label}: ${ctx.parsed} warps`
                            : ' No data',
                    },
                },
            },
        },
        plugins: [{
            id: 'centerText',
            beforeDraw(chart) {
                const { ctx, chartArea: { width, height } } = chart;
                const total = statusValues.reduce((a, b) => a + b, 0);
                ctx.save();
                ctx.font = `800 ${Math.round(width * .16)}px Segoe UI`;
                ctx.fillStyle = '#1e293b';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(total, width / 2, height / 2 - 6);
                ctx.font = `500 ${Math.round(width * .08)}px Segoe UI`;
                ctx.fillStyle = '#94a3b8';
                ctx.fillText('total', width / 2, height / 2 + Math.round(width * .1));
                ctx.restore();
            },
        }],
    });

    /* ── Top Loom Men Horizontal Bar ── */
    @if($topLoomMen->isNotEmpty())
    const lmLabels = @json($topLoomMen->map(fn($r) => $r->loomMan?->name ?? 'Unknown'));
    const lmData   = @json($topLoomMen->pluck('total_meters'));

    new Chart(document.getElementById('loomMenChart'), {
        type: 'bar',
        data: {
            labels: lmLabels,
            datasets: [{
                label: 'Meters Produced',
                data: lmData,
                backgroundColor: [
                    'rgba(99,102,241,.85)',
                    'rgba(16,185,129,.85)',
                    'rgba(245,158,11,.85)',
                    'rgba(14,165,233,.85)',
                    'rgba(244,63,94,.85)',
                ],
                borderRadius: 8,
                borderSkipped: false,
            }],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b', padding: 10, cornerRadius: 8,
                    callbacks: { label: ctx => ` ${ctx.parsed.x.toLocaleString()} m` },
                },
            },
            scales: {
                x: {
                    grid: { color: '#f1f5f9' },
                    ticks: { font: { size: 11 } },
                },
                y: {
                    grid: { display: false },
                    ticks: { font: { size: 12, weight: '600' } },
                },
            },
        },
    });
    @endif
})();
</script>
@endpush
