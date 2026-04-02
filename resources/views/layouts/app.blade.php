<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Bengkel App') }}</title>
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --maroon: #4a0000;
            --maroon-dark: #300000;
            --white: #ffffff;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 75px;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7fa;
            color: #333;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            color: var(--white);
            z-index: 1050;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        
        .sidebar .brand {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 25px;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            white-space: nowrap;
            overflow: hidden;
        }
        
        .sidebar.collapsed .brand span {
            display: none;
        }
        
        .sidebar.collapsed .brand {
            padding: 0;
            justify-content: center;
        }

        .nav-wrapper {
            flex-grow: 1;
            padding: 20px 0;
            overflow-y: auto;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.2s;
            font-weight: 500;
            white-space: nowrap;
            border-left: 4px solid transparent;
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            min-width: 24px;
            text-align: center;
        }

        .sidebar .nav-link:hover {
            color: var(--white);
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar .nav-link.active {
            color: var(--white);
            background: rgba(255, 255, 255, 0.12);
            border-left-color: var(--white);
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Main Content Styling */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }
        
        .main-wrapper.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        .top-navbar {
            height: 70px;
            background-color: var(--white);
            display: flex;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        #sidebarCollapse {
            background: #f8f9fa;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            color: var(--maroon);
            transition: all 0.2s;
        }

        #sidebarCollapse:hover {
            background: #eee;
        }

        .content-area {
            padding: 30px;
            flex-grow: 1;
        }

        /* Global UI Improvements */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .btn-maroon {
            background-color: var(--maroon);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-maroon:hover {
            background-color: var(--maroon-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 0, 0, 0.3);
        }

        .alert {
            border: none;
            border-radius: 12px;
            padding: 15px 20px;
        }

        @media (max-width: 992px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-wrapper {
                margin-left: 0 !important;
            }
        }
    </style>
    @stack('css')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="brand">
            <i class="fas fa-wrench me-3"></i> <span>Bengkel App</span>
        </div>
        
        <div class="nav-wrapper">
            <nav class="nav flex-column">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i> <span>Dashboard</span>
                </a>
                
                @if(auth()->user()->isAdmin())
                <div class="px-4 py-2 small text-uppercase opacity-50 mt-3 d-sidebar-none">Master Data</div>
                <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> <span>Data Barang</span>
                </a>
                <a href="{{ route('stok.index') }}" class="nav-link {{ request()->routeIs('stok.index') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i> <span>Stok Barang</span>
                </a>
                <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> <span>Data Pelanggan</span>
                </a>
                @endif

                <div class="px-4 py-2 small text-uppercase opacity-50 mt-3 d-sidebar-none">Transaksi</div>
                <a href="{{ route('transaksi.index') }}" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i> <span>Penjualan</span>
                </a>

                @if(auth()->user()->isAdmin())
                <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice-dollar"></i> <span>Laporan</span>
                </a>
                @endif
            </nav>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start text-white p-0">
                    <i class="fas fa-sign-out-alt me-2"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-wrapper" id="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <button type="button" id="sidebarCollapse">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="ms-auto d-flex align-items-center">
                <div class="dropdown">
                    <div class="d-flex align-items-center" id="userDropdown" data-bs-toggle="dropdown" style="cursor: pointer;">
                        <div class="text-end me-3 d-none d-md-block">
                            <div class="fw-bold mb-0 lh-1">{{ auth()->user()->name }}</div>
                            <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                        </div>
                        <div class="avatar-wrapper bg-soft-maroon text-maroon rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(74,0,0,0.1);">
                            <i class="fas fa-user-circle fa-2x"></i>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2 rounded-3">
                        <li><h6 class="dropdown-header small text-muted">Aktivitas Akun</h6></li>
                        <li><hr class="dropdown-divider opacity-50"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm d-flex align-items-center mb-4" role="alert">
                    <i class="fas fa-check-circle me-3 fa-lg"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm d-flex align-items-center mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const mainWrapper = document.getElementById('main-wrapper');
        const sidebarCollapse = document.getElementById('sidebarCollapse');

        sidebarCollapse.addEventListener('click', function() {
            if (window.innerWidth > 992) {
                sidebar.classList.toggle('collapsed');
                mainWrapper.classList.toggle('expanded');
            } else {
                sidebar.classList.toggle('active');
            }
        });

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickInsideButton = sidebarCollapse.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickInsideButton && window.innerWidth <= 992) {
                sidebar.classList.remove('active');
            }
        });
    </script>
    @stack('js')
</body>
</html>