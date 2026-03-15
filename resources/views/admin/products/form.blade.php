@extends('layouts.admin')

@section('title', isset($product) ? 'Editar Producto' : 'Nuevo Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card admin-card">
            <div class="card-body p-4">
                <form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($product))
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Nombre del Producto</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Categoría</label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Seleccionar...</option>
                                <option value="balsamos" {{ (old('category', $product->category ?? '') == 'balsamos') ? 'selected' : '' }}>Bálsamos</option>
                                <option value="mascarillas_polvo" {{ (old('category', $product->category ?? '') == 'mascarillas_polvo') ? 'selected' : '' }}>Mascarillas en Polvo</option>
                                <option value="cremas_faciales" {{ (old('category', $product->category ?? '') == 'cremas_faciales') ? 'selected' : '' }}>Cremas Faciales</option>
                                <option value="cremas_corporales" {{ (old('category', $product->category ?? '') == 'cremas_corporales') ? 'selected' : '' }}>Cremas Corporales</option>
                                <option value="jabones" {{ (old('category', $product->category ?? '') == 'jabones') ? 'selected' : '' }}>Jabones</option>
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Precio</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price ?? '') }}" required>
                            </div>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock ?? '') }}" required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description ?? '') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Imagen del Producto</label>
                            @if(isset($product) && $product->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="" style="width: 100px; border-radius: 8px;">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                            <small class="text-muted">Dejar vacío para mantener la imagen actual.</small>
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5">
                            {{ isset($product) ? 'Guardar Cambios' : 'Crear Producto' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
