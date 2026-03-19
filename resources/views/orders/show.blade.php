@extends('layouts.app')

@section('content')
<style>
    .order-detail-page {
        background: var(--color-cream);
        min-height: calc(100vh - 76px);
        padding: 3rem 0;
        margin: -1.5rem -0.75rem 0;
    }

    .order-header-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(45,45,38,0.09);
        padding: 1.75rem 2.25rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .order-header-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .order-header-icon {
        width: 58px;
        height: 58px;
        background: var(--color-forest);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(88,98,74,0.25);
    }

    .order-header-icon i { font-size: 1.8rem; color: white; }

    .order-header-text h2 {
        margin: 0;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 500;
        color: var(--color-charcoal);
        font-size: 1.75rem;
    }

    .order-main-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
        align-items: start;
    }

    @media (max-width: 992px) {
        .order-main-grid { grid-template-columns: 1fr; }
    }

    .order-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .order-card-header {
        background: var(--color-charcoal);
        padding: 1.25rem 1.75rem;
        color: var(--color-cream);
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
    }

    .order-card-body { padding: 1.75rem; }

    .order-item {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.25rem 0;
        border-bottom: 1px solid #f0f4f8;
    }

    .order-item:last-child { border-bottom: none; }

    .order-item-img {
        width: 70px;
        height: 70px;
        border-radius: 10px;
        object-fit: cover;
        box-shadow: 0 3px 10px rgba(0,0,0,0.06);
    }

    .order-item-info { flex: 1; }

    .order-item-name {
        font-weight: 600;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        color: var(--color-charcoal);
        margin-bottom: 0.2rem;
    }

    .order-item-price { color: var(--color-sage); font-size: 0.85rem; }

    .order-item-total {
        font-weight: 600;
        color: var(--color-forest);
        font-size: 1.1rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        color: var(--color-charcoal);
        font-size: 0.95rem;
    }

    .summary-row.total {
        border-top: 2px solid #f0f4f8;
        padding-top: 1rem;
        margin-top: 1rem;
        font-weight: 700;
        font-size: 1.25rem;
        color: var(--color-forest);
    }

    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: var(--color-sage);
        letter-spacing: 0.05em;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .info-value {
        color: var(--color-charcoal);
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .status-badge {
        display: inline-block;
        padding: 0.4rem 1.25rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 1rem;
    }

    .btn-back-list {
        background: var(--color-cream);
        border: 1.5px solid var(--color-sage);
        color: var(--color-charcoal);
        border-radius: 50px;
        padding: 0.6rem 1.5rem;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-back-list:hover {
        background: var(--color-charcoal);
        color: white;
        border-color: var(--color-charcoal);
        transform: translateX(-3px);
    }
</style>

<div class="order-detail-page">
    <div class="container">
        <div class="order-header-card">
            <div class="order-header-left">
                <div class="order-header-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="order-header-text">
                    <h2>Detalles del Pedido</h2>
                    <span class="text-muted small">ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
            <a href="{{ route('orders.index') }}" class="btn-back-list">
                <i class="bi bi-arrow-left"></i> Volver a Mis Compras
            </a>
        </div>

        <div class="order-main-grid">
            <div class="order-items-column">
                <div class="order-card">
                    <div class="order-card-header">
                        <i class="bi bi-list-stars me-2"></i> Artículos del Pedido
                    </div>
                    <div class="order-card-body">
                        @foreach($order->items as $item)
                            <div class="order-item">
                                @if($item->product && $item->product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" class="order-item-img">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="width:70px; height:70px; border-radius:10px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                                <div class="order-item-info">
                                    <div class="order-item-name">{{ $item->product->name ?? 'Producto Eliminado' }}</div>
                                    <div class="order-item-price">${{ number_format($item->price, 2) }} x {{ $item->quantity }}</div>
                                </div>
                                <div class="order-item-total">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="order-summary-column">
                <div class="order-card">
                    <div class="order-card-header">
                        <i class="bi bi-info-circle me-2"></i> Información Resumida
                    </div>
                    <div class="order-card-body">
                        @php
                            $statusClass = 'status-pending';
                            $statusText = 'Pendiente';
                            switch($order->status) {
                                case 'completed': $statusClass = 'status-completed'; $statusText = 'Completado'; break;
                                case 'processing': $statusClass = 'status-processing'; $statusText = 'En Proceso'; break;
                                case 'cancelled': $statusClass = 'status-cancelled'; $statusText = 'Cancelado'; break;
                            }
                        @endphp
                        <div class="status-badge {{ $statusClass }}">{{ $statusText }}</div>

                        <div class="info-label">Fecha del Pedido</div>
                        <div class="info-value">{{ $order->created_at->format('d/m/Y H:i') }}</div>

                        <div class="info-label">Método de Pago</div>
                        <div class="info-value">
                            @if($order->payment_method == 'stripe')
                                <i class="bi bi-credit-card me-1"></i> Tarjeta (Stripe)
                            @elseif($order->payment_method == 'paypal')
                                <i class="bi bi-paypal me-1"></i> PayPal
                            @else
                                <i class="bi bi-bank me-1"></i> Transferencia Bancaria
                            @endif
                        </div>

                        <div class="summary-row mt-4">
                            <span>Subtotal</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Envío</span>
                            <span class="text-success fw-bold">Gratis</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
                
                @if($order->payment_id)
                <div class="order-card">
                    <div class="order-card-body p-3 text-center">
                        <div class="info-label mb-1">ID de Transacción</div>
                        <code class="small text-muted">{{ $order->payment_id }}</code>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
