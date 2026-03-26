@extends('layouts.app')

@section('content')
<div class="product-detail-container">
    <div class="container py-5">
        <!-- Breadcrumbs / Back -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('welcome') }}">Inicio</a></li>
                <li class="breadcrumb-item active text-tan" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Left Column: Carousel -->
            <div class="col-lg-7">
                <div class="product-showcase shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="eco-carousel-large" id="detail-carousel">
                        <div class="eco-carousel__track">
                            @if(count($allImages) > 0)
                                @foreach($allImages as $index => $imgUrl)
                                    <div class="eco-carousel__slide {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="img-fluid">
                                    </div>
                                @endforeach
                            @else
                                <div class="eco-carousel__slide active d-flex align-items-center justify-content-center bg-cream" style="height: 500px;">
                                    <i class="bi bi-image text-muted opacity-25" style="font-size: 5rem;"></i>
                                </div>
                            @endif
                        </div>

                        @if(count($allImages) > 1)
                            <button class="eco-carousel__btn eco-carousel__btn--prev" onclick="moveDetailCarousel(-1)">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button class="eco-carousel__btn eco-carousel__btn--next" onclick="moveDetailCarousel(1)">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                </div>
                
                <!-- Expanded Gallery Grid -->
                @if(count($allImages) > 1)
                <div class="mt-5">
                    <h5 class="fw-bold mb-4 border-start border-tan border-4 ps-3">Galería Completa</h5>
                    <div class="row g-3">
                        @foreach($allImages as $index => $imgUrl)
                        <div class="col-4 col-md-3">
                            <div class="gallery-item-wrap rounded-3 overflow-hidden shadow-sm clickable" onclick="setDetailCarousel({{ $index }})">
                                <img src="{{ $imgUrl }}" alt="Foto {{ $index + 1 }}" class="img-fluid w-100 h-100 object-fit-cover">
                                <div class="gallery-overlay">
                                    <i class="bi bi-zoom-in"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Info -->
            <div class="col-lg-5">
                <div class="product-info-panel h-100 d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-tan-light text-tan px-3 py-2 rounded-pill mb-2">
                            {{ $categoryName }}
                        </span>
                    </div>
                    
                    <h1 class="display-5 fw-bold text-charcoal mb-3">{{ $product->name }}</h1>
                    
                    <div class="price-tag mb-4">
                        <span class="fs-2 fw-bold text-tan">${{ number_format($product->price, 2) }}</span>
                    </div>

                    <div class="description-box mb-5">
                        <h5 class="fw-semibold text-muted mb-3 border-bottom pb-2">Descripción</h5>
                        <p class="lead-sm text-secondary lh-lg">
                            {!! nl2br(e($product->description)) !!}
                        </p>
                    </div>

                    <div class="mt-auto">
                        <div class="product-actions">
                            <div class="d-flex flex-column flex-sm-row align-items-center gap-3 mb-4">
                                <div class="quantity-controller d-flex align-items-center bg-cream rounded-pill p-1 border border-tan-subtle shadow-sm w-100 w-sm-auto">
                                    <button class="btn btn-icon-round" onclick="changeQty(-1)">
                                        <i class="bi bi-dash-lg"></i>
                                    </button>
                                    <input type="number" id="purchase-qty" value="1" min="1" max="{{ $product->stock }}" 
                                           class="form-control border-0 bg-transparent text-center fw-bold fs-5" 
                                           style="width: 60px;" readonly>
                                    <button class="btn btn-icon-round" onclick="changeQty(1)">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                                <div class="flex-grow-1 w-100">
                                    <button class="btn btn-tan-premium btn-lg w-100 py-3 rounded-pill fw-bold" 
                                            onclick="addToCartFromDetail({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ count($allImages) > 0 ? $allImages[0] : '' }}', {{ $product->stock }})">
                                        <i class="bi bi-cart-plus-fill fs-4"></i>
                                        Añadir al Carrito
                                    </button>
                                </div>
                            </div>
                            <a href="{{ route('welcome') }}" class="btn btn-outline-tan btn-lg w-100 py-3 rounded-pill">
                                <i class="bi bi-arrow-left me-2"></i> Seguir Comprando
                            </a>
                        </div>
                        
                        <div class="trust-badges mt-5 d-flex flex-wrap justify-content-center justify-content-md-between gap-3 p-3 bg-cream rounded-4 border border-tan-subtle">
                            <div class="text-center flex-grow-1">
                                <i class="bi bi-check-circle-fill text-tan fs-4 d-block mb-1"></i>
                                <small class="fw-semibold">100% Natural</small>
                            </div>
                            <div class="text-center flex-grow-1 border-start-md border-end-md px-3 border-sm-none">
                                <i class="bi bi-truck text-tan fs-4 d-block mb-1"></i>
                                <small class="fw-semibold">Envío Rápido</small>
                            </div>
                            <div class="text-center flex-grow-1">
                                <i class="bi bi-shield-lock-fill text-tan fs-4 d-block mb-1"></i>
                                <small class="fw-semibold">Pago Seguro</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        @if($relatedProducts->count() > 0)
        <div class="mt-5 pt-5 border-top">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="display-6 fw-bold text-charcoal mb-0">También te puede gustar</h2>
                    <p class="text-muted">Productos recomendados de la categoría {{ $categoryName }}</p>
                </div>
                <a href="{{ route('welcome') }}?category={{ $product->category }}" class="btn btn-link text-tan fw-bold text-decoration-none">
                    Ver todos <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($relatedProducts as $related)
                <div class="col-6 col-md-3">
                    <div class="related-card rounded-4 overflow-hidden shadow-sm bg-white h-100 d-flex flex-column">
                        <a href="{{ route('products.show', $related) }}" class="flex-grow-1 overflow-hidden pos-relative">
                            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="img-fluid w-100 h-100 object-fit-cover">
                            <div class="related-overlay">
                                <span class="btn btn-light rounded-pill btn-sm fw-bold">Ver Detalle</span>
                            </div>
                        </a>
                        <div class="p-3">
                            <h6 class="fw-bold text-charcoal mb-1 text-truncate">{{ $related->name }}</h6>
                            <span class="text-tan fw-bold">${{ number_format($related->price, 2) }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<style>
:root {
    --color-tan: #b08d57;
    --color-tan-light: #f4f1ea;
    --color-tan-subtle: #e5dfd3;
    --color-cream: #faf9f6;
    --color-charcoal: #2d2d26;
}

.bg-tan-light { background-color: var(--color-tan-light); }
.text-tan { color: var(--color-tan) !important; }
.btn-tan { background-color: var(--color-tan); color: white; border: none; }
.btn-tan:hover { background-color: #96784a; color: white; transform: translateY(-2px); transition: all 0.3s ease; }
.btn-outline-tan { border-color: var(--color-tan); color: var(--color-tan); }
.btn-outline-tan:hover { background-color: var(--color-tan-light); color: #96784a; }
.border-tan-subtle { border-color: var(--color-tan-subtle) !important; }

@media (max-width: 767px) {
    .border-start-md { border-left: none !important; }
    .border-end-md { border-right: none !important; }
}
@media (min-width: 768px) {
    .border-start-md { border-left: 1px solid var(--color-tan-subtle) !important; }
    .border-end-md { border-right: 1px solid var(--color-tan-subtle) !important; }
}

/* Quantity Controller */
.quantity-controller {
    min-width: 150px;
}

.btn-icon-round {
    width: 40px;
    height: 40px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: var(--color-tan);
    transition: all 0.2s ease;
}

.btn-icon-round:hover {
    background: var(--color-tan-subtle);
}

.product-showcase {
    background: white;
    position: relative;
    min-height: 500px;
}

.eco-carousel-large {
    position: relative;
    width: 100%;
}

.eco-carousel__track {
    display: flex;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    height: 500px;
}

.eco-carousel__slide {
    flex: 0 0 100%;
    width: 100%;
    height: 100%;
}

.eco-carousel__slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.eco-carousel__btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(4px);
    border: none;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.eco-carousel__btn:hover {
    background: var(--color-tan);
    color: white;
}

.eco-carousel__btn--prev { left: 20px; }
.eco-carousel__btn--next { right: 20px; }

.indicator-thumb {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    background-size: cover;
    background-position: center;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.indicator-thumb.active {
    border-color: var(--color-tan);
    transform: scale(1.05);
}

.breadcrumb-item a { color: var(--color-charcoal); text-decoration: none; }
.breadcrumb-item.active { font-weight: 600; }

@media (max-width: 991px) {
    .eco-carousel__track { height: 400px; }
}

/* Expanded Gallery Styles */
.gallery-item-wrap {
    height: 120px;
    position: relative;
    cursor: pointer;
    background: var(--color-tan-light);
}

.gallery-item-wrap img {
    transition: transform 0.5s ease;
}

.gallery-item-wrap:hover img {
    transform: scale(1.1);
}

.gallery-overlay {
    position: absolute;
    inset: 0;
    background: rgba(176, 141, 87, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
    font-size: 1.5rem;
}

.gallery-item-wrap:hover .gallery-overlay {
    opacity: 1;
}

/* Related Products Styles */
.related-card {
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    border: 1px solid var(--color-tan-subtle);
}

.related-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

.related-overlay {
    position: absolute;
    inset: 0;
    background: rgba(45, 45, 38, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.related-card:hover .related-overlay {
    opacity: 1;
}

.related-card img {
    height: 180px;
    transition: transform 0.8s ease;
}

.related-card:hover img {
    transform: scale(1.08);
}
</style>

@push('scripts')
<script>
let currentDetailIndex = 0;
const totalSlides = {{ count($allImages) }};

function moveDetailCarousel(direction) {
    currentDetailIndex = (currentDetailIndex + direction + totalSlides) % totalSlides;
    updateDetailCarousel();
}

function setDetailCarousel(index) {
    currentDetailIndex = index;
    updateDetailCarousel();
}

function updateDetailCarousel() {
    const track = document.querySelector('#detail-carousel .eco-carousel__track');
    const indicators = document.querySelectorAll('.indicator-thumb');
    
    if(track) {
        track.style.transform = `translateX(-${currentDetailIndex * 100}%)`;
    }
    
    indicators.forEach((ind, i) => {
        if(i === currentDetailIndex) ind.classList.add('active');
        else ind.classList.remove('active');
    });
}

function changeQty(delta) {
    const input = document.getElementById('purchase-qty');
    let current = parseInt(input.value);
    let newValue = current + delta;
    
    if (newValue < 1) newValue = 1;
    if (newValue > {{ $product->stock }}) newValue = {{ $product->stock }};
    
    input.value = newValue;
}

function addToCartFromDetail(id, name, price, image, stock) {
    const qtyInput = document.getElementById('purchase-qty');
    const quantity = parseInt(qtyInput.value) || 1;
    
    if (typeof addToCart === 'function') {
        const success = addToCart(id, name, price, image, stock, quantity);
        
        if (success) {
            // Efecto visual de feedback
            const btn = event.currentTarget;
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-lg fs-4"></i> ¡Agregado!';
            btn.classList.replace('btn-tan', 'btn-success');
            
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.replace('btn-success', 'btn-tan');
            }, 2000);
        }
    } else {
        console.error('addToCart function not found');
    }
}
</script>
@endpush
@endsection
