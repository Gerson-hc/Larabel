<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeriApp - @yield('title', 'Gestión')</title>
    <style>
        :root { --primary: #2e7d32; --dark: #1b5e20; --bg: #f4f6f8; --danger: #c62828; }
        body { font-family: system-ui, sans-serif; background: var(--bg); margin: 0; color: #222; }
        nav { background: var(--primary); color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav a, nav button { color: #fff; text-decoration: none; background: none; border: none; cursor: pointer; font-size: 1rem; margin-left: 1rem; }
        .container { max-width: 1050px; margin: 2rem auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .btn { padding: 0.5rem 1rem; border-radius: 5px; text-decoration: none; border: none; cursor: pointer; font-weight: 600; display: inline-block; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-secondary { background: #555; color: #fff; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 0.3rem; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.55rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .alert-success { background: #e8f5e9; color: #2e7d32; padding: 0.8rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-error { background: #ffebee; color: #c62828; padding: 0.8rem; border-radius: 4px; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 0.75rem; border-bottom: 1px solid #e0e0e0; text-align: left; }
        th { background: #f1f8e9; }
        .badge-low { background: #ffebee; color: #c62828; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.85rem; font-weight: bold; }
        .badge-ok { background: #e8f5e9; color: #2e7d32; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.85rem; }
        .error-js { color: var(--danger); font-size: 0.85rem; margin-top: 0.2rem; display: block; }
    </style>
</head>
<body>
    <nav>
        <strong>FeriApp · Plazas de Mercado</strong>
        <div>
            @auth
                <span>Hola, {{ Auth::user()->nombres }}</span>
                <a href="{{ route('productos.index') }}">Inventario</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:1.2rem;">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>
