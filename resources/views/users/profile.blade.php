@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header py-3" style="background: var(--color-charcoal); color: var(--color-cream);">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0"><i class="bi bi-person-gear me-2"></i>Mi Perfil</h5>
                        {{-- Role Badge --}}
                        @php
                            $role = auth()->user()->getRoleNames()->first() ?? 'cliente';
                            $isAdmin = $role === 'admin';
                            $roleBadgeClass = $isAdmin ? 'bg-warning text-dark' : 'bg-secondary';
                            $roleIcon = $isAdmin ? 'bi-shield-fill' : 'bi-person';
                        @endphp
                        <span class="badge {{ $roleBadgeClass }} px-3 py-2">
                            <i class="bi {{ $roleIcon }} me-1"></i>
                            {{ ucfirst($role) }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    @if($user->avatar)
                                        <img src="{{ asset($user->avatar) }}" alt="Avatar"
                                             class="rounded-circle shadow-sm mb-3"
                                             style="width: 150px; height: 150px; object-fit: cover;" loading="lazy">
                                    @else
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                             style="width: 150px; height: 150px;">
                                            <i class="bi bi-person text-muted" style="font-size: 4rem;"></i>
                                        </div>
                                    @endif
                                    <label class="btn btn-outline-forest btn-sm w-100"
                                           style="color: var(--color-forest); border-color: var(--color-forest);">
                                        Cambiar Imagen
                                        <input type="file" name="avatar" class="d-none">
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nombre Completo</label>
                                    <input type="text" name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}" 
                                           pattern="[a-zA-Z\sñÑáéíóúÁÉÍÓÚ]+"
                                           title="El nombre solo debe contener letras y espacios"
                                           required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Correo Electrónico</label>
                                    <input type="email" name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Rol asignado</label>
                                    <div class="form-control bg-light d-flex align-items-center gap-2" style="cursor:default;">
                                        <i class="bi {{ $roleIcon }} text-muted"></i>
                                        <span>{{ ucfirst($role) }}</span>
                                        @if($isAdmin)
                                            <span class="text-muted small ms-auto">Tienes acceso al panel de administración</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-10">

                        <h6 class="fw-bold mb-3">Cambiar Contraseña <small class="text-muted fw-normal">(opcional)</small></h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nueva Contraseña</label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror">
                                <div class="password-requirements text-muted small mt-1">
                                    <i class="bi bi-info-circle me-1"></i>Min. 8 caracteres, 1 mayúscula, 1 número y 1 símbolo.
                                </div>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirmar Contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="mt-5 text-end">
                            <button type="submit" class="btn btn-forest px-5"
                                    style="background: var(--color-forest); color: white;">
                                <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Danger Zone --}}
            <div class="card border-0 shadow-sm mt-5"
                 style="border-radius: 16px; border: 1px solid #fee2e2 !important;">
                <div class="card-body p-4">
                    <h5 class="text-danger mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Zona de Peligro</h5>
                    <p class="text-muted small">
                        Si decides desactivar tu cuenta, dejarás de tener acceso a la plataforma pero tus datos se conservarán de forma segura.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <form action="{{ route('profile.deactivate') }}" method="POST"
                              onsubmit="return confirm('¿Desactivar tu cuenta? Dejarás de tener acceso pero tus datos se conservarán.')">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-person-dash me-1"></i>Desactivar mi cuenta
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
