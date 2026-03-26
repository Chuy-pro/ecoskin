@extends('layouts.admin')

@section('title', 'Resumen del Sistema')

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card admin-card p-4">
            <div class="stat-icon bg-primary-soft">
                <i class="bi bi-box-seam"></i>
            </div>
            <h3 class="mb-1">{{ $stats['products'] }}</h3>
            <p class="text-muted mb-0">Productos</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card admin-card p-4">
            <div class="stat-icon bg-warning-soft">
                <i class="bi bi-people"></i>
            </div>
            <h3 class="mb-1">{{ $stats['users'] }}</h3>
            <p class="text-muted mb-0">Usuarios Registrados</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card admin-card p-4">
            <div class="stat-icon bg-info-soft">
                <i class="bi bi-cart-check"></i>
            </div>
            <h3 class="mb-1">{{ $stats['orders'] }}</h3>
            <p class="text-muted mb-0">Pedidos Realizados</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card admin-card p-4">
            <div class="stat-icon bg-danger-soft">
                <i class="bi bi-cart-x"></i>
            </div>
            <h3 class="mb-1">{{ $stats['abandoned_carts'] }}</h3>
            <p class="text-muted mb-0">Carritos Abandonados</p>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-8">
        <div class="card admin-card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Pedidos Recientes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th class="text-end pe-4">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_orders as $order)
                            <tr>
                                <td class="ps-4">#{{ $order->id }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>${{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-{{ $order->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No hay pedidos recientes.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card admin-card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Usuarios Recientes</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recent_users as $user)
                    <div class="list-group-item py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-0">{{ $user->name }}</h6>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>
                        <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }} rounded-circle p-1" title="{{ $user->is_active ? 'Activo' : 'Inactivo' }}">
                            <span class="visually-hidden">{{ $user->is_active ? 'Y' : 'N' }}</span>
                        </span>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted">No hay usuarios recientes.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
