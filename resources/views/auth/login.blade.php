<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>AlmaTrack — Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-card { background: white; padding: 2rem; border-radius: 10px; width: 380px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 1.5rem; color: #1a1a2e; text-align: center; }
        label { display: block; margin-bottom: .25rem; font-weight: bold; font-size: .9rem; }
        input { width: 100%; padding: .6rem; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 1rem; }
        button { width: 100%; padding: .75rem; background: #4361ee; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; }
        .error { color: #e63946; font-size: .85rem; margin-top: -.75rem; margin-bottom: .75rem; }
        .hint { margin-top: 1.5rem; background: #f0f0f0; padding: 1rem; border-radius: 5px; font-size: .8rem; }
        .hint p { margin-bottom: .3rem; }
    </style>
</head>
<body>
<div class="login-card">
    <h2>🏭 AlmaTrack</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Contraseña</label>
        <input id="password" type="password" name="password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Iniciar sesión</button>
    </form>

    <div class="hint">
        <strong>Usuarios de prueba (password: password)</strong>
        <p>👑 admin@almatrack.com</p>
        <p>👔 supervisor@almatrack.com</p>
        <p>📦 almacenista@almatrack.com</p>
    </div>
</div>
</body>
</html>