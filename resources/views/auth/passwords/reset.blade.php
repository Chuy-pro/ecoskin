@extends('layouts.app')

@section('content')
<style>
    .auth-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--color-cream);
        margin: -1.5rem -0.75rem 0;
        padding: 2rem 0.75rem;
    }

    .auth-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(45, 45, 38, 0.15);
        overflow: hidden;
        max-width: 480px;
        width: 100%;
    }

    .auth-header {
        background: var(--color-charcoal);
        color: var(--color-cream);
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .auth-header h3 {
        margin: 0;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 500;
        font-size: 2rem;
        letter-spacing: 0.04em;
    }

    .auth-header p {
        margin: 0.5rem 0 0;
        opacity: 0.7;
        font-size: 0.9rem;
        letter-spacing: 0.03em;
    }

    .auth-body {
        padding: 2.5rem;
    }

    .form-floating {
        margin-bottom: 1.5rem;
    }

    .form-floating > .form-control {
        border: 2px solid #e0e6ed;
        border-radius: 10px;
        padding: 1rem 0.75rem;
        height: calc(3.5rem + 2px);
        transition: all 0.3s ease;
    }

    .form-floating > .form-control:focus {
        border-color: var(--color-sage);
        box-shadow: 0 0 0 0.2rem rgba(162, 165, 141, 0.2);
    }

    .form-floating > label {
        padding: 1rem 0.75rem;
        color: #8492a6;
    }

    .btn-auth {
        background: var(--color-forest);
        border: none;
        border-radius: 8px;
        padding: 0.875rem;
        font-weight: 500;
        font-size: 1rem;
        letter-spacing: 0.04em;
        color: var(--color-cream);
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(88, 98, 74, 0.25);
    }

    .btn-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(88, 98, 74, 0.35);
        background: var(--color-charcoal);
        color: var(--color-cream);
    }

    .btn-auth:active { transform: translateY(0); }

    .password-strength {
        height: 4px;
        border-radius: 2px;
        transition: all 0.3s ease;
        margin-top: 0.5rem;
    }

    .icon-box {
        width: 56px;
        height: 56px;
        background: rgba(230, 234, 221, 0.15);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        border: 1.5px solid rgba(186, 155, 114, 0.3);
    }

    .icon-box i { font-size: 2rem; }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #8492a6;
        z-index: 5;
        transition: color 0.2s;
        background: none;
        border: none;
        padding: 0;
    }

    .password-toggle:hover { color: var(--color-forest); }

    .form-floating.password-wrapper { position: relative; }

    .form-floating.password-wrapper .form-control { padding-right: 3rem; }

    @media (max-width: 576px) {
        .auth-card { margin: 0 1rem; }
        .auth-body { padding: 1.5rem; }
    }
</style>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="icon-box">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h3>Nueva Contraseña</h3>
            <p>Crea una contraseña segura para tu cuenta</p>
        </div>

        <div class="auth-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-floating">
                    <input id="email"
                           type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email"
                           value="{{ $email ?? old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="nombre@ejemplo.com">
                    <label for="email">
                        <i class="bi bi-envelope me-2"></i>Correo Electrónico
                    </label>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating password-wrapper">
                    <input id="password"
                           type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="Nueva contraseña"
                           oninput="checkStrength(this.value)">
                    <label for="password">
                        <i class="bi bi-key me-2"></i>Nueva Contraseña
                    </label>
                    <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="strength-bar" class="password-strength bg-secondary" style="opacity:0"></div>
                    <small id="strength-text" class="text-muted"></small>
                </div>

                <div class="form-floating password-wrapper mb-4">
                    <input id="password-confirm"
                           type="password"
                           class="form-control"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="Confirmar contraseña">
                    <label for="password-confirm">
                        <i class="bi bi-key-fill me-2"></i>Confirmar Contraseña
                    </label>
                    <button type="button" class="password-toggle" onclick="togglePassword('password-confirm', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <button type="submit" class="btn btn-auth">
                    <i class="bi bi-check-lg me-2"></i>Restablecer Contraseña
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

function checkStrength(val) {
    const bar = document.getElementById('strength-bar');
    const text = document.getElementById('strength-text');
    bar.style.opacity = val.length > 0 ? '1' : '0';

    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { color: '#dc3545', label: 'Muy débil', width: '25%' },
        { color: '#fd7e14', label: 'Débil', width: '50%' },
        { color: '#ffc107', label: 'Moderada', width: '75%' },
        { color: '#58624a', label: 'Fuerte', width: '100%' },
    ];
    const level = levels[Math.min(score - 1, 3)] || levels[0];
    bar.style.background = level.color;
    bar.style.width = level.width;
    text.textContent = val.length > 0 ? 'Seguridad: ' + level.label : '';
    text.style.color = level.color;
}
</script>
@endsection
