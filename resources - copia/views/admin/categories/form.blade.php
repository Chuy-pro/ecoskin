@extends('layouts.admin')

@section('title', isset($category) ? 'Editar Categoría' : 'Nueva Categoría')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card admin-card">
            <div class="card-header bg-white py-3 d-flex align-items-center gap-2">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="mb-0">{{ isset($category) ? 'Editar Categoría' : 'Nueva Categoría' }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($category))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               id="categoryName"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $category->name ?? '') }}"
                               placeholder="Ej. Cremas Faciales"
                               required
                               oninput="generateSlug(this.value)">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Slug <small class="text-muted fw-normal">(auto-generado)</small></label>
                        <div class="input-group">
                            <span class="input-group-text text-muted small">/categorias/</span>
                            <input type="text"
                                   name="slug"
                                   id="categorySlug"
                                   class="form-control bg-light"
                                   value="{{ old('slug', $category->slug ?? '') }}"
                                   readonly>
                        </div>
                        <small class="text-muted">El slug se genera automáticamente a partir del nombre.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Descripción <small class="text-muted fw-normal">(opcional)</small></label>
                        <textarea name="description"
                                  rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Descripción breve de la categoría..."
                                  maxlength="500">{{ old('description', $category->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Máximo 500 caracteres.</small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ isset($category) ? 'Guardar Cambios' : 'Crear Categoría' }}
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
function generateSlug(value) {
    // Simple slug generation: lowercase, replace spaces/special chars with hyphens
    const slug = value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')   // remove accents
        .replace(/[^a-z0-9\s-]/g, '')       // remove special chars
        .trim()
        .replace(/\s+/g, '-')               // spaces to hyphens
        .replace(/-+/g, '-');               // collapse hyphens
    document.getElementById('categorySlug').value = slug;
}
</script>
@endpush
