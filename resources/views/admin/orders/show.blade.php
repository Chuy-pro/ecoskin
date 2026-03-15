@extends('layouts.admin')

@section('title', 'Detalles del Pedido #' . $order->id)

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card admin-card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Productos en el Pedido</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                        @endif
                                        <span>{{ $item->product->name }}</span>
                                    </div>
                                </td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-end pe-4">${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <td colspan="3" class="ps-4">TOTAL</td>
                                <td class="text-end pe-4">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card admin-card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Información del Cliente</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Nombre:</strong> {{ $order->user->name }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $order->user->email }}</p>
                <p class="mb-3"><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <hr>
                <p class="mb-1"><strong>Método de Pago:</strong> {{ ucfirst($order->payment_method) }}</p>
                <p class="mb-0"><strong>ID Pago:</strong> <small class="text-muted">{{ $order->payment_id }}</small></p>
            </div>
        </div>

        <div class="card admin-card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Acciones del Pedido</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Cambiar Estado</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Procesando</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Enviado</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completado</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Actualizar Estado</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
