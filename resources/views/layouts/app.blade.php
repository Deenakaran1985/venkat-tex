<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Textile Admin Panel - {{ config('app.name') }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
        }
        
        body {
            font-family: 'Nunito', 'Segoe UI', sans-serif;
            background-color: #f8f9fc;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, #224abe 100%);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link i {
            margin-right: 0.5rem;
            width: 1.5rem;
        }
        
        .navbar-top {
            background: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 600;
        }
        
        .stat-card {
            border-left: 0.25rem solid;
            border-radius: 0.5rem;
        }
        
        .stat-card-primary { border-left-color: var(--primary-color); }
        .stat-card-success { border-left-color: var(--success-color); }
        .stat-card-info { border-left-color: var(--info-color); }
        .stat-card-warning { border-left-color: var(--warning-color); }
        
        .modal-xl {
            max-width: 1200px;
        }
        
        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .loading.active {
            display: flex;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="loading" id="loading">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;"></div>
    </div>
    
    <div class="container-fluid px-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-auto sidebar" id="sidebar">
                <div class="text-center py-4">
                    <h4 class="text-white mb-0">Textile Admin</h4>
                    <small class="text-white-50">Management System</small>
                </div>
                <nav class="nav flex-column px-3">
                    <a class="nav-link" href="#" data-page="dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    
                    <div class="nav-item">
                        <a class="nav-link" data-bs-toggle="collapse" href="#mastersMenu" role="button">
                            <i class="fas fa-database"></i> Masters
                        </a>
                        <div class="collapse" id="mastersMenu">
                            <div class="ps-3">
                                <a class="nav-link" href="#" data-page="warp-men">
                                    <i class="fas fa-user-tie"></i> Warp Men
                                </a>
                                <a class="nav-link" href="#" data-page="loom-men">
                                    <i class="fas fa-industry"></i> Loom Men
                                </a>
                                <a class="nav-link" href="#" data-page="designs">
                                    <i class="fas fa-palette"></i> Designs
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <a class="nav-link" href="#" data-page="warps">
                        <i class="fas fa-thread"></i> Warp Management
                    </a>
                    
                    <a class="nav-link" href="#" data-page="productions">
                        <i class="fas fa-chart-line"></i> Production
                    </a>
                    
                    <div class="nav-item">
                        <a class="nav-link" data-bs-toggle="collapse" href="#reportsMenu" role="button">
                            <i class="fas fa-chart-bar"></i> Reports
                        </a>
                        <div class="collapse" id="reportsMenu">
                            <div class="ps-3">
                                <a class="nav-link" href="#" data-page="warp-report">Warp Reports</a>
                                <a class="nav-link" href="#" data-page="loom-report">Loom Reports</a>
                                <a class="nav-link" href="#" data-page="production-report">Production Reports</a>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Only show User Management if user is logged in and has admin/superadmin role --}}
                    @auth
                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'superadmin')
                            <a class="nav-link" href="#" data-page="users">
                                <i class="fas fa-users"></i> User Management
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col">
                <nav class="navbar navbar-top navbar-expand-lg navbar-light px-4">
                    <button class="btn btn-link d-md-none" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="ms-auto">
                        @auth
                            <div class="dropdown">
                                <button class="btn btn-link dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle fa-2x"></i>
                                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><span class="dropdown-item-text">
                                        <strong>Role:</strong> {{ ucfirst(auth()->user()->role) }}
                                    </span></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                        @endauth
                    </div>
                </nav>
                
                <div class="p-4" id="page-content">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Sidebar toggle for mobile
        $('#sidebarToggle').click(function() {
            $('#sidebar').toggleClass('show');
        });
        
        // Initialize all datatables
        $(document).ready(function() {
            $('.datatable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search..."
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>