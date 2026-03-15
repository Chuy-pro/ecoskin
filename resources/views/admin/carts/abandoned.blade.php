@extends('layouts.admin')

@section('title', 'Carritos Abandonados')

@section('content')
<div class="card admin-card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Usuarios con productos en el carrito</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Cliente</th>
                        <th>Email</th>
                        <th>Productos</th>
                        <th>Última Actividad</th>
                        <th class="text-end">Total Estimado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carts as $cart)
                    <tr>
                        <td>{{ $cart->user->name }}</td>
                        <td>{{ $cart->user->email }}</td>
                        <td>
                            <ul class="list-unstyled mb-0 small">
                                @foreach($cart->items as $item)
                                <li>• {{ $item['name'] }} (x{{ $item['quantity'] }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $cart->updated_at->diffForHumans() }}</td>
                        <td class="text-end fw-bold">
                            @php 
                                $total = collect($cart->items)->reduce(function($carry, $item) {
                                    return $carry + ($item['price'] * $item['quantity']);
                                }, 0);
                            @endphp
                            ${{ number_format($total, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">No hay carritos abandonados actualmente.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
