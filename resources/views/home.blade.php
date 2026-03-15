@extends('layouts.app')

@section('content')
<style>
    .dashboard-container {
        background: var(--color-cream);
        min-height: calc(100vh - 76px);
        padding: 3rem 0;
        margin: -1.5rem -0.75rem 0;
    }

    .welcome-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 2rem;
        border: none;
    }

    .welcome-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .welcome-icon {
        width: 70px;
        height: 70px;
        background: var(--color-forest);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        box-shadow: 0 5px 15px rgba(88, 98, 74, 0.25);
    }

    .welcome-icon i {
        font-size: 2rem;
        color: white;
    }

    .welcome-text h2 {
        margin: 0;
        color: var(--color-charcoal);
        font-family: 'Cormorant Garamond', serif;
        font-weight: 600;
        font-size: 2rem;
    }

    .welcome-text p {
        margin: 0.5rem 0 0;
        color: var(--color-sage);
        font-size: 1rem;
    }

    /* Barra de Búsqueda */
    .search-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .search-wrapper {
        position: relative;
        max-width: 600px;
        margin: 0 auto;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--color-sage);
        font-size: 1.25rem;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e0e6ed;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--color-sage);
        box-shadow: 0 0 0 0.2rem rgba(162, 165, 141, 0.2);
    }

    .clear-search {
        position: absolute;
        right: 0.5rem;
        top: 50%;
        transform: translateY(-50%);
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: none;
    }

    .clear-search.show {
        display: block;
    }

    .clear-search:hover {
        background: #c82333;
    }

    .search-help {
        text-align: center;
        margin-top: 0.75rem;
        font-size: 0.9rem;
        color: #718096;
    }

    .search-results {
        text-align: center;
        color: white;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
        font-weight: 500;
    }

    .search-results strong {
        color: var(--color-tan);
    }

    .section-title {
        color: var(--color-charcoal);
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        border-bottom: 1px solid rgba(162, 165, 141, 0.4);
        padding-bottom: 0.75rem;
    }

    .section-title i {
        margin-right: 0.75rem;
        font-size: 1.6rem;
        color: var(--color-tan);
    }

    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        height: 100%;
        border: none;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .product-image {
        height: 220px;
        background: linear-gradient(135deg, var(--color-cream) 0%, #d8ddd2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-image .no-image {
        font-size: 4rem;
        color: rgba(0, 0, 0, 0.1);
    }

    .product-body {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-title {
        font-size: 1.15rem;
        font-weight: 600;
        font-family: 'Cormorant Garamond', serif;
        color: var(--color-charcoal);
        margin-bottom: 0.75rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-description {
        color: var(--color-sage);
        font-size: 0.9rem;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 60px;
        flex: 1;
    }

    .product-footer {
        margin-top: auto;
    }

    .product-price {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 2px solid #f7fafc;
        margin-bottom: 1rem;
    }

    .price-tag {
        font-size: 1.4rem;
        font-weight: 600;
        font-family: 'Cormorant Garamond', serif;
        color: var(--color-forest);
    }

    .price-label {
        font-size: 0.7rem;
        color: var(--color-sage);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Botón Agregar al Carrito */
    .btn-add-cart {
        background: var(--color-forest);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-weight: 500;
        letter-spacing: 0.04em;
        color: var(--color-cream);
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(88, 98, 74, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
    }

    .btn-add-cart::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-add-cart:active::before {
        width: 300px;
        height: 300px;
    }

    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(88, 98, 74, 0.35);
        background: var(--color-charcoal);
        color: var(--color-cream);
    }

    .btn-add-cart:active {
        transform: translateY(0) scale(0.98);
    }

    .btn-add-cart i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .btn-add-cart:hover i {
        transform: scale(1.15) rotate(8deg);
    }

    .btn-add-cart.added {
        background: var(--color-sage) !important;
        box-shadow: 0 4px 15px rgba(162, 165, 141, 0.4) !important;
    }

    .btn-add-cart.added i {
        animation: cartBounce 0.6s ease;
    }

    @keyframes cartBounce {
        0%, 100% { transform: scale(1); }
        25% { transform: scale(1.3) rotate(-10deg); }
        50% { transform: scale(0.9) rotate(10deg); }
        75% { transform: scale(1.2) rotate(-5deg); }
    }

    .empty-state {
        background: white;
        border-radius: 15px;
        padding: 3rem 2rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .empty-state-icon {
        width: 100px;
        height: 100px;
        background: var(--color-forest);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .empty-state-icon i {
        font-size: 3rem;
        color: var(--color-cream);
    }

    .empty-state h4 {
        color: var(--color-charcoal);
        font-family: 'Cormorant Garamond', serif;
        font-weight: 600;
        font-size: 1.5rem;
        margin-bottom: 0.75rem;
    }

    .empty-state p {
        color: var(--color-sage);
        margin: 0 0 1rem 0;
    }

    .btn-clear-search {
        background: var(--color-forest);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 2rem;
        font-weight: 500;
        letter-spacing: 0.04em;
        color: var(--color-cream);
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(88, 98, 74, 0.25);
    }

    .btn-clear-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(88, 98, 74, 0.35);
        color: var(--color-cream);
        background: var(--color-charcoal);
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.5rem;
        color: white;
    }

    .stat-icon.purple {
        background: var(--color-forest);
    }

    .stat-icon.pink {
        background: var(--color-tan);
    }

    .stat-icon.blue {
        background: var(--color-sage);
    }

    .stat-content h3 {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 600;
        font-family: 'Cormorant Garamond', serif;
        color: var(--color-charcoal);
    }

    .stat-content p {
        margin: 0.25rem 0 0;
        font-size: 0.85rem;
        color: var(--color-sage);
        letter-spacing: 0.03em;
        text-transform: uppercase;
        font-size: 0.75rem;
    }

    /* Contenedor de paginación */
    .pagination-wrapper {
        padding: 1rem 0;
    }

    /* ============ NOSOTROS ============ */
    .nosotros-section {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        overflow: hidden;
        position: relative;
    }

    .nosotros-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--color-forest), var(--color-tan), var(--color-sage));
    }

    .nosotros-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .nosotros-badge {
        display: inline-block;
        background: var(--color-forest);
        color: var(--color-cream);
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 0.35rem 1rem;
        border-radius: 50px;
        margin-bottom: 0.75rem;
    }

    .nosotros-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.2rem;
        font-weight: 600;
        color: var(--color-charcoal);
        margin: 0 0 0.5rem;
    }

    .nosotros-subtitle {
        color: var(--color-sage);
        font-size: 1rem;
        margin: 0;
        max-width: 600px;
        margin: 0 auto;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .team-card {
        text-align: center;
        padding: 1.5rem 1rem;
        border-radius: 16px;
        background: var(--color-cream);
        transition: all 0.3s ease;
        border: 1px solid rgba(162,165,141,0.2);
    }

    .team-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(88,98,74,0.15);
        background: white;
    }

    .team-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin: 0 auto 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 600;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    .team-avatar.av1 { background: linear-gradient(135deg, var(--color-forest), #3d4935); }
    .team-avatar.av2 { background: linear-gradient(135deg, var(--color-tan), #9c7d57); }
    .team-avatar.av3 { background: linear-gradient(135deg, var(--color-sage), #7a7d6c); }
    .team-avatar.av4 { background: linear-gradient(135deg, #7a9e7e, #557a5a); }
    .team-avatar.av5 { background: linear-gradient(135deg, #c4956a, #a0724a); }

    .team-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--color-charcoal);
        margin-bottom: 0.25rem;
    }

    .team-role {
        font-size: 0.8rem;
        color: var(--color-sage);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin: 0;
    }

    .nosotros-story {
        background: linear-gradient(135deg, var(--color-cream), #d8ddd2);
        border-radius: 16px;
        padding: 2rem;
        margin-top: 2rem;
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .nosotros-story-icon {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
        background: var(--color-forest);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
    }

    .nosotros-story-text h4 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--color-charcoal);
        margin-bottom: 0.5rem;
    }

    .nosotros-story-text p {
        color: var(--color-sage);
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.6;
    }

    /* ============ CATEGORY FILTERS ============ */
    .filter-label {
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.2rem;
        color: var(--color-charcoal);
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .filter-label i {
        color: var(--color-sage);
        font-size: 1.2rem;
    }

    .category-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-top: 1.25rem;
        justify-content: center;
    }

    .cat-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 1rem;
        border-radius: 50px;
        border: 2px solid rgba(162,165,141,0.35);
        background: white;
        color: var(--color-charcoal);
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .cat-btn:hover {
        border-color: var(--color-forest);
        background: var(--color-cream);
        color: var(--color-forest);
        transform: translateY(-2px);
        text-decoration: none;
    }

    .cat-btn.active {
        background: var(--color-forest);
        border-color: var(--color-forest);
        color: white;
        box-shadow: 0 4px 12px rgba(88,98,74,0.3);
    }

    .cat-btn .cat-count {
        background: rgba(255,255,255,0.25);
        border-radius: 50px;
        padding: 0.1rem 0.45rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .cat-btn:not(.active) .cat-count {
        background: var(--color-cream);
        color: var(--color-sage);
    }

    /* Category badge on product card */
    .product-category-badge {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: rgba(88,98,74,0.85);
        color: white;
        font-size: 0.7rem;
        font-weight: 500;
        padding: 0.2rem 0.6rem;
        border-radius: 50px;
        letter-spacing: 0.05em;
        backdrop-filter: blur(4px);
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 2rem 0;
        }

        .welcome-header {
            flex-direction: column;
            text-align: center;
        }

        .welcome-icon {
            margin-right: 0;
            margin-bottom: 1rem;
        }

        .product-image {
            height: 180px;
        }

        .stats-container {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="dashboard-container">
    <div class="container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-header">
                <div class="welcome-icon">
                    <i class="bi bi-emoji-smile"></i>
                </div>
                <div class="welcome-text">
                    <h2>¡Hola, {{ Auth::user()->name }}! 👋</h2>
                    <p>Bienvenido a tu panel de control. Explora y agrega productos a tu carrito.</p>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>


        <!-- Search Bar -->

        <div class="search-card">
            <form method="GET" action="{{ route('home') }}" id="searchForm">
                <div class="search-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text"
                           name="search"
                           id="searchInput"
                           class="search-input"
                           placeholder="Buscar productos por nombre, descripción o precio..."
                           value="{{ $search }}"
                           autocomplete="off">
                    <button type="button" class="clear-search {{ $search ? 'show' : '' }}" id="clearSearch">
                        <i class="bi bi-x-lg"></i> Limpiar
                    </button>
                </div>
                <div class="search-help">
                    <i class="bi bi-info-circle-fill"></i>
                    Escribe para buscar productos en tiempo real
                </div>
            </form>

            <!-- Category Filter Buttons -->
            <div class="filter-label">
                <i class="bi bi-tags me-1"></i> Categorías:
            </div>
            <div class="category-filters">
                <a href="{{ route('home', array_merge(request()->except('category', 'page'), ['search' => $search])) }}"
                   class="cat-btn {{ !$category ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Todos
                    <span class="cat-count">{{ $totalProducts }}</span>
                </a>
                @foreach($categories as $key => $label)
                    <a href="{{ route('home', array_merge(request()->except('category', 'page'), ['search' => $search, 'category' => $key])) }}"
                       class="cat-btn {{ $category === $key ? 'active' : '' }}">
                        @if($key === 'balsamos') <i class="bi bi-droplet-fill"></i>
                        @elseif($key === 'mascarillas_polvo') <i class="bi bi-stars"></i>
                        @elseif($key === 'cremas_faciales') <i class="bi bi-heart-fill"></i>
                        @elseif($key === 'cremas_corporales') <i class="bi bi-person-fill"></i>
                        @elseif($key === 'jabones') <i class="bi bi-flower1"></i>
                        @endif
                        {{ $label }}
                        <span class="cat-count">{{ $categoryCounts[$key] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Search Results -->
        @if($search)
            <div class="search-results">
                <i class="bi bi-filter-circle-fill me-2"></i>
                Resultados para "<strong>{{ $search }}</strong>": {{ $products->total() }} producto(s) encontrado(s)
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $totalProducts }}</h3>
                    <p>Productos Totales</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="stat-content">
                    <h3>${{ number_format($avgPrice, 2) }}</h3>
                    <p>Precio Promedio</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $products->total() }}</h3>
                    <p>{{ $search ? 'Encontrados' : 'Disponibles' }}</p>
                </div>
            </div>
        </div>

        <!-- Products Section -->
        <div class="section-title">
            <i class="bi bi-bag-check-fill"></i>
            <span>
                @if($search)
                    Resultados de Búsqueda
                @elseif($category)
                    {{ $categories[$category] ?? 'Productos' }}
                @else
                    Catálogo de Productos
                @endif
            </span>
        </div>

        @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $product)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="product-card">
                            <div class="product-image">
                                @if($product->hasImage())
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                @else
                                    <i class="bi bi-image no-image"></i>
                                @endif
                                @if($product->category)
                                    <span class="product-category-badge">
                                        {{ $categories[$product->category] ?? $product->category }}
                                    </span>
                                @endif
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">{{ $product->name }}</h5>
                                <p class="product-description">{{ $product->description }}</p>
                                <div class="product-footer">
                                    <div class="product-price">
                                        <div>
                                            <div class="price-label">Precio</div>
                                            <div class="price-tag">${{ number_format($product->price, 2) }}</div>
                                        </div>
                                        <div class="text-end">
                                            @if($product->stock > 0)
                                                <div class="price-label">Disponible</div>
                                                <div class="stock-count text-success fw-bold">{{ $product->stock }} unidades</div>
                                            @else
                                                <div class="badge bg-danger">Agotado</div>
                                            @endif
                                        </div>
                                    </div>
                                    <button class="eco-card__btn-cart"
                                            {{ $product->stock <= 0 ? 'disabled' : '' }}
                                            onclick="addToCartWithFeedback(this, {{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->hasImage() ? $product->image_url : '' }}', {{ $product->stock }})">
                                        <i class="bi {{ $product->stock > 0 ? 'bi-cart-plus-fill' : 'bi-slash-circle' }}"></i>
                                        <span>{{ $product->stock > 0 ? 'Agregar' : 'Sin Stock' }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            {{ $products->links('vendor.pagination.custom') }}
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <h4>No se encontraron productos</h4>
                <p>No hay productos que coincidan con tu búsqueda "{{ $search }}"</p>
                <p class="text-muted">Intenta con otras palabras clave o explora el catálogo completo.</p>
                <a href="{{ route('home') }}" class="btn btn-clear-search">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Ver Todos los Productos
                </a>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');
    const clearButton = document.getElementById('clearSearch');
    let searchTimeout;

    // Búsqueda automática
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const value = this.value.trim();

            // Mostrar/ocultar botón de limpiar
            if (value.length > 0) {
                clearButton.classList.add('show');
            } else {
                clearButton.classList.remove('show');
            }

            // Búsqueda automática después de 500ms
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (value.length >= 3 || value.length === 0) {
                    searchForm.submit();
                }
            }, 500);
        });
    }

    // Limpiar búsqueda
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            clearButton.classList.remove('show');
            window.location.href = "{{ route('home') }}";
        });
    }
});

// FUNCIÓN MEJORADA PARA AGREGAR AL CARRITO CON FEEDBACK VISUAL
function addToCartWithFeedback(button, productId, productName, productPrice, productImage, stock) {
    const originalContent = button.innerHTML;
    const originalClass = button.className;

    try {
        button.disabled = true;
        button.innerHTML = '<i class="bi bi-arrow-repeat"></i><span>Agregando...</span>';
        button.style.opacity = '0.8';

        console.log('Agregando al carrito:', {productId, productName, productPrice, stock});
        
        const result = addToCart(productId, productName, productPrice, productImage, stock);

        if (result !== false) {
            setTimeout(() => {
                button.className = originalClass + ' added';
                button.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>¡Agregado!</span>';
                button.style.opacity = '1';

                if (typeof createCartParticles === 'function') {
                    try {
                        createCartParticles(button);
                    } catch (e) {
                        console.error('Error en partículas:', e);
                    }
                }

                setTimeout(() => {
                    button.innerHTML = originalContent;
                    button.className = originalClass;
                    button.disabled = false;
                    button.style.opacity = '1';
                }, 2000);
            }, 300);
        } else {
            console.warn('addToCart devolvió false');
            button.innerHTML = originalContent;
            button.disabled = false;
            button.style.opacity = '1';
        }
    } catch (error) {
        console.error('Error al agregar al carrito:', error);
        button.innerHTML = originalContent;
        button.disabled = false;
        button.style.opacity = '1';
    }
}

// Función para crear efecto de partículas
function createCartParticles(button) {
    const rect = button.getBoundingClientRect();
    const colors = ['#58624A', '#BA9B72', '#A2A58D', '#2D2D26'];

    for (let i = 0; i < 6; i++) {
        const particle = document.createElement('div');
        particle.style.cssText = `
            position: fixed;
            width: 8px;
            height: 8px;
            background: ${colors[Math.floor(Math.random() * colors.length)]};
            border-radius: 50%;
            top: ${rect.top + rect.height / 2}px;
            left: ${rect.left + rect.width / 2}px;
            pointer-events: none;
            z-index: 9999;
            animation: particleFloat ${0.6 + Math.random() * 0.4}s ease-out forwards;
        `;

        const angle = (Math.PI * 2 * i) / 6;
        const distance = 50 + Math.random() * 30;
        const tx = Math.cos(angle) * distance;
        const ty = Math.sin(angle) * distance;

        particle.style.setProperty('--tx', tx + 'px');
        particle.style.setProperty('--ty', ty + 'px');

        document.body.appendChild(particle);
        setTimeout(() => particle.remove(), 1000);
    }

    if (!document.getElementById('particle-animation')) {
        const style = document.createElement('style');
        style.id = 'particle-animation';
        style.textContent = `
            @keyframes particleFloat {
                0% { transform: translate(0, 0) scale(1); opacity: 1; }
                100% { transform: translate(var(--tx), var(--ty)) scale(0); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    }
}
</script>
@endsection
