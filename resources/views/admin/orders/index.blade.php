@extends('layouts.admin')

@section('title', 'Gestión de Pedidos')

@section('content')
<div class="card admin-card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Todos los Pedidos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                        <td>
                            <select class="form-select form-select-sm d-inline-block w-auto" onchange="updateOrderStatus({{ $order->id }}, this.value)">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Procesando</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Enviado</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completado</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Ver Detalles</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No hay pedidos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateOrderStatus(orderId, status) {
        $.post("{{ url('/admin/orders') }}/" + orderId + "/status", {
            _token: "{{ csrf_token() }}",
            status: status
        }, function(response) {
            if (response.success) {
                alert('Estado actualizado correctamente');
            }
        });
    }
</script>
@endpush
