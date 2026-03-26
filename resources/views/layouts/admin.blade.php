<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - {{ config('app.name', 'EcoSkin') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-width: 260px;
            --admin-primary: #58624A;
            --admin-bg: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--admin-bg);
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #2d2d26;
            color: #fff;
            z-index: 1000;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            padding: 0.8rem;
            transition: all 0.3s ease;
        }

        .sidebar-brand:hover {
            opacity: 0.8;
        }

        .sidebar-logo-svg {
            height: 32px;
            width: auto;
            color: #BA9B72;
        }

        .sidebar-brand-text {
            font-size: 1.1rem;
            font-weight: 700;
            color: #BA9B72;
            letter-spacing: 0.02em;
        }

        .nav-admin {
            padding: 1rem 0;
        }

        .nav-admin-link {
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.2s;
        }

        .nav-admin-link:hover, .nav-admin-link.active {
            color: #fff;
            background: rgba(186,155,114,0.1);
            border-left: 4px solid #BA9B72;
        }

        .nav-admin-link i {
            font-size: 1.2rem;
        }

        /* Main Content */
        .admin-main {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: #fff;
            padding: 1rem 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .admin-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .admin-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .bg-primary-soft { background: rgba(88, 98, 74, 0.1); color: #58624A; }
        .bg-warning-soft { background: rgba(186, 155, 114, 0.1); color: #BA9B72; }
        .bg-danger-soft { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .bg-info-soft { background: rgba(13, 110, 253, 0.1); color: #0d6efd; }

        @media (max-width: 992px) {
            .sidebar { 
                left: -260px; 
                box-shadow: 10px 0 30px rgba(0,0,0,0.2);
            }
            .admin-main { margin-left: 0; padding: 1rem; }
            .sidebar.show { left: 0; }
            
            .admin-header {
                padding: 0.75rem 1rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                backdrop-filter: blur(2px);
                z-index: 999;
            }
            .sidebar-overlay.show { display: block; }

            .sidebar-toggle {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                background: #fff;
                border: 1px solid #ddd;
                border-radius: 8px;
                color: var(--admin-primary);
                font-size: 1.25rem;
                cursor: pointer;
            }
        }

        .sidebar-toggle { display: none; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <svg class="sidebar-logo-svg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M52.5 85C52.5 85 82 72 88 47C88 27 75 22 55 35C40 22 22 27 22 47C28 72 52.5 85 52.5 85Z" fill="currentColor"/>
                    <path d="M42 65C42 65 62 50 62 35C62 25 50 20 40 32C32 20 22 25 22 35C28 50 42 65 42 65Z" fill="currentColor" opacity="0.6" transform="translate(-15, 10) rotate(-25 42 65)"/>
                </svg>
                <span class="sidebar-brand-text">EcoSkin Admin</span>
            </a>
        </div>
        <nav class="nav-admin">
            <a href="{{ route('admin.dashboard') }}" class="nav-admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-admin-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Productos
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-admin-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Categorías
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-admin-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Usuarios
            </a>
            <a href="{{ route('admin.orders.index') }}" class="nav-admin-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-cart-check"></i> Pedidos
            </a>
            <a href="{{ route('admin.carts.abandoned') }}" class="nav-admin-link {{ request()->routeIs('admin.carts.*') ? 'active' : '' }}">
                <i class="bi bi-cart-x"></i> Carritos Abandonados
            </a>
            <hr class="mx-3 opacity-10">
            <a href="{{ url('/') }}" class="nav-admin-link">
                <i class="bi bi-arrow-left-circle"></i> Volver a la Tienda
            </a>
            <a href="{{ route('logout') }}" class="nav-admin-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> Salir
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </nav>
    </div>

    <main class="admin-main">
        <div class="admin-header">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="toggleSidebar">
                    <i class="bi bi-list"></i>
                </button>
                <h4 class="mb-0">@yield('title', 'Panel de Control')</h4>
            </div>
            <div class="user-info d-flex align-items-center gap-2 gap-md-3">
                <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; min-width: 35px;">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // InfinityFree 429 Mitigation: Global AJAX setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            // Limit timeout to prevent hanging connections
            timeout: 10000,
            error: function(xhr, status, error) {
                if (xhr.status === 429) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Demasiadas solicitudes',
                        text: 'El servidor está procesando muchas solicitudes. Por favor, espera un momento antes de reintentar.',
                        confirmButtonColor: '#58624A'
                    });
                }
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar Toggle Logic
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('toggleSidebar');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                    document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                });
            }

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });

            @if(session('success'))
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}"
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: '¡Error!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#58624A',
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
