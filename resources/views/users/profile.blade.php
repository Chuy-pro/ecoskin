@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header bg-charcoal text-cream py-3" style="background: var(--color-charcoal); color: var(--color-cream);">
                    <h5 class="mb-0"><i class="bi bi-person-gear me-2"></i>Mi Perfil</h5>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle shadow-sm mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 150px;">
                                            <i class="bi bi-person text-muted" style="font-size: 4rem;"></i>
                                        </div>
                                    @endif
                                    <label class="btn btn-outline-forest btn-sm w-100" style="color: var(--color-forest); border-color: var(--color-forest);">
                                        Cambiar Imagen
                                        <input type="file" name="avatar" class="d-none">
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nombre Completo</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-10">

                        <h6 class="fw-bold mb-3">Cambiar Contraseña <small class="text-muted fw-normal">(opcional)</small></h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nueva Contraseña</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirmar Contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="mt-5 text-end">
                            <button type="submit" class="btn btn-forest px-5" style="background: var(--color-forest); color: white;">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-5" style="border-radius: 16px; border: 1px solid #fee2e2 !important;">
                <div class="card-body p-4">
                    <h5 class="text-danger mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Zona de Peligro</h5>
                    <p class="text-muted small">Una vez que desactives o elimines tu cuenta, no podrás deshacer esta acción en el caso de la eliminación.</p>
                    
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <form action="{{ route('profile.deactivate') }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas desactivar tu cuenta? Dejarás de tener acceso pero tus datos se conservarán.')">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">Desactivar mi cuenta</button>
                        </form>

                        <form action="{{ route('profile.delete') }}" method="POST" onsubmit="return confirm('¿ESTÁS ABSOLUTAMENTE SEGURO? Esta acción es permanente y eliminará todos tus datos.')">
                            @csrf
                            <button type="submit" class="btn btn-danger">Eliminar cuenta permanentemente</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
