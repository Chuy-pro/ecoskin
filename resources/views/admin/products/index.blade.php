@extends('layouts.admin')

@section('title', 'Gestión de Productos')

@section('content')
<div class="card admin-card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Inventario de Productos</h5>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo Producto
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th title="Solo visible para administradores">
                            Precio Costo
                            <i class="bi bi-eye-slash text-warning ms-1" title="Solo admin"></i>
                        </th>
                        <th>Precio Venta</th>
                        <th>Stock</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset($product->image) }}" alt=""
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" loading="lazy">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center"
                                     style="width: 50px; height: 50px; border-radius: 8px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td>
                            @if($product->categories->count() > 0)
                                @foreach($product->categories as $cat)
                                    <span class="badge bg-secondary me-1">{{ $cat->name }}</span>
                                @endforeach
                            @else
                                <span class="badge bg-secondary">
                                    {{ ucfirst(str_replace('_',' ', $product->getRawOriginal('category') ?? 'Sin categoría')) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($product->cost_price)
                                <span class="text-muted">${{ number_format($product->cost_price, 2) }}</span>
                            @else
                                <span class="text-muted opacity-50">—</span>
                            @endif
                        </td>
                        <td>
                            <strong>${{ number_format($product->price, 2) }}</strong>
                            @if($product->cost_price && $product->cost_price > 0)
                                @php
                                    $margin = round((($product->price - $product->cost_price) / $product->price) * 100, 1);
                                    $mClass = $margin >= 30 ? 'success' : ($margin >= 10 ? 'warning' : 'danger');
                                @endphp
                                <br><small class="text-{{ $mClass }}">{{ $margin }}% margen</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $product->stock < 5 ? 'bg-danger' : 'bg-info' }}">
                                {{ $product->stock }} uds.
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este producto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam display-6 d-block mb-2 opacity-25"></i>
                            No hay productos en el inventario.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
