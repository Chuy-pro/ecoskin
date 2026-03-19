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
    /* Redundant styles removed - now using global eco-card and eco-grid in app.blade.php */
    
    /* ── CAROUSEL ─────────────────────────────────────────────── */
    .eco-carousel {
        position: relative;
        overflow: hidden;
    }
    .eco-carousel__track {
        display: flex;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
    }
    .eco-carousel__img {
        flex: 0 0 100%;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .eco-carousel__btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(4px);
        border: none;
        color: var(--color-charcoal);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s ease;
        opacity: 0;
    }
    .eco-carousel:hover .eco-carousel__btn {
        opacity: 1;
    }
    .eco-carousel__btn:hover {
        background: var(--color-tan);
        color: white;
    }
    .eco-carousel__btn--prev { left: 8px; }
    .eco-carousel__btn--next { right: 8px; }

    .eco-carousel__dots {
        position: absolute;
        bottom: 12px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 6px;
        z-index: 10;
    }
    .eco-carousel__dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.4);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .eco-carousel__dot.active {
        background: var(--color-tan);
        transform: scale(1.2);
    }

    .product-image .no-image {
        font-size: 4rem;
        color: rgba(0, 0, 0, 0.1);
    }

    .product-details {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        transition: background 0.3s ease;
    }
    
    .product-card:hover .product-details {
        background: var(--color-tan-light);
    }

    .product-title {
        font-size: 1.25rem;
        font-weight: 600;
        font-family: 'Cormorant Garamond', serif;
        color: var(--color-charcoal);
        margin-bottom: 0.75rem;
        transition: color 0.3s ease;
    }
    .product-title a:hover {
        color: var(--color-tan);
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
                @foreach($globalCategories ?? [] as $cat)
                    <a href="{{ route('home', array_merge(request()->except('category', 'page'), ['search' => $search, 'category' => $cat->slug])) }}"
                       class="cat-btn {{ $category === $cat->slug ? 'active' : '' }}">
                        <i class="bi {{ $cat->getIcon() }}"></i>
                        {{ $cat->name }}
                        <span class="cat-count">{{ $categoryCounts[$cat->slug] ?? 0 }}</span>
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
            <div class="eco-grid">
                @foreach($products as $product)
                    <div class="eco-card">
                        <!-- Imagen / Carrusel -->
                        <div class="eco-card__img-wrap eco-carousel" id="carousel-{{ $product->id }}" 
                             onclick="window.location.href='{{ route('products.show', $product) }}'" 
                             style="cursor: pointer;">
                            @php $allImages = $product->all_images; @endphp
                            
                            <div class="eco-carousel__track">
                                @if(count($allImages) > 0)
                                    @foreach($allImages as $index => $imgUrl)
                                        <img src="{{ $imgUrl }}" 
                                             alt="{{ $product->name }}" 
                                             class="eco-carousel__img {{ $index === 0 ? 'active' : '' }}"
                                             data-index="{{ $index }}">
                                    @endforeach
                                @else
                                    <div class="eco-card__img-placeholder d-flex align-items-center justify-content-center w-100 h-100" style="background: var(--color-cream);">
                                        <i class="bi bi-flower2" style="font-size: 3rem; color: var(--color-sage); opacity: 0.5;"></i>
                                    </div>
                                @endif
                            </div>

                            @if(count($allImages) > 1)
                                <button class="eco-carousel__btn eco-carousel__btn--prev" onclick="event.stopPropagation(); moveCarousel({{ $product->id }}, -1)" title="Anterior">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                                <button class="eco-carousel__btn eco-carousel__btn--next" onclick="event.stopPropagation(); moveCarousel({{ $product->id }}, 1)" title="Siguiente">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                                <div class="eco-carousel__dots">
                                    @foreach($allImages as $index => $imgUrl)
                                        <span class="eco-carousel__dot {{ $index === 0 ? 'active' : '' }}" 
                                              onclick="event.stopPropagation(); setCarousel({{ $product->id }}, {{ $index }})"></span>
                                    @endforeach
                                </div>
                            @endif

                            @if($product->category)
                                <span class="eco-card__badge">
                                    {{ $categories[$product->category] ?? $product->category }}
                                </span>
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="eco-card__body">
                            <h3 class="eco-card__title">
                                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-charcoal">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="eco-card__desc">{{ Str::limit($product->description, 75) }}</p>

                            <div class="eco-card__footer">
                                <div class="eco-card__price-row">
                                    <span class="eco-card__price">${{ number_format($product->price, 2) }}</span>
                                    <div class="text-end">
                                        @if($product->stock > 0)
                                            <span class="eco-card__stock text-success">Disponible: {{ $product->stock }}</span>
                                        @else
                                            <span class="badge bg-danger" style="font-size: 0.65rem;">Agotado</span>
                                        @endif
                                    </div>
                                </div>
                                <button class="btn btn-tan-premium btn-rounded-pill w-100 py-2"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}
                                        onclick="addToCartWithFeedback(this, {{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->hasImage() ? $product->image_url : '' }}', {{ $product->stock }})">
                                    <i class="bi {{ $product->stock > 0 ? 'bi-cart-plus-fill' : 'bi-slash-circle' }} fs-5"></i>
                                    <span>{{ $product->stock > 0 ? 'Agregar al Carrito' : 'Sin Stock' }}</span>
                                </button>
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
// Redundant carrusel and cart functions removed - now using global versions in app.blade.php
</script>
@endsection
