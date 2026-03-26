@extends('layouts.admin')

@section('title', isset($product) ? 'Editar Producto' : 'Nuevo Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card admin-card">
            <div class="card-header bg-white py-3 d-flex align-items-center gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="mb-0">{{ isset($product) ? 'Editar Producto' : 'Nuevo Producto' }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($product))
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Nombre del Producto <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name ?? '') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Category & Stock --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Categorías <span class="text-danger">*</span></label>
                            <div class="category-badges-container d-flex flex-wrap gap-2 p-2 border rounded bg-light">
                                @php
                                    $selectedCategories = old('category_ids', isset($product) ? $product->categories->pluck('id')->toArray() : []);
                                @endphp
                                @foreach($categories as $cat)
                                    <input type="checkbox" class="btn-check" name="category_ids[]" 
                                           value="{{ $cat->id }}" id="cat_{{ $cat->id }}"
                                           {{ in_array($cat->id, $selectedCategories) ? 'checked' : '' }}
                                           autocomplete="off">
                                    <label class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 shadow-sm" for="cat_{{ $cat->id }}">
                                        <i class="bi bi-tag-fill me-1 small"></i>{{ $cat->name }}
                                    </label>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-1">Puedes seleccionar una o varias categorías.</small>
                            @error('category_ids') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', $product->stock ?? '') }}" required min="0">
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Pricing Section --}}
                        <div class="col-12">
                            <hr class="my-1">
                            <h6 class="fw-semibold text-muted mb-3">
                                <i class="bi bi-currency-dollar me-1"></i>Precios
                                <span class="badge bg-warning text-dark ms-2 fw-normal small">
                                    <i class="bi bi-eye-slash me-1"></i>Solo visible para admin
                                </span>
                            </h6>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Precio de Costo</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">$</span>
                                <input type="number" step="0.01" name="cost_price"
                                       class="form-control @error('cost_price') is-invalid @enderror"
                                       value="{{ old('cost_price', $product->cost_price ?? '') }}"
                                       placeholder="0.00" min="0">
                            </div>
                            <small class="text-muted">Precio al que adquieres el producto.</small>
                            @error('cost_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Precio de Venta <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="price" id="salePrice"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price ?? '') }}"
                                       required placeholder="0.00" min="0"
                                       oninput="calcMargin()">
                            </div>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <div id="marginBox" class="w-100 p-2 rounded" style="background: rgba(88,98,74,.08); display:none;">
                                <small class="text-muted d-block">Margen de ganancia</small>
                                <span id="marginValue" class="fw-bold fs-5 text-success"></span>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="col-md-12">
                            <hr class="my-1">
                            <label class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
                            <textarea name="description" rows="4"
                                      class="form-control @error('description') is-invalid @enderror"
                                      required>{{ old('description', $product->description ?? '') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Imagen Principal (Fija)</label>
                            @if(isset($product) && $product->image)
                                <div class="mb-2 d-flex align-items-center gap-3">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt=""
                                         style="width: 80px; height: 80px; object-fit:cover; border-radius: 10px;">
                                    <span class="text-muted small">Imagen actual.</span>
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                   accept="image/*">
                            <small class="text-muted">Se muestra primero. Formatos: JPG, PNG, WebP. Máx. 2MB.</small>
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Imágenes adicionales (Galería)</label>
                            <input type="file" name="images[]" class="form-control @error('images.*') is-invalid @enderror"
                                   accept="image/*" multiple>
                            <small class="text-muted">Puedes seleccionar varias. Máx. 2MB cada una.</small>
                            @error('images.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Gallery Management --}}
                        @if(isset($product) && $product->images->count() > 0)
                            <div class="col-12 mt-3">
                                <label class="form-label fw-semibold mb-3">Gestionar Galería</label>
                                <div class="row g-3">
                                    @foreach($product->images as $img)
                                        <div class="col-auto">
                                            <div class="position-relative gallery-item-admin">
                                                <img src="{{ $img->url }}" alt=""
                                                     style="width: 100px; height: 100px; object-fit:cover; border-radius: 10px; border: 1px solid #ddd;">
                                                <div class="form-check position-absolute top-0 end-0 m-1 bg-white rounded px-1 shadow-sm">
                                                    <input class="form-check-input" type="checkbox" name="delete_images[]" value="{{ $img->id }}" id="del_img_{{ $img->id }}">
                                                    <label class="form-check-label text-danger" for="del_img_{{ $img->id }}">
                                                        <i class="bi bi-trash"></i>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-1">
                                    <small class="text-danger"><i class="bi bi-info-circle me-1"></i>Marca las imágenes que desees eliminar.</small>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ isset($product) ? 'Guardar Cambios' : 'Crear Producto' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function calcMargin() {
    const sale = parseFloat(document.getElementById('salePrice').value) || 0;
    const costField = document.querySelector('input[name="cost_price"]');
    const cost = parseFloat(costField?.value) || 0;
    const box = document.getElementById('marginBox');
    const valEl = document.getElementById('marginValue');

    if (sale > 0 && cost > 0) {
        const margin = ((sale - cost) / sale * 100).toFixed(1);
        const profit = (sale - cost).toFixed(2);
        
        box.style.display = 'block';
        box.className = 'w-100 p-2 rounded transition-all ' + (margin < 5 ? 'bg-danger-soft border border-danger' : 'bg-success-soft border border-success');
        
        let icon = margin < 5 ? '<i class="bi bi-exclamation-octagon-fill me-1"></i>' : '<i class="bi bi-check-circle-fill me-1"></i>';
        let textClass = margin < 5 ? 'text-danger' : 'text-success';
        
        valEl.innerHTML = icon + margin + '% ($' + profit + ')';
        valEl.className = 'fw-bold fs-5 ' + textClass;

        if (margin < 5) {
            valEl.innerHTML += '<br><small class="fw-normal text-danger d-block mt-1">El margen debe ser al menos 5%</small>';
        }
    } else {
        box.style.display = 'none';
    }
}

// Add form submission check
document.querySelector('form').addEventListener('submit', function(e) {
    const sale = parseFloat(document.getElementById('salePrice').value) || 0;
    const cost = parseFloat(document.querySelector('input[name="cost_price"]')?.value) || 0;
    
    if (sale > 0 && cost > 0) {
        const margin = ((sale - cost) / sale * 100);
        if (margin < 5) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Margen Insuficiente',
                text: 'El margen de ganancia (' + margin.toFixed(1) + '%) es inferior al 5% requerido para guardar el producto.',
                confirmButtonColor: '#BA9B72',
                confirmButtonText: 'Corregir Precios'
            });
        }
    }
});

// Also trigger on cost_price change
document.querySelector('input[name="cost_price"]')?.addEventListener('input', calcMargin);
document.addEventListener('DOMContentLoaded', calcMargin);
</script>
@endpush
