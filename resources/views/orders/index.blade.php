@extends('layouts.app')

@section('content')
<style>
    .orders-page {
        background: var(--color-cream);
        min-height: calc(100vh - 76px);
        padding: 3rem 0;
        margin: -1.5rem -0.75rem 0;
    }

    .orders-header-card {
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

    .orders-header-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .orders-header-icon {
        width: 58px;
        height: 58px;
        background: var(--color-forest);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(88,98,74,0.25);
    }

    .orders-header-icon i { font-size: 1.8rem; color: white; }

    .orders-header-text h2 {
        margin: 0;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 500;
        color: var(--color-charcoal);
        font-size: 1.75rem;
    }

    .orders-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: var(--color-charcoal);
        color: var(--color-cream);
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        padding: 1.25rem 1.5rem;
        border: none;
    }

    .table tbody td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f0f4f8;
        color: var(--color-charcoal);
        font-size: 0.95rem;
    }

    .status-badge {
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .status-completed { background: #e6fffa; color: #2c7a7b; }
    .status-pending { background: #fffaf0; color: #b7791f; }
    .status-cancelled { background: #fff5f5; color: #c53030; }
    .status-processing { background: #ebf8ff; color: #2b6cb0; }

    .btn-view-order {
        background: white;
        border: 1.5px solid var(--color-sage);
        color: var(--color-charcoal);
        border-radius: 50px;
        padding: 0.5rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-view-order:hover {
        background: var(--color-forest);
        color: white;
        border-color: var(--color-forest);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(88,98,74,0.2);
    }

    .empty-orders {
        padding: 5rem 2rem;
        text-align: center;
    }

    .empty-orders i {
        font-size: 4rem;
        color: var(--color-sage);
        opacity: 0.5;
        margin-bottom: 1.5rem;
        display: block;
    }

    .pagination {
        margin-top: 2rem;
        justify-content: center;
    }
</style>

<div class="orders-page">
    <div class="container">
        <div class="orders-header-card">
            <div class="orders-header-left">
                <div class="orders-header-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="orders-header-text">
                    <h2>Mi Historial de Compras</h2>
                </div>
            </div>
            <a href="{{ route('cart.index') }}" class="btn-view-order">
                <i class="bi bi-cart3"></i> Volver al Carrito
            </a>
        </div>

        <div class="orders-card">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th># Pedido</th>
                                <th>Fecha</th>
                                <th>Método de Pago</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="fw-bold">ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="text-muted small">
                                            @if($order->payment_method == 'stripe')
                                                <i class="bi bi-credit-card me-1"></i> Tarjeta (Stripe)
                                            @elseif($order->payment_method == 'paypal')
                                                <i class="bi bi-paypal me-1"></i> PayPal
                                            @else
                                                <i class="bi bi-bank me-1"></i> Transferencia
                                            @endif
                                        </span>
                                    </td>
                                    <td class="fw-bold text-forest">${{ number_format($order->total, 2) }}</td>
                                    <td>
                                        @php
                                            $statusClass = 'status-pending';
                                            $statusText = 'Pendiente';
                                            switch($order->status) {
                                                case 'completed': $statusClass = 'status-completed'; $statusText = 'Completado'; break;
                                                case 'processing': $statusClass = 'status-processing'; $statusText = 'En Proceso'; break;
                                                case 'cancelled': $statusClass = 'status-cancelled'; $statusText = 'Cancelado'; break;
                                            }
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('orders.show', $order) }}" class="btn-view-order">
                                            <i class="bi bi-eye"></i> Detalles
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="empty-orders">
                    <i class="bi bi-bag-x"></i>
                    <h4>Aún no has realizado ninguna compra</h4>
                    <p class="text-muted">¡Tus productos favoritos te están esperando!</p>
                    <a href="{{ route('home') }}" class="btn-view-order mt-3" style="background: var(--color-forest); color: white; border: none;">
                        Ir a la Tienda
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
