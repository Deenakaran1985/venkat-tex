<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Venkat Tex — Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-width: 260px;
            --topbar-h: 64px;
            --accent: #6366f1;
            --accent-hover: #4f46e5;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform .3s ease;
            scrollbar-width: thin;
            scrollbar-color: #334155 transparent;
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff; font-weight: 700;
            flex-shrink: 0;
        }
        .brand-text h6 { margin: 0; color: #f8fafc; font-size: .9rem; font-weight: 700; }
        .brand-text span { font-size: .7rem; color: #64748b; }

        .nav-section-label {
            padding: 16px 20px 6px;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #475569;
        }

        .sidebar-nav { list-style: none; margin: 0; padding: 0 12px; }
        .sidebar-nav li { margin-bottom: 2px; }

        .sidebar-nav a,
        .sidebar-nav button.nav-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: #94a3b8;
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .18s;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
        }
        .sidebar-nav a:hover,
        .sidebar-nav button.nav-toggle:hover { background: rgba(255,255,255,.06); color: #e2e8f0; }
        .sidebar-nav a.active { background: rgba(99,102,241,.2); color: #818cf8; font-weight: 600; }
        .sidebar-nav a.active .nav-icon { color: #6366f1; }

        .nav-icon { width: 18px; text-align: center; font-size: .85rem; flex-shrink: 0; color: #475569; }
        .nav-arrow { margin-left: auto; font-size: .7rem; transition: transform .2s; }
        .nav-toggle[aria-expanded="true"] .nav-arrow { transform: rotate(90deg); }

        .sub-nav { list-style: none; padding: 2px 0 2px 30px; margin: 0; }
        .sub-nav li { margin-bottom: 1px; }
        .sub-nav a {
            display: flex; align-items: center; gap: 8px;
            padding: 7px 12px; border-radius: 6px;
            color: #64748b; font-size: .82rem;
            text-decoration: none;
            transition: all .15s;
        }
        .sub-nav a:hover { color: #e2e8f0; background: rgba(255,255,255,.05); }
        .sub-nav a.active { color: #818cf8; background: rgba(99,102,241,.15); }
        .sub-nav a::before {
            content: ''; width: 5px; height: 5px;
            background: currentColor; border-radius: 50%; flex-shrink: 0; opacity: .6;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,.07);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px;
        }
        .user-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .8rem; font-weight: 700; flex-shrink: 0;
        }
        .user-info .u-name { font-size: .8rem; font-weight: 600; color: #e2e8f0; display: block; }
        .user-info .u-role { font-size: .7rem; color: #64748b; }
        .btn-logout {
            margin-left: auto; background: none; border: none;
            color: #64748b; padding: 6px 8px; border-radius: 6px;
            cursor: pointer; transition: all .15s;
        }
        .btn-logout:hover { color: #f87171; background: rgba(248,113,113,.1); }

        /* ── Topbar ── */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            position: sticky; top: 0;
            z-index: 100;
        }
        #sidebarToggle {
            background: none; border: none;
            color: #64748b; font-size: 1.1rem;
            padding: 6px; border-radius: 6px; cursor: pointer;
            display: none;
        }
        #sidebarToggle:hover { background: #f1f5f9; color: #1e293b; }

        .topbar-title { font-size: 1rem; font-weight: 600; color: #1e293b; }
        .topbar-breadcrumb { font-size: .8rem; color: #94a3b8; margin-left: 4px; }

        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }
        .topbar-date { font-size: .8rem; color: #64748b; }
        .topbar-user-btn {
            display: flex; align-items: center; gap: 8px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 8px; padding: 6px 12px;
            cursor: pointer; transition: all .15s;
        }
        .topbar-user-btn:hover { background: #f1f5f9; }
        .topbar-user-btn .t-avatar {
            width: 28px; height: 28px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .7rem; font-weight: 700;
        }
        .topbar-user-btn .t-name { font-size: .82rem; font-weight: 600; color: #1e293b; }
        .topbar-user-btn .t-caret { font-size: .65rem; color: #94a3b8; }

        /* ── Page content ── */
        .page-content { padding: 24px; flex: 1; }

        /* ── Alerts ── */
        .alert { border: none; border-radius: 10px; font-size: .875rem; }

        /* ── Cards ── */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 600;
            font-size: .9rem;
            padding: 16px 20px;
        }

        /* ── Loading ── */
        .loading {
            display: none; position: fixed;
            inset: 0; background: rgba(0,0,0,.45);
            z-index: 9999; align-items: center; justify-content: center;
        }
        .loading.active { display: flex; }

        /* ── Mobile ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); box-shadow: 4px 0 30px rgba(0,0,0,.3); }
            #main-wrapper { margin-left: 0; }
            #sidebarToggle { display: block; }
            .topbar-date { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="loading" id="loading">
    <div class="spinner-border text-primary" style="width:3rem;height:3rem;"></div>
</div>

<!-- ══════════════ Sidebar ══════════════ -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">VT</div>
        <div class="brand-text">
            <h6>Venkat Tex</h6>
            <span>Management System</span>
        </div>
    </div>

    <div class="nav-section-label">Main</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-gauge-high nav-icon"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Masters</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('warp-men.index') }}" class="{{ request()->routeIs('warp-men.*') ? 'active' : '' }}">
                <i class="fas fa-user-tie nav-icon"></i> Warp Men
            </a>
        </li>
        <li>
            <a href="{{ route('loom-men.index') }}" class="{{ request()->routeIs('loom-men.*') ? 'active' : '' }}">
                <i class="fas fa-industry nav-icon"></i> Loom Men
            </a>
        </li>
        <li>
            <a href="{{ route('designs.index') }}" class="{{ request()->routeIs('designs.*') ? 'active' : '' }}">
                <i class="fas fa-palette nav-icon"></i> Designs
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Operations</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('warps.index') }}" class="{{ request()->routeIs('warps.*') ? 'active' : '' }}">
                <i class="fas fa-layer-group nav-icon"></i> Warp Entry
            </a>
        </li>
        <li>
            <a href="{{ route('productions.index') }}" class="{{ request()->routeIs('productions.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line nav-icon"></i> Production
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Inventory</div>
    <ul class="sidebar-nav">
        <li>
            <button class="nav-toggle" data-bs-toggle="collapse" data-bs-target="#inventoryMenu"
                aria-expanded="{{ request()->routeIs('suppliers.*') || request()->routeIs('weft-inventory.*') || request()->routeIs('cone-stock.*') ? 'true' : 'false' }}">
                <i class="fas fa-boxes-stacked nav-icon"></i> Inventory
                <i class="fas fa-chevron-right nav-arrow"></i>
            </button>
            <div class="collapse {{ request()->routeIs('suppliers.*') || request()->routeIs('weft-inventory.*') || request()->routeIs('cone-stock.*') ? 'show' : '' }}" id="inventoryMenu">
                <ul class="sub-nav">
                    <li>
                        <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                            Suppliers
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('weft-inventory.index') }}" class="{{ request()->routeIs('weft-inventory.*') ? 'active' : '' }}">
                            Weft Inventory
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('cone-stock.index') }}" class="{{ request()->routeIs('cone-stock.*') ? 'active' : '' }}">
                            Warp Cone Stock
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    </ul>

    <div class="nav-section-label">Analytics</div>
    <ul class="sidebar-nav">
        <li>
            <button class="nav-toggle" data-bs-toggle="collapse" data-bs-target="#reportsMenu"
                aria-expanded="{{ request()->routeIs('reports.*') ? 'true' : 'false' }}">
                <i class="fas fa-chart-bar nav-icon"></i> Reports
                <i class="fas fa-chevron-right nav-arrow"></i>
            </button>
            <div class="collapse {{ request()->routeIs('reports.*') ? 'show' : '' }}" id="reportsMenu">
                <ul class="sub-nav">
                    <li><a href="{{ route('reports.warp') }}" class="{{ request()->routeIs('reports.warp') ? 'active' : '' }}">Warp Reports</a></li>
                    <li><a href="{{ route('reports.loom') }}" class="{{ request()->routeIs('reports.loom') ? 'active' : '' }}">Loom Reports</a></li>
                    <li><a href="{{ route('reports.production') }}" class="{{ request()->routeIs('reports.production') ? 'active' : '' }}">Production Reports</a></li>
                </ul>
            </div>
        </li>
    </ul>

    <div class="nav-section-label">Settings</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users-gear nav-icon"></i> Users
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
            <div class="user-info">
                <span class="u-name">{{ auth()->user()->name ?? 'User' }}</span>
                <span class="u-role">{{ ucfirst(auth()->user()->role ?? '') }}</span>
            </div>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="btn-logout" title="Logout">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- ══════════════ Main ══════════════ -->
<div id="main-wrapper">

    <!-- Topbar -->
    <div class="topbar">
        <button id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <div>
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <span class="topbar-date" id="topbar-date"></span>
            <div class="dropdown">
                <div class="topbar-user-btn" data-bs-toggle="dropdown" style="border:none;background:none;gap:8px;display:flex;align-items:center;cursor:pointer;">
                    <div class="t-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
                    <span class="t-name d-none d-md-inline">{{ auth()->user()->name ?? 'User' }}</span>
                    <i class="fas fa-chevron-down t-caret"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-1" style="min-width:200px;">
                    <li class="px-3 py-2">
                        <div class="fw-semibold" style="font-size:.85rem;">{{ auth()->user()->name ?? '' }}</div>
                        <div class="text-muted" style="font-size:.75rem;">{{ auth()->user()->email ?? '' }}</div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger py-2">
                                <i class="fas fa-arrow-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-circle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Content -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<!-- ══════════════ Scripts ══════════════ -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Topbar live date
    (function tick() {
        const now = new Date();
        document.getElementById('topbar-date').textContent =
            now.toLocaleDateString('en-IN', {weekday:'short', day:'2-digit', month:'short', year:'numeric'});
        setTimeout(tick, 60000);
    })();

    // Sidebar toggle (mobile)
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('show');
    });

    /* ── DataTable helpers ── */
    const dtDefaults = {
        responsive: true, pageLength: 10, destroy: true,
        language: {
            search: 'Search:', lengthMenu: 'Show _MENU_',
            info: '_START_–_END_ of _TOTAL_',
            infoEmpty: 'No records', zeroRecords: 'No match',
            paginate: { previous: '‹', next: '›' }
        }
    };

    function initDT(id, extra = {}) {
        if (!$('#' + id).length) return;
        if ($.fn.DataTable.isDataTable('#' + id)) $('#' + id).DataTable().destroy();
        $('#' + id).DataTable({ ...dtDefaults, ...extra });
    }

    $(function () {
        const p = window.location.pathname;
        if (p.includes('/warp-men'))   setTimeout(() => initDT('warpMenTable'),   150);
        if (p.includes('/loom-men'))   setTimeout(() => initDT('loomMenTable'),   150);
        if (p.includes('/designs'))    setTimeout(() => initDT('designsTable'),   150);
        if (p.includes('/warps'))      initDT('warpsTable', { order: [[0,'desc']], columnDefs:[{orderable:false,targets:-1}] });
        if (p.includes('/productions'))setTimeout(() => initDT('productionsTable',{ order:[[0,'desc']] }), 150);
        if (p.includes('/users'))      setTimeout(() => initDT('usersTable'),      150);
    });

    /* ── Global helpers ── */
    function showLoading()  { $('#loading').addClass('active'); }
    function hideLoading()  { $('#loading').removeClass('active'); }

    function confirmDelete(url, name, cb) {
        Swal.fire({
            title: 'Delete ' + name + '?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6366f1',
            confirmButtonText: 'Yes, delete',
        }).then(r => { if (r.isConfirmed) { cb ? cb() : (window.location.href = url); } });
    }
</script>
@stack('scripts')
</body>
</html>
