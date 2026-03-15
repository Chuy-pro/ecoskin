@extends('layouts.app')

@section('content')

{{-- ====================================================
     ECOSKIN — Página de bienvenida / catálogo público
     Paleta: #E6EADD · #BA9B72 · #A2A58D · #58624A · #2D2D26
==================================================== --}}

<!-- ╔══ HERO ══════════════════════════════════════════════════════╗ -->
<section class="eco-hero">
    <!-- Decoradores orgánicos -->
    <div class="eco-hero__bg-circle eco-hero__bg-circle--1"></div>
    <div class="eco-hero__bg-circle eco-hero__bg-circle--2"></div>

    <div class="container eco-hero__inner">
        <div class="eco-hero__content">
            <span class="eco-hero__tag">
                <i class="bi bi-flower1 me-1"></i> 100% Natural &amp; Orgánico
            </span>
            <h1 class="eco-hero__title">
                Belleza que nace<br>
                <em>de la naturaleza</em>
            </h1>
            <p class="eco-hero__subtitle">
                Cosméticos formulados con ingredientes naturales seleccionados,
                sin parabenos, crueldad free y empaques eco‑amigables.
            </p>
            <div class="eco-hero__badges">
                <span class="eco-badge"><i class="bi bi-leaf-fill me-1"></i>Sin químicos dañinos</span>
                <span class="eco-badge"><i class="bi bi-heart-fill me-1"></i>Cruelty-free</span>
                <span class="eco-badge"><i class="bi bi-recycle me-1"></i>Eco-packaging</span>
            </div>
        </div>
        <div class="eco-hero__visual d-none d-lg-flex">
            <div class="eco-hero__visual-circle">
                <i class="bi bi-flower3"></i>
            </div>
            <div class="eco-hero__visual-orbit eco-hero__visual-orbit--1">
                <span><i class="bi bi-droplet-fill"></i></span>
            </div>
            <div class="eco-hero__visual-orbit eco-hero__visual-orbit--2">
                <span><i class="bi bi-sun-fill"></i></span>
            </div>
            <div class="eco-hero__visual-orbit eco-hero__visual-orbit--3">
                <span><i class="bi bi-wind"></i></span>
            </div>
        </div>
    </div>
</section>


<!-- ╔══ SEARCH ════════════════════════════════════════════════════╗ -->
<div class="eco-search-wrap" id="productos">
    <div class="container">
        <form method="GET" action="{{ route('welcome') }}" id="searchForm">
            <div class="eco-search">
                <i class="bi bi-search eco-search__icon"></i>
                <input type="text"
                       name="search"
                       id="searchInput"
                       class="eco-search__input"
                       placeholder="Buscar productos naturales…"
                       value="{{ $search }}"
                       autocomplete="off">
                @if($search)
                    <a href="{{ route('welcome') }}" class="eco-search__clear" title="Limpiar">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
                <button type="submit" class="eco-search__btn">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>
            </div>
            @if($search)
                <p class="eco-search__hint">
                    <i class="bi bi-filter-circle me-1"></i>
                    Resultados para "<strong>{{ $search }}</strong>": {{ $products->total() }} producto(s)
                </p>
            @else
                <p class="eco-search__hint">
                    <i class="bi bi-info-circle me-1"></i> Búsqueda automática desde 3 caracteres
                </p>
            @endif
        </form>

        <!-- Filtro por categoría debajo del buscador -->
        <div class="eco-search__hint" style="margin-top: 2rem; margin-bottom: 0.5rem; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: #58624A; font-weight: 600;">
            <i class="bi bi-tags-fill me-1"></i> Categorías
        </div>
        <div class="eco-cat-filter">
            <a href="{{ route('welcome') }}{{ $search ? '?search='.$search : '' }}"
               class="eco-cat-pill {{ !request('category') ? 'active' : '' }}">
                <i class="bi bi-grid-fill me-1"></i> Todos
            </a>
            <a href="{{ route('welcome') }}?category=balsamos{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'balsamos' ? 'active' : '' }}">
                <i class="bi bi-droplet-half me-1"></i> Bálsamos
            </a>
            <a href="{{ route('welcome') }}?category=mascarillas_polvo{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'mascarillas_polvo' ? 'active' : '' }}">
                <i class="bi bi-stars me-1"></i> Mascarillas en Polvo
            </a>
            <a href="{{ route('welcome') }}?category=cremas_faciales{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'cremas_faciales' ? 'active' : '' }}">
                <i class="bi bi-brightness-high me-1"></i> Cremas Faciales
            </a>
            <a href="{{ route('welcome') }}?category=cremas_corporales{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'cremas_corporales' ? 'active' : '' }}">
                <i class="bi bi-heart-pulse me-1"></i> Cremas Corporales
            </a>
            <a href="{{ route('welcome') }}?category=jabones{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'jabones' ? 'active' : '' }}">
                <i class="bi bi-gem me-1"></i> Jabones
            </a>
    </div>
</div>

<!-- ╔══ NOSOTROS TEASER ══════════════════════════════════════════════╗ -->
<section class="eco-nosotros-teaser">
    <div class="container">
        <div class="eco-teaser-card">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="eco-teaser__title">Nuestra Esencia Natural</h2>
                    <p class="eco-teaser__text">
                        En EcoSkin, creemos que la belleza no debe comprometer la salud ni el planeta.
                        Descubre nuestra historia, nuestro equipo y el amor con el que creamos cada producto.
                    </p>
                    <a href="{{ route('nosotros') }}" class="eco-teaser__link">
                        Conoce más sobre nosotros <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="eco-teaser__visual">
                        <i class="bi bi-people-fill"></i>
                        <div class="eco-teaser__dots"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.eco-nosotros-teaser {
    padding: 4rem 0;
    background: #fdfdfd;
}
.eco-teaser-card {
    background: #58624A;
    color: #E6EADD;
    padding: 3.5rem;
    border-radius: 30px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(88,98,74,0.15);
}
.eco-teaser__title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.8rem;
    margin-bottom: 1.5rem;
}
.eco-teaser__text {
    font-size: 1.15rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    max-width: 500px;
    line-height: 1.7;
}
.eco-teaser__link {
    display: inline-flex;
    align-items: center;
    background: #BA9B72;
    color: #2D2D26;
    padding: 1rem 2.5rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}
.eco-teaser__link:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    color: #2D2D26;
    background: #E6EADD;
}
.eco-teaser__visual {
    width: 200px;
    height: 200px;
    background: rgba(230,234,221,0.1);
    border-radius: 50%;
    margin-left: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.eco-teaser__visual i {
    font-size: 6rem;
    opacity: 0.3;
}
.eco-teaser__dots {
    position: absolute;
    width: 100px;
    height: 100px;
    top: -20px;
    right: -20px;
    background-image: radial-gradient(#BA9B72 2px, transparent 2px);
    background-size: 15px 15px;
    opacity: 0.4;
}
</style>

<!-- ╔══ STATS BAR ═════════════════════════════════════════════════╗ -->
<div class="eco-stats-bar">
    <div class="container">
        <div class="eco-stats">
            <div class="eco-stat">
                <i class="bi bi-box-seam"></i>
                <div>
                    <strong id="productCounter">{{ $products->total() }}</strong>
                    <span>{{ $search ? 'Encontrados' : 'Productos' }}</span>
                </div>
            </div>
            <div class="eco-stat-divider"></div>
            <div class="eco-stat">
                <i class="bi bi-truck"></i>
                <div>
                    <strong>Gratis</strong>
                    <span>Envío rápido</span>
                </div>
            </div>
            <div class="eco-stat-divider"></div>
            <div class="eco-stat">
                <i class="bi bi-shield-check"></i>
                <div>
                    <strong>100%</strong>
                    <span>Ingredientes naturales</span>
                </div>
            </div>
            <div class="eco-stat-divider"></div>
            <div class="eco-stat">
                <i class="bi bi-award"></i>
                <div>
                    <strong>4.9 ★</strong>
                    <span>Valoración</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ╔══ PRODUCTS ══════════════════════════════════════════════════╗ -->
<section class="eco-catalog">
    <div class="container">

        <!-- Cabecera de sección -->
        <div class="eco-section-heading">
            <span class="eco-section-heading__line"></span>
            <h2 class="eco-section-heading__title">
                @if(request('category'))
                    @php $catLabels=['balsamos'=>'Bálsamos','mascarillas_polvo'=>'Mascarillas en Polvo','cremas_faciales'=>'Cremas Faciales','cremas_corporales'=>'Cremas Corporales','jabones'=>'Jabones']; @endphp
                    {{ $catLabels[request('category')] ?? 'Productos' }}
                @elseif($search)
                    Resultados de búsqueda
                @else
                    Nuestros Productos
                @endif
            </h2>
            <span class="eco-section-heading__line"></span>
        </div>

        <!-- Filtro de categoría (bajo la cabecera del catálogo) -->
        <div class="eco-cat-filter eco-cat-filter--catalog">
            <a href="{{ route('welcome') }}{{ $search ? '?search='.$search : '' }}"
               class="eco-cat-pill {{ !request('category') ? 'active' : '' }}">
                <i class="bi bi-grid-fill me-1"></i> Todos
            </a>
            <a href="{{ route('welcome') }}?category=balsamos{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'balsamos' ? 'active' : '' }}">
                <i class="bi bi-droplet-half me-1"></i> Bálsamos
            </a>
            <a href="{{ route('welcome') }}?category=mascarillas_polvo{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'mascarillas_polvo' ? 'active' : '' }}">
                <i class="bi bi-stars me-1"></i> Mascarillas en Polvo
            </a>
            <a href="{{ route('welcome') }}?category=cremas_faciales{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'cremas_faciales' ? 'active' : '' }}">
                <i class="bi bi-brightness-high me-1"></i> Cremas Faciales
            </a>
            <a href="{{ route('welcome') }}?category=cremas_corporales{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'cremas_corporales' ? 'active' : '' }}">
                <i class="bi bi-heart-pulse me-1"></i> Cremas Corporales
            </a>
            <a href="{{ route('welcome') }}?category=jabones{{ $search ? '&search='.$search : '' }}"
               class="eco-cat-pill {{ request('category') === 'jabones' ? 'active' : '' }}">
                <i class="bi bi-gem me-1"></i> Jabones
            </a>
        </div>


        @if($products->count() > 0)
            <div class="eco-grid" id="productsGrid">
                @foreach($products as $product)
                    <div class="eco-card product-item">

                        <!-- Imagen -->
                        <div class="eco-card__img-wrap">
                            @if($product->hasImage())
                                <img src="{{ $product->image_url }}"
                                     alt="{{ $product->name }}"
                                     class="eco-card__img">
                            @else
                                <div class="eco-card__img-placeholder">
                                    <i class="bi bi-flower2"></i>
                                </div>
                            @endif

                            <!-- Badge natural -->
                            <span class="eco-card__badge">Natural</span>

                            <!-- Botón favorito -->
                            <button class="eco-card__fav" onclick="toggleFavorite(this)" title="Favorito">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <!-- Cuerpo -->
                        <div class="eco-card__body">
                            <h6 class="eco-card__name">{{ Str::limit($product->name, 50) }}</h6>
                            <p class="eco-card__desc">{{ Str::limit($product->description, 75) }}</p>

                            <!-- Estrellas -->
                            <div class="eco-card__stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <small>(4.5)</small>
                            </div>

                                <!-- Precio y Stock -->
                                <div class="eco-card__footer">
                                    <div class="eco-card__price-block">
                                        <div class="d-flex flex-column">
                                            <span class="eco-card__price-old">${{ number_format($product->price * 1.15, 2) }}</span>
                                            <span class="eco-card__price">${{ number_format($product->price, 2) }}</span>
                                        </div>
                                        <div class="ms-3 text-end">
                                            @if($product->stock > 0)
                                                <small class="text-success fw-bold d-block" style="font-size: 0.75rem;">{{ $product->stock }} <br>unidades</small>
                                            @else
                                                <span class="badge bg-danger" style="font-size: 0.65rem;">Agotado</span>
                                            @endif
                                        </div>
                                    </div>
                                    <button class="eco-card__btn-cart"
                                            {{ $product->stock <= 0 ? 'disabled' : '' }}
                                            onclick="addToCartFromWelcome({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->hasImage() ? $product->image_url : '' }}', {{ $product->stock }})">
                                        <i class="bi {{ $product->stock > 0 ? 'bi-cart-plus-fill' : 'bi-slash-circle' }}"></i>
                                        <span>{{ $product->stock > 0 ? 'Agregar' : 'Sin Stock' }}</span>
                                    </button>
                                </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginación -->
            <div class="eco-pagination-wrap">
                {{ $products->links('vendor.pagination.custom') }}
            </div>

        @else
            <!-- Empty State -->
            <div class="eco-empty">
                <div class="eco-empty__icon">
                    <i class="bi bi-search"></i>
                </div>
                <h4>Sin resultados para "{{ $search }}"</h4>
                <p>Intenta con otras palabras clave o explora todo nuestro catálogo.</p>
                <a href="{{ route('welcome') }}" class="eco-btn eco-btn--primary">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Ver todos los productos
                </a>
            </div>
        @endif
    </div>
</section>

<!-- ╔══ CARACTERÍSTICAS ════════════════════════════════════════════╗ -->
<section class="eco-features">
    <div class="container">
        <div class="eco-features__grid">
            <div class="eco-feature">
                <div class="eco-feature__icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h5>Ingredientes seguros</h5>
                <p>Formulaciones dermatológicamente probadas, sin sulfatos ni parabenos.</p>
            </div>
            <div class="eco-feature">
                <div class="eco-feature__icon">
                    <i class="bi bi-truck"></i>
                </div>
                <h5>Envío rápido</h5>
                <p>Recibe tu pedido en casa. Envío gratis en compras mayores a $500.</p>
            </div>
            <div class="eco-feature">
                <div class="eco-feature__icon">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <h5>30 días de garantía</h5>
                <p>Si no estás satisfecha, te devolvemos tu dinero sin preguntas.</p>
            </div>
            <div class="eco-feature">
                <div class="eco-feature__icon">
                    <i class="bi bi-leaf"></i>
                </div>
                <h5>Eco-friendly</h5>
                <p>Empaques biodegradables y compromiso con el medio ambiente.</p>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* ══════════════════════════════════════════════════════════════
   ECOSKIN — Estilos de la página de bienvenida
   Paleta: cream #E6EADD · tan #BA9B72 · sage #A2A58D
           forest #58624A · charcoal #2D2D26
══════════════════════════════════════════════════════════════ */

/* ── HERO ─────────────────────────────────────────────────── */
.eco-hero {
    position: relative;
    background: var(--color-charcoal);
    overflow: hidden;
    padding: 5rem 0 4rem;
    margin: -1.5rem -0.75rem 0;
}

.eco-hero__bg-circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.06;
    background: var(--color-tan);
    pointer-events: none;
}
.eco-hero__bg-circle--1 {
    width: 600px; height: 600px;
    top: -200px; right: -100px;
}
.eco-hero__bg-circle--2 {
    width: 300px; height: 300px;
    bottom: -80px; left: -60px;
    background: var(--color-sage);
    opacity: 0.08;
}

.eco-hero__inner {
    display: flex;
    align-items: center;
    gap: 4rem;
    position: relative;
    z-index: 1;
}

.eco-hero__content {
    flex: 1;
}

.eco-hero__tag {
    display: inline-flex;
    align-items: center;
    background: rgba(186,155,114,0.18);
    color: var(--color-tan);
    border: 1px solid rgba(186,155,114,0.3);
    border-radius: 50px;
    padding: 0.4rem 1.1rem;
    font-size: 0.8rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
}

.eco-hero__title {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 400;
    font-size: clamp(2.5rem, 5vw, 3.8rem);
    color: var(--color-cream);
    line-height: 1.2;
    margin-bottom: 1.25rem;
}
.eco-hero__title em {
    font-style: italic;
    color: var(--color-tan);
}

.eco-hero__subtitle {
    color: rgba(230,234,221,0.7);
    font-size: 1.05rem;
    line-height: 1.7;
    max-width: 480px;
    margin-bottom: 2rem;
}

.eco-hero__badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
}

.eco-badge {
    background: rgba(162,165,141,0.15);
    border: 1px solid rgba(162,165,141,0.3);
    color: var(--color-sage);
    border-radius: 50px;
    padding: 0.35rem 1rem;
    font-size: 0.8rem;
    letter-spacing: 0.03em;
}

/* Visual decorativo */
.eco-hero__visual {
    position: relative;
    width: 320px;
    height: 320px;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
}

.eco-hero__visual-circle {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(88,98,74,0.3);
    border: 2px solid rgba(186,155,114,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 6rem;
    color: rgba(186,155,114,0.5);
    animation: ecoFloat 5s ease-in-out infinite;
}

@keyframes ecoFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}

.eco-hero__visual-orbit {
    position: absolute;
    animation: ecoOrbit 8s linear infinite;
}
.eco-hero__visual-orbit--2 { animation-duration: 12s; animation-direction: reverse; }
.eco-hero__visual-orbit--3 { animation-duration: 10s; }

.eco-hero__visual-orbit span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    background: var(--color-forest);
    border-radius: 50%;
    font-size: 1.1rem;
    color: var(--color-cream);
    box-shadow: 0 4px 16px rgba(88,98,74,0.4);
}

.eco-hero__visual-orbit--1 { top: 20px; right: 40px; }
.eco-hero__visual-orbit--2 { bottom: 30px; left: 20px; }
.eco-hero__visual-orbit--3 { top: 50%; right: 0; }

@keyframes ecoOrbit {
    from { transform: rotate(0deg) translateX(30px) rotate(0deg); }
    to   { transform: rotate(360deg) translateX(30px) rotate(-360deg); }
}

/* ── SEARCH ───────────────────────────────────────────────── */
.eco-search-wrap {
    background: white;
    padding: 1.5rem 0 1rem;
    box-shadow: 0 4px 20px rgba(45,45,38,0.08);
    position: sticky;
    top: 0;
    z-index: 800;
}

.eco-search {
    display: flex;
    align-items: center;
    background: var(--color-cream);
    border: 1.5px solid rgba(162,165,141,0.4);
    border-radius: 50px;
    padding: 0.3rem 0.4rem 0.3rem 1.25rem;
    gap: 0.75rem;
    max-width: 680px;
    margin: 0 auto;
    transition: border-color 0.3s, box-shadow 0.3s;
}
.eco-search:focus-within {
    border-color: var(--color-sage);
    box-shadow: 0 0 0 3px rgba(162,165,141,0.18);
}

.eco-search__icon {
    color: var(--color-sage);
    font-size: 1.1rem;
    flex-shrink: 0;
}

.eco-search__input {
    flex: 1;
    border: none;
    background: transparent;
    font-family: 'Jost', sans-serif;
    font-size: 0.98rem;
    color: var(--color-charcoal);
    outline: none;
}
.eco-search__input::placeholder { color: var(--color-sage); }

.eco-search__clear {
    color: var(--color-sage);
    display: flex;
    align-items: center;
    text-decoration: none;
    transition: color 0.2s;
}
.eco-search__clear:hover { color: var(--color-charcoal); }

.eco-search__btn {
    background: var(--color-forest);
    color: var(--color-cream);
    border: none;
    border-radius: 50px;
    padding: 0.6rem 1.4rem;
    font-family: 'Jost', sans-serif;
    font-size: 0.88rem;
    font-weight: 500;
    letter-spacing: 0.04em;
    cursor: pointer;
    transition: background 0.3s;
    flex-shrink: 0;
}
.eco-search__btn:hover { background: var(--color-charcoal); }

.eco-search__hint {
    text-align: center;
    color: var(--color-sage);
    font-size: 0.82rem;
    margin: 0.6rem 0 0;
    letter-spacing: 0.02em;
}
.eco-search__hint strong { color: var(--color-tan); }

/* ── STATS BAR ────────────────────────────────────────────── */
.eco-stats-bar {
    background: var(--color-forest);
    padding: 1rem 0;
}

.eco-stats {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 0.5rem 2rem;
}

.eco-stat {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    color: var(--color-cream);
}
.eco-stat i {
    font-size: 1.3rem;
    color: var(--color-tan);
}
.eco-stat strong {
    display: block;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.15rem;
    line-height: 1;
}
.eco-stat span {
    font-size: 0.75rem;
    opacity: 0.75;
    letter-spacing: 0.04em;
}
.eco-stat-divider {
    width: 1px;
    height: 30px;
    background: rgba(230,234,221,0.2);
}

/* ── CATALOG ──────────────────────────────────────────────── */
.eco-catalog {
    padding: 4rem 0 3rem;
}

.eco-section-heading {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2.5rem;
}
.eco-section-heading__line {
    flex: 1;
    height: 1px;
    background: rgba(162,165,141,0.35);
}
.eco-section-heading__title {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 500;
    font-size: 1.9rem;
    color: var(--color-charcoal);
    white-space: nowrap;
    letter-spacing: 0.02em;
}

/* Grid */
.eco-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 1.75rem;
}

/* Card */
.eco-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(45,45,38,0.06);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    animation: ecoFadeUp 0.5s ease forwards;
    opacity: 0;
    display: flex;
    flex-direction: column;
}
.eco-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(45,45,38,0.12);
}

.eco-card__img-wrap {
    position: relative;
    height: 220px;
    background: var(--color-cream);
    overflow: hidden;
}
.eco-card__img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.eco-card:hover .eco-card__img { transform: scale(1.06); }

.eco-card__img-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 4rem;
    color: var(--color-sage);
    opacity: 0.5;
    background: linear-gradient(135deg, var(--color-cream) 0%, #d8ddd2 100%);
}

.eco-card__badge {
    position: absolute;
    top: 12px; left: 12px;
    background: var(--color-forest);
    color: var(--color-cream);
    font-size: 0.7rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 0.25rem 0.7rem;
    border-radius: 50px;
}

.eco-card__fav {
    position: absolute;
    top: 10px; right: 10px;
    width: 36px; height: 36px;
    background: rgba(255,255,255,0.9);
    border: none;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    font-size: 0.95rem;
    color: var(--color-sage);
    backdrop-filter: blur(4px);
    transition: all 0.25s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.eco-card__fav:hover { color: #c0392b; transform: scale(1.1); }
.eco-card__fav.active { color: #c0392b; }

.eco-card__body {
    padding: 1.25rem 1.25rem 1.1rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.eco-card__name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.15rem;
    font-weight: 600;
    color: var(--color-charcoal);
    margin-bottom: 0.4rem;
    line-height: 1.3;
}

.eco-card__desc {
    font-size: 0.82rem;
    color: var(--color-sage);
    line-height: 1.5;
    margin-bottom: 0.75rem;
    flex: 1;
}

.eco-card__stars {
    color: var(--color-tan);
    font-size: 0.78rem;
    margin-bottom: 1rem;
}
.eco-card__stars small { color: var(--color-sage); margin-left: 0.25rem; }

.eco-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    border-top: 1px solid rgba(162,165,141,0.2);
    padding-top: 0.9rem;
}

.eco-card__price-block { display: flex; flex-direction: column; }
.eco-card__price-old {
    font-size: 0.78rem;
    color: var(--color-sage);
    text-decoration: line-through;
    line-height: 1;
}
.eco-card__price {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.35rem;
    font-weight: 600;
    color: var(--color-forest);
    line-height: 1;
}

.eco-card__btn-cart {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--color-forest);
    color: var(--color-cream);
    border: none;
    border-radius: 50px;
    padding: 0.55rem 1.1rem;
    font-family: 'Jost', sans-serif;
    font-size: 0.82rem;
    font-weight: 500;
    letter-spacing: 0.03em;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
    white-space: nowrap;
}
.eco-card__btn-cart:hover {
    background: var(--color-charcoal);
    transform: translateY(-1px);
}

/* ── EMPTY STATE ──────────────────────────────────────────── */
.eco-empty {
    text-align: center;
    padding: 5rem 2rem;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(45,45,38,0.07);
}
.eco-empty__icon {
    width: 90px; height: 90px;
    background: var(--color-cream);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2.5rem;
    color: var(--color-sage);
    border: 2px solid rgba(162,165,141,0.3);
}
.eco-empty h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.6rem;
    color: var(--color-charcoal);
    margin-bottom: 0.5rem;
}
.eco-empty p { color: var(--color-sage); margin-bottom: 1.5rem; }

/* ── GENERIC BTN ──────────────────────────────────────────── */
.eco-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.75rem 2rem;
    border-radius: 50px;
    font-family: 'Jost', sans-serif;
    font-weight: 500;
    font-size: 0.9rem;
    letter-spacing: 0.04em;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}
.eco-btn--primary {
    background: var(--color-forest);
    color: var(--color-cream);
}
.eco-btn--primary:hover {
    background: var(--color-charcoal);
    color: var(--color-cream);
    transform: translateY(-2px);
}

/* ── PAGINATION ───────────────────────────────────────────── */
.eco-pagination-wrap { margin-top: 3rem; }

/* ── FEATURES ─────────────────────────────────────────────── */
.eco-features {
    background: var(--color-charcoal);
    padding: 4rem 0;
}

.eco-features__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2.5rem;
    text-align: center;
}

.eco-feature__icon {
    width: 60px; height: 60px;
    background: rgba(186,155,114,0.15);
    border: 1.5px solid rgba(186,155,114,0.3);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1.1rem;
    font-size: 1.5rem;
    color: var(--color-tan);
    transition: background 0.3s;
}
.eco-feature:hover .eco-feature__icon {
    background: rgba(186,155,114,0.25);
}

.eco-feature h5 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.2rem;
    color: var(--color-cream);
    margin-bottom: 0.5rem;
}
.eco-feature p {
    font-size: 0.85rem;
    color: rgba(230,234,221,0.6);
    line-height: 1.6;
    margin: 0;
}

/* ── ANIMATIONS ───────────────────────────────────────────── */
@keyframes ecoFadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.product-item:nth-child(1)  { animation-delay: 0.05s; }
.product-item:nth-child(2)  { animation-delay: 0.1s; }
.product-item:nth-child(3)  { animation-delay: 0.15s; }
.product-item:nth-child(4)  { animation-delay: 0.2s; }
.product-item:nth-child(5)  { animation-delay: 0.25s; }
.product-item:nth-child(6)  { animation-delay: 0.3s; }
.product-item:nth-child(7)  { animation-delay: 0.35s; }
.product-item:nth-child(8)  { animation-delay: 0.4s; }

/* ── NOSOTROS ─────────────────────────────────────────────── */
.eco-nosotros {
    background: var(--color-charcoal);
    padding: 5rem 0 4rem;
}

.eco-nosotros__intro {
    text-align: center;
    color: rgba(230,234,221,0.75);
    font-size: 1.05rem;
    line-height: 1.75;
    max-width: 600px;
    margin: 0 auto 3rem;
}

.eco-team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.75rem;
}

.eco-team-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(186,155,114,0.18);
    border-radius: 16px;
    padding: 2rem 1.5rem;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    animation: ecoFadeUp 0.5s ease forwards;
    opacity: 0;
}
.eco-team-card:nth-child(1) { animation-delay: 0.05s; }
.eco-team-card:nth-child(2) { animation-delay: 0.15s; }
.eco-team-card:nth-child(3) { animation-delay: 0.25s; }
.eco-team-card:nth-child(4) { animation-delay: 0.35s; }

.eco-team-card:hover {
    transform: translateY(-8px);
    background: rgba(186,155,114,0.08);
    box-shadow: 0 16px 40px rgba(0,0,0,0.3);
}

.eco-team-card__avatar {
    font-size: 4rem;
    color: var(--color-tan);
    margin-bottom: 1rem;
    line-height: 1;
}

.eco-team-card__name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--color-cream);
    margin-bottom: 0.3rem;
}

.eco-team-card__role {
    display: inline-block;
    font-size: 0.78rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--color-tan);
    background: rgba(186,155,114,0.12);
    border: 1px solid rgba(186,155,114,0.25);
    border-radius: 50px;
    padding: 0.2rem 0.9rem;
    margin-bottom: 1rem;
}

.eco-team-card__bio {
    font-size: 0.87rem;
    color: rgba(230,234,221,0.65);
    line-height: 1.6;
    margin-bottom: 1.25rem;
}

.eco-team-card__socials {
    display: flex;
    justify-content: center;
    gap: 0.6rem;
}

.eco-team-card__socials a {
    width: 34px; height: 34px;
    border-radius: 50%;
    background: rgba(162,165,141,0.12);
    border: 1px solid rgba(162,165,141,0.25);
    display: flex; align-items: center; justify-content: center;
    color: var(--color-sage);
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.25s;
}
.eco-team-card__socials a:hover {
    background: var(--color-tan);
    border-color: var(--color-tan);
    color: white;
    transform: scale(1.15);
}

/* ── CATEGORY FILTER ──────────────────────────────────────── */
.eco-cat-filter {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.75rem 0 0.25rem;
}

.eco-cat-filter--catalog {
    margin-bottom: 2rem;
    padding-top: 0;
}

.eco-cat-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.45rem 1.1rem;
    border-radius: 50px;
    font-family: 'Jost', sans-serif;
    font-size: 0.82rem;
    font-weight: 500;
    letter-spacing: 0.03em;
    text-decoration: none;
    background: rgba(162,165,141,0.12);
    color: var(--color-charcoal);
    border: 1.5px solid rgba(162,165,141,0.3);
    transition: all 0.25s;
    white-space: nowrap;
}
.eco-cat-pill:hover {
    background: var(--color-forest);
    border-color: var(--color-forest);
    color: var(--color-cream);
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(88,98,74,0.25);
}
.eco-cat-pill.active {
    background: var(--color-forest);
    border-color: var(--color-forest);
    color: var(--color-cream);
    box-shadow: 0 4px 14px rgba(88,98,74,0.25);
}

/* ── RESPONSIVE ───────────────────────────────────────────── */
@media (max-width: 768px) {
    .eco-hero { padding: 3.5rem 0 3rem; }
    .eco-hero__title { font-size: 2.4rem; }
    .eco-stats { gap: 0.5rem 1.25rem; }
    .eco-stat-divider { display: none; }
    .eco-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1rem; }
    .eco-card__img-wrap { height: 180px; }
    .eco-team-grid { grid-template-columns: 1fr; }
    .eco-cat-filter { gap: 0.4rem; }
    .eco-cat-pill { font-size: 0.78rem; padding: 0.4rem 0.9rem; }
}
</style>
@endpush

@push('scripts')
<script>
@auth
    // Si el usuario está logueado, redirigir a home
    setTimeout(function() {
        window.location.href = "{{ route('home') }}";
    }, 1500);
@endauth

// ── Búsqueda automática ────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchForm  = document.getElementById('searchForm');
    let searchTimeout;

    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
        const val = this.value.trim();
        clearTimeout(searchTimeout);

        if (val.length === 0) {
            searchTimeout = setTimeout(() => searchForm.submit(), 500);
        } else if (val.length >= 3) {
            searchTimeout = setTimeout(() => searchForm.submit(), 700);
        }
    });
});

// ── Añadir al carrito (pública) ───────────────────────────────────
function addToCartFromWelcome(productId, productName, productPrice, productImage, stock) {
    @guest
        if (confirm('Debes iniciar sesión para añadir al carrito. ¿Deseas ir al login?')) {
            window.location.href = "{{ route('login') }}";
        }
        return false;
    @endguest

    const btn = event.target.closest('.eco-card__btn-cart');
    const original = btn.innerHTML;
    const originalBg = btn.style.background;

    try {
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> <span>Agregando...</span>';

        if (typeof addToCart === 'function') {
            const result = addToCart(productId, productName, productPrice, productImage, stock);
 
            if (result !== false) {
                btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> <span>¡Listo!</span>';
                btn.style.background = 'var(--color-sage)';

                setTimeout(() => {
                    btn.innerHTML = original;
                    btn.style.background = originalBg;
                    btn.disabled = false;
                }, 2000);
            } else {
                btn.innerHTML = original;
                btn.disabled = false;
            }
        }
    } catch (e) {
        console.error('Error adding to cart:', e);
        btn.innerHTML = original;
        btn.style.background = originalBg;
        btn.disabled = false;
    }
}
 Broadway 

// ── Favorito ──────────────────────────────────────────────────────
function toggleFavorite(btn) {
    btn.classList.toggle('active');
    const icon = btn.querySelector('i');
    if (btn.classList.contains('active')) {
        icon.classList.replace('bi-heart', 'bi-heart-fill');
    } else {
        icon.classList.replace('bi-heart-fill', 'bi-heart');
    }
}
</script>
@endpush
