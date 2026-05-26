<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlmaTrack — @yield('title', 'Inicio')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f8; color: #333; }
        nav {
            background: #1a1a2e; color: white; padding: 1rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        nav a { color: #e0e0e0; text-decoration: none; margin-left: 1rem; }
        nav a:hover { color: white; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .card {
            background: white; border-radius: 8px;
            padding: 1.5rem; margin-bottom: 1rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .btn {
            display: inline-block; padding: .5rem 1rem; border-radius: 5px;
            border: none; cursor: pointer; text-decoration: none; font-size: .9rem;
        }
        .btn-primary { background: #4361ee; color: white; }
        .btn-danger  { background: #e63946; color: white; }
        .btn-warning { background: #f4a261; color: white; }
        .btn-success { background: #2a9d8f; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: .75rem 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f0f0f0; }
        .alert-success { background: #d4edda; color: #155724; padding: .75rem 1rem; border-radius: 5px; margin-bottom: 1rem; }
        .alert-error   { background: #f8d7da; color: #721c24; padding: .75rem 1rem; border-radius: 5px; margin-bottom: 1rem; }
        label { display: block; margin-bottom: .25rem; font-weight: bold; font-size: .9rem; }
        input[type=text], input[type=email], input[type=password], select {
            width: 100%; padding: .5rem; border: 1px solid #ccc;
            border-radius: 5px; margin-bottom: 1rem;
        }
        .badge {
            display: inline-block; padding: .2rem .6rem; border-radius: 20px;
            font-size: .75rem; background: #4361ee; color: white; margin: .1rem;
        }
    </style>
</head>
<body>

<nav>
    <strong>🏭 AlmaTrack</strong>
    <div>
        @auth
            <span>Hola, {{ auth()->user()->name }}</span>
            @role('admin')
                <a href="{{ route('roles.index') }}">🔑 Roles</a>
            @endrole
            <a href="{{ route('products.index') }}">📦 Productos</a>
            @can('registrar movimiento')
                <a href="{{ route('movements.index') }}">🔄 Movimientos</a>
            @endcan
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" style="background:none;border:none;color:#e0e0e0;cursor:pointer;font-size:1rem;">
                    Cerrar sesión
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>