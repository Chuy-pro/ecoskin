<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EcoSkin') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        /* ====================================================
           PALETA EcoSkin
           #E6EADD - crema claro (fondo)
           #BA9B72 - tostado/dorado (acento cálido)
           #A2A58D - sage gris (acento neutro)
           #58624A - verde bosque (primario)
           #2D2D26 - carbón oscuro (navbar/footer/texto)
        ==================================================== */
        :root {
            --color-cream: #E6EADD;
            --color-tan: #BA9B72;
            --color-sage: #A2A58D;
            --color-forest: #58624A;
            --color-charcoal: #2D2D26;
        }

        /* Estilos generales */
        body {
            font-family: 'Jost', sans-serif;
            background: var(--color-cream);
            color: var(--color-charcoal);
        }

        .text-charcoal { color: var(--color-charcoal) !important; }

        img {
            max-width: 100%;
            height: auto;
        }

        /* Navbar */
        .navbar-custom {
            background: var(--color-charcoal);
            box-shadow: 0 2px 16px rgba(45, 45, 38, 0.18);
            padding: 0.85rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateY(-1px);
        }

        .brand-logo-svg {
            height: 42px;
            width: auto;
            color: var(--color-tan);
            transition: all 0.4s ease;
        }

        .navbar-brand:hover .brand-logo-svg {
            transform: rotate(5deg) scale(1.05);
            color: var(--color-cream);
        }

        .navbar-brand-text {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 500;
            font-size: 1.9rem;
            letter-spacing: 0.05em;
            color: var(--color-cream);
        }

        /* Botón Scroll to Top Elegante */
        #scrollToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--color-charcoal);
            color: var(--color-tan);
            border: 1.5px solid var(--color-tan);
            border-radius: 50% 4px 50% 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        #scrollToTop.show {
            opacity: 1;
            visibility: visible;
        }

        #scrollToTop:hover {
            background: var(--color-tan);
            color: var(--color-charcoal);
            transform: scale(1.1) rotate(15deg);
        }

        @media (max-width: 768px) {
            .brand-logo-svg {
                height: 35px;
            }
            .navbar-brand-text {
                font-size: 1.5rem;
            }
        }

        .navbar-toggler {
            border: 1.5px solid rgba(230, 234, 221, 0.4);
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.15rem rgba(186, 155, 114, 0.4);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28230, 234, 221, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-nav .nav-link {
            color: var(--color-cream) !important;
            font-weight: 400;
            letter-spacing: 0.03em;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            margin: 0 0.2rem;
        }

        .navbar-nav .nav-link:hover {
            color: var(--color-tan) !important;
            background: rgba(186, 155, 114, 0.12);
        }

        /* Spacing for mobile nav */
        @media (max-width: 767px) {
            .navbar-nav {
                padding: 1rem 0;
            }
            .navbar-nav .nav-link {
                margin: 0.2rem 0;
            }
            .navbar-nav .dropdown-menu {
                border: none;
                box-shadow: none;
                background: rgba(186, 155, 114, 0.05);
                margin-top: 0;
                padding-left: 1rem;
            }
        }

        /* Carrito de compras */
        #cartIcon {
            position: relative;
            padding: 0.5rem 0.75rem !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #cartIcon:hover {
            background: rgba(186, 155, 114, 0.15);
            transform: scale(1.05);
        }

        #cartCount {
            font-size: 0.65rem !important;
            padding: 0.25rem 0.4rem;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            background: var(--color-tan) !important;
            border: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.25);
            animation: cartBounce 0.5s ease;
        }

        @keyframes cartBounce {
            0%, 100% { transform: translate(-50%, 0) scale(1); }
            50% { transform: translate(-50%, -5px) scale(1.1); }
        }

        /* Modal del carrito */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(45, 45, 38, 0.2);
        }

        .list-group-item {
            transition: all 0.3s ease;
            border-color: #e8ebe2;
        }

        .list-group-item:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(88, 98, 74, 0.1);
        }

        /* User Dropdown */
        .user-dropdown {
            background: rgba(230, 234, 221, 0.12);
            border-radius: 8px;
            padding: 0.25rem 0.75rem;
            transition: all 0.3s ease;
            border: 1.5px solid rgba(186, 155, 114, 0.3);
        }

        .user-dropdown:hover {
            background: rgba(186, 155, 114, 0.15);
        }

        .navbar-nav .nav-link.dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dropdown-menu {
            border-radius: 10px;
            border: 1px solid rgba(162, 165, 141, 0.2);
            box-shadow: 0 12px 40px rgba(45, 45, 38, 0.12);
            padding: 0.5rem;
            margin-top: 0.5rem;
            min-width: 200px;
            background: #fff;
        }

        .dropdown-item {
            border-radius: 6px;
            padding: 0.7rem 1rem;
            font-weight: 400;
            color: var(--color-charcoal);
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.95rem;
        }

        .dropdown-item i {
            font-size: 1rem;
            width: 18px;
            color: var(--color-sage);
        }

        .dropdown-item:hover {
            background: var(--color-cream);
            color: var(--color-forest);
            transform: translateX(3px);
        }

        .dropdown-item:hover i {
            color: var(--color-tan);
        }

        /* Main content */
        main {
            min-height: calc(100vh - 76px);
        }

        /* Footer */
        footer {
            background: var(--color-charcoal);
            color: var(--color-cream);
            padding: 1.75rem 0;
            margin-top: auto;
        }

        footer p {
            margin: 0;
            opacity: 0.85;
            font-size: 0.9rem;
            letter-spacing: 0.02em;
        }

        footer a {
            color: var(--color-tan);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        footer a:hover {
            color: var(--color-cream);
        }

        /* Scrollbar personalizado */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--color-cream);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--color-sage);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--color-forest);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }

            .user-dropdown {
                margin-top: 0.5rem;
                width: 100%;
                justify-content: center;
                border-radius: 12px;
                background: rgba(186, 155, 114, 0.1);
            }

            .navbar-collapse {
                background: var(--color-charcoal);
                margin: 0 -1rem;
                padding: 1rem 1.5rem 2rem;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
                box-shadow: 0 15px 30px rgba(0,0,0,0.3);
                border-top: 1px solid rgba(230, 234, 221, 0.1);
            }

            #cartIcon {
                justify-content: center;
                padding: 0.8rem !important;
                margin: 0.5rem auto;
                background: rgba(186, 155, 114, 0.15);
                border-radius: 50%;
                width: 50px;
                height: 50px;
            }

            .navbar-nav .nav-link {
                text-align: center;
                padding: 0.8rem;
                margin: 0.2rem 0;
            }

            .nav-auth-mobile {
                border: 1.5px solid rgba(186, 155, 114, 0.2);
                border-radius: 10px;
                margin-top: 0.5rem !important;
                background: rgba(186, 155, 114, 0.05);
            }
        }
        /* Grid de Productos Premium */
        .eco-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 2rem;
            padding: 1rem 0;
        }

        /* Tarjeta de Producto Premium */
        .eco-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(45,45,38,0.08);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
            border: none;
            position: relative;
        }

        .eco-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(45,45,38,0.15);
        }

        .eco-card__img-wrap {
            position: relative;
            height: 240px;
            background: var(--color-cream);
            overflow: hidden;
        }

        .eco-card__img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .eco-card:hover .eco-card__img {
            transform: scale(1.08);
        }

        .eco-card__badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--color-forest);
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            z-index: 5;
        }

        .eco-card__body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .eco-card__title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .eco-card__desc {
            font-size: 0.85rem;
            color: var(--color-sage);
            margin-bottom: 1.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
        }

        .eco-card__footer {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(45,45,38,0.05);
        }

        .eco-card__price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .eco-card__price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--color-forest);
        }

        .eco-card__stock {
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Carrusel en Tarjeta */
        .eco-carousel { position: relative; }
        .eco-carousel__track { display: flex; transition: transform 0.5s ease; height: 100%; }
        .eco-carousel__img { flex: 0 0 100%; width: 100%; height: 100%; object-fit: cover; }
        .eco-carousel__btn {
            position: absolute;
            top: 50%; transform: translateY(-50%);
            background: rgba(255,255,255,0.7);
            border: none; width: 30px; height: 30px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transition: all 0.3s; z-index: 10;
        }
        .eco-card:hover .eco-carousel__btn { opacity: 1; }
        .eco-carousel__btn:hover { background: var(--color-tan); color: white; }
        .eco-carousel__btn--prev { left: 10px; }
        .eco-carousel__btn--next { right: 10px; }
        .eco-carousel__dots {
            position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%);
            display: flex; gap: 5px; z-index: 10;
        }
        .eco-carousel__dot {
            width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,0.5);
            cursor: pointer; transition: all 0.3s;
        }
        .eco-carousel__dot.active { background: var(--color-tan); transform: scale(1.3); }

        /* Botones Premium Globales */
        .btn-tan-premium {
            background-color: var(--color-tan);
            color: white;
            border: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-weight: 600;
        }

        .btn-tan-premium:hover:not(:disabled) {
            background-color: #96784a;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(186, 155, 114, 0.3);
        }

        .btn-tan-premium:active:not(:disabled) {
            transform: scale(0.95);
        }

        .btn-tan-premium:disabled {
            background-color: #d1d1d1;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .btn-rounded-pill {
            border-radius: 50px;
        }

        /* Footer Redesign */
        .footer-premium {
            background: var(--color-charcoal);
            color: var(--color-cream);
            padding: 5rem 0 2rem;
            margin-top: 5rem;
            border-top: 4px solid var(--color-forest);
        }

        .footer-brand-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-tan);
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .footer-brand-desc {
            font-size: 0.95rem;
            line-height: 1.7;
            opacity: 0.8;
            max-width: 320px;
        }

        .footer-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--color-cream);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.75rem;
        }

        .footer-heading::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 2px;
            background: var(--color-tan);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--color-cream);
            text-decoration: none;
            transition: all 0.3s ease;
            opacity: 0.75;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            opacity: 1;
            color: var(--color-tan);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(230, 234, 221, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-cream);
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-size: 1.3rem;
            border: 1px solid rgba(230, 234, 221, 0.05);
        }

        .social-icon:hover {
            background: var(--color-tan);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(186, 155, 114, 0.3);
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1rem;
            opacity: 0.85;
        }

        .footer-contact-item i {
            color: var(--color-tan);
            font-size: 1.1rem;
            margin-top: 0.2rem;
        }

        .footer-bottom {
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(230, 234, 221, 0.1);
            text-align: center;
        }

        .footer-bottom p {
            font-size: 0.85rem;
            opacity: 0.6;
        }

        @media (max-width: 768px) {
            .footer-premium {
                padding: 4rem 1rem 2rem;
                text-align: center;
            }
            .footer-brand-title, .footer-heading::after {
                justify-content: center;
                left: 50%;
                transform: translateX(-50%);
            }
            .footer-brand-desc {
                margin: 0 auto 2.5rem;
                font-size: 1rem;
            }
            .social-links {
                justify-content: center;
                margin-bottom: 2rem;
            }
            .footer-links a {
                justify-content: center;
                padding: 0.5rem 0;
            }
            .footer-contact-item {
                justify-content: center;
                align-items: center;
                flex-direction: column;
                gap: 0.4rem;
                margin-bottom: 1.5rem;
            }
            .footer-contact-item i {
                margin-top: 0;
                font-size: 1.3rem;
            }
        }
    </style>

    <!-- Page-specific styles -->
    @stack('styles')

    <script>
        // Inyectar ID de usuario para el carrito globalmente
        window.userId = @auth {{ Auth::id() }} @else null @endauth;

        // SISTEMA DE CARRITO GLOBAL
        function getCartKey() {
            return 'cart_' + (window.userId || 'guest');
        }

        function getCart() {
            const key = getCartKey();
            const cart = localStorage.getItem(key);
            return cart ? JSON.parse(cart) : [];
        }

        function saveCart(cart) {
            const key = getCartKey();
            localStorage.setItem(key, JSON.stringify(cart));
            
            // Actualizar contadores si existen las funciones
            if (typeof updateCartCount === 'function') updateCartCount();
            if (typeof renderCart === 'function') renderCart();
            if (typeof cp_renderPage === 'function') cp_renderPage(); // Para la página de carrito
            
            // Sincronizar con servidor si está logueado
            if (window.userId && typeof syncCartToServer === 'function') {
                syncCartToServer(cart);
            }
        }
    </script>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-custom">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <svg class="brand-logo-svg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M52.5 85C52.5 85 82 72 88 47C88 27 75 22 55 35C40 22 22 27 22 47C28 72 52.5 85 52.5 85Z" fill="currentColor"/>
                        <path d="M42 65C42 65 62 50 62 35C62 25 50 20 40 32C32 20 22 25 22 35C28 50 42 65 42 65Z" fill="currentColor" opacity="0.6" transform="translate(-15, 10) rotate(-25 42 65)"/>
                    </svg>
                    <span class="navbar-brand-text">{{ config('app.name', 'EcoSkin') }}</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('nosotros') }}">
                                <i class="bi bi-people me-1"></i> Nosotros
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownProducts" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-bag me-1"></i> Productos
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdownProducts">
                                @forelse($globalCategories ?? [] as $category)
                                    <li>
                                        <a class="dropdown-item" href="{{ url('/') }}?category={{ $category->slug }}">
                                            <i class="bi {{ $category->getIcon() }} me-2"></i>{{ $category->name }}
                                        </a>
                                    </li>
                                @empty
                                    <li><span class="dropdown-item text-muted small">No hay categorías</span></li>
                                @endforelse
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ url('/') }}#productos"><i class="bi bi-grid-fill me-2"></i>Ver Todo</a></li>
                            </ul>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Carrito de Compras -->
                        <li class="nav-item me-3">
                            @auth
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}" id="cartIcon" title="Ver mi carrito">
                            @else
                            <a class="nav-link position-relative" href="{{ route('login') }}" id="cartIcon" title="Iniciar sesión para ver carrito">
                            @endauth
                                <i class="bi bi-cart3" style="font-size: 1.5rem;"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount" style="display: none; font-size: 0.7rem;">
                                    0
                                </span>
                            </a>
                        </li>

                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item @guest nav-auth-mobile @endguest">
                                    <a class="nav-link" href="{{ route('login') }}">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>
                                        {{ __('Login') }}
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item @guest nav-auth-mobile @endguest">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        <i class="bi bi-person-plus me-1"></i>
                                        {{ __('Register') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown user-dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="bi bi-person-circle"></i>
                                    <span>{{ Auth::user()->name }}</span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        <i class="bi bi-house-door"></i>
                                        <span>Inicio</span>
                                    </a>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="bi bi-person-bounding-box"></i>
                                        <span>Mi Perfil</span>
                                    </a>
                                    <a class="dropdown-item" href="{{ route('orders.index') }}">
                                        <i class="bi bi-clock-history"></i>
                                        <span>Mis Pedidos</span>
                                    </a>
                                    @hasanyrole('admin|alpha_admin')
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2"></i>
                                        <span>Panel Admin</span>
                                    </a>
                                    @endhasanyrole
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}">
                                        <i class="bi bi-box-arrow-left"></i>
                                        <span>{{ __('Logout') }}</span>
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        <!-- Modal del Carrito -->
        <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content" style="border-radius: 15px; border: none;">
                    <div class="modal-header" style="background: var(--color-charcoal); color: var(--color-cream); border-radius: 16px 16px 0 0;">
                        <h5 class="modal-title" id="cartModalLabel">
                            <i class="bi bi-cart3 me-2"></i>Mi Carrito de Compras
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="cartItems">
                        <div class="text-center py-5" id="emptyCart">
                            <i class="bi bi-cart-x" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="mt-3 text-muted">Tu carrito está vacío</p>
                        </div>
                    </div>
                    <div class="modal-footer" style="background: var(--color-cream);">
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Total:</h5>
                                <h4 class="mb-0" id="cartTotal" style="color: var(--color-forest); font-weight: 600; font-family: 'Cormorant Garamond', serif; font-size: 1.6rem;">$0.00</h4>
                            </div>
                            <button type="button" class="btn w-100 mb-2" style="background: var(--color-cream); color: var(--color-charcoal); border: 1.5px solid var(--color-sage); font-weight: 500; letter-spacing: 0.03em;" data-bs-dismiss="modal">
                                <i class="bi bi-arrow-left me-2"></i>Seguir Comprando
                            </button>
                            <button type="button" class="btn w-100" style="background: var(--color-forest); color: var(--color-cream); border: none; font-weight: 500; letter-spacing: 0.05em; transition: background 0.3s;" onmouseover="this.style.background='var(--color-charcoal)'" onmouseout="this.style.background='var(--color-forest)'" onclick="checkout()">
                                <i class="bi bi-credit-card me-2"></i>Proceder al Pago
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer-premium">
            <div class="container">
                <div class="row g-5">
                    <!-- Brand Column -->
                    <div class="col-lg-4 col-md-6 text-center text-md-start">
                        <div class="footer-brand-title">
                            <i class="bi bi-leaf-fill"></i>
                            <span>EcoSkin</span>
                        </div>
                        <p class="footer-brand-desc">
                            Cuidamos tu piel con la sabiduría de la naturaleza. Productos artesanales, orgánicos y libres de crueldad, diseñados para resaltar tu belleza natural.
                        </p>
                        <div class="social-links">
                            <a href="https://www.facebook.com/share/1Dtj5MXHBN/" target="_blank" class="social-icon" title="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://www.instagram.com/ecoskin_2025?igsh=MWIzd3NxdXE2b2R5YQ==" target="_blank" class="social-icon" title="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://www.tiktok.com/@ecoskin_cosmetics?_r=1&_t=ZS-94pIt4J6MUv" target="_blank" class="social-icon" title="TikTok">
                                <i class="bi bi-tiktok"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Links Column -->
                    <div class="col-lg-4 col-md-6">
                        <h5 class="footer-heading">Navegación</h5>
                        <ul class="footer-links">
                            <li><a href="{{ url('/') }}"><i class="bi bi-dot"></i> Inicio</a></li>
                            <li><a href="{{ route('nosotros') }}"><i class="bi bi-dot"></i> Sobre Nosotros</a></li>
                            <li><a href="{{ url('/') }}#productos"><i class="bi bi-dot"></i> Nuestros Productos</a></li>
                            <li><a href="{{ route('cart.index') }}"><i class="bi bi-dot"></i> Mi Carrito</a></li>
                        </ul>
                    </div>

                    <!-- Contact Column -->
                    <div class="col-lg-4 col-md-12">
                        <h5 class="footer-heading">Contacto</h5>
                        <div class="footer-contact-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Av. Naturaleza #123, Tuxtla Gutiérrez, Chiapas CP 29000</span>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <span>+52 961 267 5436</span>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-envelope-heart-fill"></i>
                            <span>ecoskin@gmail.com</span>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p>
                        <i class="bi bi-heart-fill text-danger me-2"></i>
                        © {{ date('Y') }} EcoSkin cosmetic
                    </p>
                </div>
            </div>
        </footer>
    </div>
    @stack('scripts')
    

    <script>
        $(document).ready(function() {
            @guest
                // Redirect if cached page accessed without authentication
                $(window).on('pageshow', function(event) {
                    if (event.originalEvent && event.originalEvent.persisted) {
                        window.location.replace('/');
                    }
                });
            @endguest

            @auth
                // usuarios autentificados, redireccionarlos a su home
                if (window.location.pathname.includes('login') || window.location.pathname.includes('register')) {
                    window.location.replace('/home');
                }
            @endauth

            // Cargar contador del carrito al iniciar
            updateCartCount();
        });

        @auth
        function syncCartToServer(cart) {
            if (!window.jQuery) return; // Esperar a jQuery
            $.ajax({
                url: "{{ route('cart.sync') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    items: cart
                },
                success: function(response) {
                    console.log("Cart synced");
                }
            });
        }
        @endauth

        function updateCartCount() {
            const cart = getCart();
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            const badge = document.getElementById('cartCount');

            if (badge) {
                if (count > 0) {
                    badge.textContent = count;
                    badge.style.display = 'block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        function addToCart(productId, productName, productPrice, productImage = null, stock = 999, qty = 1) {
            @guest
                // Si no está logueado, redirigir al login
                showToastNotification('Debes iniciar sesión para agregar productos al carrito.', 'info');
                setTimeout(() => {
                    window.location.href = "{{ route('login') }}";
                }, 1500);
                return false;
            @endguest

            const quantityToAdd = parseInt(qty) || 1;
            const cart = getCart();
            const existingItem = cart.find(item => item.id == productId);

            if (existingItem) {
                if (existingItem.quantity + quantityToAdd > stock) {
                    showToastNotification('Lo sentimos, no hay más stock disponible para este producto.', 'error');
                    return false;
                }
                existingItem.quantity += quantityToAdd;
                existingItem.stock = stock;
            } else {
                if (quantityToAdd > stock) {
                    showToastNotification('Lo sentimos, este producto está agotado o no hay suficiente stock.', 'error');
                    return false;
                }
                cart.push({
                    id: productId,
                    name: productName,
                    price: parseFloat(productPrice),
                    quantity: quantityToAdd,
                    image: productImage,
                    stock: stock
                });
            }

            saveCart(cart);
            showToastNotification(quantityToAdd > 1 ? `Agregados ${quantityToAdd} productos al carrito` : '¡Agregado con éxito!', 'success');
            return true;
        }

        function addToCartWithFeedback(btn, productId, productName, productPrice, productImage, stock, qty = 1) {
            if (btn.disabled) return;
            
            const originalContent = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Agregando...';

            const success = addToCart(productId, productName, productPrice, productImage, stock, qty);

            setTimeout(() => {
                if (success) {
                    btn.innerHTML = '<i class="bi bi-check-lg fs-5 me-2"></i> ¡Listo!';
                    btn.classList.add('btn-success');
                    btn.classList.remove('btn-tan-premium');
                    
                    setTimeout(() => {
                        btn.innerHTML = originalContent;
                        btn.disabled = false;
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn-tan-premium');
                    }, 2000);
                } else {
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            }, 600);
        }

        function removeFromCart(productId) {
            let cart = getCart();
            cart = cart.filter(item => item.id !== productId);
            saveCart(cart);
            renderCart();
            showToastNotification('Producto eliminado del carrito', 'info');
        }

        function updateQuantity(productId, change) {
            const cart = getCart();
            const item = cart.find(item => item.id == productId);

            if (item) {
                if (change > 0 && item.quantity + change > (item.stock || 999)) {
                    showToastNotification('No hay más stock disponible.', 'error');
                    return;
                }
                
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                } else {
                    saveCart(cart);
                    renderCart();
                }
            }
        }

        function toggleCart(event) {
            event.preventDefault();
            renderCart();
            const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
            cartModal.show();
        }

        function renderCart() {
            const cart = getCart();
            const cartItemsDiv = document.getElementById('cartItems');
            const emptyCart = document.getElementById('emptyCart');
            const cartTotal = document.getElementById('cartTotal');

            if (cart.length === 0) {
                emptyCart.style.display = 'block';
                cartTotal.textContent = '$0.00';
                return;
            }

            emptyCart.style.display = 'none';

            let total = 0;
            let html = '<div class="list-group">';

            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;

                html += `
                    <div class="list-group-item d-flex align-items-center gap-3 mb-2" style="border-radius: 10px; border: 2px solid #e0e6ed;">
                        ${item.image ? `<img src="${item.image}" alt="${item.name}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">` : '<div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-image" style="font-size: 1.5rem; color: #999;"></i></div>'}
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${item.name}</h6>
                            <small class="text-muted">$${item.price.toFixed(2)} c/u</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${item.id}, -1)" style="width: 30px; height: 30px; padding: 0; border-radius: 50%;">
                                <i class="bi bi-dash"></i>
                            </button>
                            <span class="fw-bold" style="min-width: 30px; text-align: center;">${item.quantity}</span>
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${item.id}, 1)" style="width: 30px; height: 30px; padding: 0; border-radius: 50%;" ${item.quantity >= (item.stock || 999) ? 'disabled style="opacity:0.4; cursor:not-allowed;"' : ''}>
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        <div class="text-end" style="min-width: 80px;">
                            <div class="fw-bold" style="color: var(--color-forest); font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;">$${itemTotal.toFixed(2)}</div>
                            <button class="btn btn-sm btn-link text-danger p-0" onclick="removeFromCart(${item.id})" style="font-size: 0.85rem;">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>
                `;
            });

            html += '</div>';
            cartItemsDiv.innerHTML = html;
            cartTotal.textContent = '$' + total.toFixed(2);
        }

        function checkout() {
            @guest
                alert('Debes iniciar sesión para proceder con la compra');
                window.location.href = "{{ route('login') }}";
                return;
            @endguest

            const cart = getCart();
            if (cart.length === 0) {
                alert('Tu carrito está vacío');
                return;
            }

            // Aquí puedes implementar la lógica de checkout
            alert('Funcionalidad de pago en desarrollo.\n\nProductos en carrito: ' + cart.length);
        }

        function showToastNotification(message, type = 'success') {
            const icon = type === 'success' ? 'cart-check-fill' : type === 'error' ? 'x-circle-fill' : 'info-circle-fill';
            const bgColor = type === 'success' ? 'var(--color-forest)' : type === 'error' ? '#b04a3a' : 'var(--color-sage)';
            const title = type === 'success' ? '¡Éxito!' : type === 'error' ? 'Error' : 'Información';

            // Asegurar que exista el contenedor de toasts
            let container = document.getElementById('toast-container-custom');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container-custom';
                container.style.cssText = 'position: fixed; top: 30px; right: 30px; z-index: 9999; display: flex; flex-direction: column; gap: 1rem; pointer-events: none;';
                document.body.appendChild(container);
            }

            const toastId = 'toast-' + Date.now();
            const toastHtml = `
                <div id="${toastId}" class="toast-custom d-flex align-items-center text-white border-0 shadow-lg" 
                     style="background: ${bgColor}; border-radius: 12px; min-width: 320px; pointer-events: auto; animation: slideInRight 0.4s cubic-bezier(0.16, 1, 0.3, 1);">
                    <div class="d-flex align-items-center p-3 w-100 position-relative">
                        <div class="toast-icon me-3 d-flex align-items-center justify-content-center" 
                             style="width: 42px; height: 42px; background: rgba(255,255,255,0.2); border-radius: 10px;">
                            <i class="bi bi-${icon}" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div style="font-weight: 700; font-size: 1rem; margin-bottom: 2px;">${title}</div>
                            <div style="font-size: 0.85rem; opacity: 0.9;">${message}</div>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-2" style="font-size: 0.7rem; opacity: 0.7;" 
                                onclick="removeToast('${toastId}')"></button>
                        <div style="position: absolute; bottom: 0; left: 0; height: 3px; background: rgba(255,255,255,0.4); width: 100%; border-radius: 0 0 12px 12px; overflow: hidden;">
                            <div id="${toastId}-progress" style="height: 100%; background: white; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            `;

            const toastWrapper = document.createElement('div');
            toastWrapper.innerHTML = toastHtml;
            const toastElement = toastWrapper.firstElementChild;
            container.appendChild(toastElement);

            // Animación de barra de progreso y auto-eliminación
            const progressBar = document.getElementById(`${toastId}-progress`);
            const duration = 4000;
            const startTime = Date.now();

            function updateProgress() {
                const elapsed = Date.now() - startTime;
                const remaining = Math.max(0, 100 - (elapsed / duration) * 100);
                if (progressBar) progressBar.style.width = remaining + '%';

                if (elapsed < duration) {
                    requestAnimationFrame(updateProgress);
                } else {
                    removeToast(toastId);
                }
            }

            requestAnimationFrame(updateProgress);
        }

        function removeToast(id) {
            const toast = document.getElementById(id);
            if (toast) {
                toast.style.animation = 'fadeOut 0.4s forwards';
                toast.addEventListener('animationend', (e) => {
                    if (e.animationName === 'fadeOut') toast.remove();
                });
            }
        }

        // ── CAROUSEL FUNCTIONS ───────────────────────────────────────────
        function moveCarousel(productId, direction) {
            const carousel = document.getElementById(`carousel-${productId}`);
            if (!carousel) return;
            const track = carousel.querySelector('.eco-carousel__track');
            const images = track.querySelectorAll('.eco-carousel__img');
            const dots = carousel.querySelectorAll('.eco-carousel__dot');
            
            let activeIndex = Array.from(images).findIndex(img => img.classList.contains('active'));
            if (activeIndex === -1) activeIndex = 0;
            
            images[activeIndex].classList.remove('active');
            if (dots[activeIndex]) dots[activeIndex].classList.remove('active');
            
            activeIndex = (activeIndex + direction + images.length) % images.length;
            
            images[activeIndex].classList.add('active');
            if (dots[activeIndex]) dots[activeIndex].classList.add('active');
            
            track.style.transform = `translateX(-${activeIndex * 100}%)`;
        }

        function setCarousel(productId, index) {
            const carousel = document.getElementById(`carousel-${productId}`);
            if (!carousel) return;
            const track = carousel.querySelector('.eco-carousel__track');
            const images = track.querySelectorAll('.eco-carousel__img');
            const dots = carousel.querySelectorAll('.eco-carousel__dot');
            
            images.forEach(img => img.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            images[index].classList.add('active');
            if (dots[index]) dots[index].classList.add('active');
            
            track.style.transform = `translateX(-${index * 100}%)`;
        }

        // Estilos de animación globales
        if (!document.getElementById('toast-styles-global')) {
            const style = document.createElement('style');
            style.id = 'toast-styles-global';
            style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes fadeOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(50px); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }
    </script>
    <div id="scrollToTop" class="show-on-scroll" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="bi bi-leaf"></i>
    </div>

    <script>
        window.onscroll = function() {
            var btn = document.getElementById("scrollToTop");
            if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                btn.classList.add("show");
            } else {
                btn.classList.remove("show");
            }
        };
    </script>
</body>
</html>
