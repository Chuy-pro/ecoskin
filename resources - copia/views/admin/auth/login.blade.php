<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - EcoSkin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #2D2D26;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .login-title {
            color: #58624A;
            font-weight: 700;
            text-align: center;
            margin-bottom: 2rem;
        }
        .btn-admin {
            background-color: #58624A;
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.75rem;
        }
        .btn-admin:hover {
            background-color: #454d3a;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="login-title">Administración</h3>
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-admin w-100">Iniciar Sesión</button>
        </form>
        <div class="text-center mt-3">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-muted text-decoration-none small d-block mb-2">¿Olvidaste tu contraseña?</a>
            @endif
            <a href="{{ url('/') }}" class="text-muted text-decoration-none small">Volver a la tienda</a>
        </div>
    </div>
</body>
</html>
