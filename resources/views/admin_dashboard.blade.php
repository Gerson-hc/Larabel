<!-- FeriApp - Panel Administrador - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - Feriapp</title>
    <link rel="stylesheet" href="{{ asset('css/principal.css') }}">
    <style>
        .logo-badge { background: rgba(255,255,255,0.95); padding: 6px 14px; border-radius: 14px; display: inline-flex; align-items: center; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--color-surface); padding: 18px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border-left: 5px solid var(--color-primary); }
        .stat-card.naranja { border-left-color: #d97706; }
        .stat-num { font-size: 1.8rem; font-weight: 800; color: var(--color-primary); }
        .stat-lbl { font-size: 0.85rem; color: var(--color-text-muted); }

        .panel-box { background: var(--color-surface); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 20px; margin-bottom: 24px; }
        .panel-box h2 { color: var(--color-primary); margin: 0 0 14px; font-size: 1.2rem; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        .form-inline { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px; margin-bottom: 16px; }
        .form-inline input, .form-inline select { padding: 9px 12px; border: 1px solid var(--color-border); border-radius: 8px; background: #fdfcf9; }
        .btn-verde { background: var(--color-primary); color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; }
        .btn-naranja { background: #d97706; color: #fff; border: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; cursor: pointer; }
        .btn-gris { background: #e5e7eb; color: #1f2937; border: none; padding: 6px 12px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.82rem; }

        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #f1f1f1; }
        th { background: #f8f7f3; color: var(--color-primary); font-weight: 700; }
        .pill { padding: 3px 10px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; }
        .pill-ok { background: #dcfce7; color: #166534; }
        .pill-off { background: #fee2e2; color: #991b1b; }
        .alerta-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-weight: 600; }
    </style>
</head>
<body>
    <header class="encabezado" style="justify-content: space-between;">
        <a href="{{ route('inicio') }}" class="enlacelogo logo-badge">
            <img src="{{ asset('Imagenes/logo_sin_fondo.png') }}" alt="Feriapp" style="height: 52px;">
        </a>
        <nav class="navegacion" style="display: flex; gap: 16px; align-items: center;">
            <a href="{{ route('admin.dashboard') }}" class="enlacenav">panel admin</a>
            <a href="{{ route('productos.index') }}" class="enlacenav">inventario y precios</a>
            <a href="{{ route('catalogo') }}" class="enlacenav">catálogo</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-naranja" style="background:#d90429;">salir ({{ Auth::user()->nombres }})</button>
            </form>
        </nav>
    </header>

    <div class="contenedorinterno">
        <h1 class="titulointerno">panel de administración</h1>
        <p style="color: var(--color-text-muted); margin-bottom: 20px;">Gestión de roles, usuarios, locales e inventario general de la plaza.</p>

        @if(session('ok'))
            <div class="alerta-ok">{{ session('ok') }}</div>
        @endif

        @if($errors->any())
            <div class="alerta-ok" style="background:#fef2f2; border-color:#fecaca; color:#991b1b;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-num">{{ $usuarios->count() }}</div>
                <div class="stat-lbl">Usuarios registrados</div>
            </div>
            <div class="stat-card naranja">
                <div class="stat-num">{{ $vendedores->count() }}</div>
                <div class="stat-lbl">Vendedores activos</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">{{ $locales->count() }}</div>
                <div class="stat-lbl">Locales en plaza</div>
            </div>
            <div class="stat-card naranja">
                <div class="stat-num">{{ $productos->count() }}</div>
                <div class="stat-lbl">Productos en inventario</div>
            </div>
        </div>

        <section class="panel-box">
            <h2>1. Gestión de usuarios y roles (Registrar vendedor)</h2>
            <form method="POST" action="{{ route('admin.usuarios.store') }}" class="form-inline">
                @csrf
                <input type="text" name="nombres" placeholder="Nombres" required>
                <input type="text" name="apellidos" placeholder="Apellidos" required>
                <input type="email" name="correo" placeholder="Correo electrónico" required>
                <input type="text" name="telefono" placeholder="Teléfono">
                <select name="id_rol" required>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id_rol }}" {{ $rol->id_rol == 2 ? 'selected' : '' }}>
                            Rol: {{ $rol->nombre }}
                        </option>
                    @endforeach
                </select>
                <input type="password" name="password" placeholder="Clave (Ej: Vendedor123*)" required>
                <button type="submit" class="btn-verde">+ registrar usuario</button>
            </form>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre completo</th>
                            <th>Correo</th>
                            <th>Rol asignado</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $u)
                            <tr>
                                <td>#{{ $u->id_usuario }}</td>
                                <td>{{ $u->nombres }} {{ $u->apellidos }}</td>
                                <td>{{ $u->correo }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.usuarios.rol', $u->id_usuario) }}" style="display:flex; gap:6px;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="id_rol" style="padding:4px 8px; border-radius:6px; border:1px solid #ccc;">
                                            @foreach($roles as $rol)
                                                <option value="{{ $rol->id_rol }}" {{ $u->id_rol == $rol->id_rol ? 'selected' : '' }}>
                                                    {{ $rol->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-gris">Guardar</button>
                                    </form>
                                </td>
                                <td>
                                    @if($u->estado === 'activo')
                                        <span class="pill pill-ok">Activo</span>
                                    @else
                                        <span class="pill pill-off">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.usuarios.estado', $u->id_usuario) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-gris">
                                            {{ $u->estado === 'activo' ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel-box">
            <h2>2. Gestión de plazas y locales</h2>
            <form method="POST" action="{{ route('admin.locales.store') }}" class="form-inline">
                @csrf
                <input type="text" name="nombre" placeholder="Nombre del local (ej: Frutas La 14)" required>
                <input type="text" name="numero_puesto" placeholder="N° puesto (opcional)">
                <select name="id_plaza" required>
                    @foreach($plazas as $plaza)
                        <option value="{{ $plaza->id_plaza }}">{{ $plaza->nombre }}</option>
                    @endforeach
                </select>
                <select name="id_usuario">
                    <option value="">-- Sin vendedor asignado --</option>
                    @foreach($vendedores as $v)
                        <option value="{{ $v->id_usuario }}">{{ $v->nombres }} {{ $v->apellidos }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-naranja">+ crear local</button>
            </form>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Local #</th>
                            <th>Nombre</th>
                            <th>Plaza</th>
                            <th>Vendedor asignado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($locales as $loc)
                            <tr>
                                <td>Local #{{ $loc->id_local }}</td>
                                <td><strong>{{ $loc->nombre }}</strong></td>
                                <td>Plaza #{{ $loc->id_plaza ?? 1 }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.locales.vendedor', $loc->id_local) }}" style="display:flex; gap:6px;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="id_usuario" style="padding:5px 8px; border-radius:6px; border:1px solid #ccc;">
                                            <option value="">-- Sin asignar --</option>
                                            @foreach($vendedores as $v)
                                                <option value="{{ $v->id_usuario }}" {{ $loc->id_usuario == $v->id_usuario ? 'selected' : '' }}>
                                                    {{ $v->nombres }} {{ $v->apellidos }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-gris">Asignar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel-box">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h2 style="margin:0; border:none;">3. Inventario global de productos</h2>
                <a href="{{ route('productos.index') }}" class="btn-verde" style="text-decoration:none;">Ir a editar productos / precios →</a>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Local</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $p)
                            @php $stock = (int) ($p->inventario->cantidad ?? 0); @endphp
                            <tr>
                                <td><strong>{{ $p->nombre }}</strong></td>
                                <td>{{ $p->categoria->nombre ?? 'General' }}</td>
                                <td>Local #{{ $p->id_local }} · {{ $p->local->nombre ?? '' }}</td>
                                <td>${{ number_format($p->precio, 0, ',', '.') }} / {{ $p->unidad_medida }}</td>
                                <td>{{ $stock }} {{ $p->unidad_medida }}</td>
                                <td>
                                    @if((int) $p->activo === 1 && $stock > 0)
                                        <span class="pill pill-ok">Disponible</span>
                                    @elseif((int) $p->activo === 1)
                                        <span class="pill pill-off">Sin stock</span>
                                    @else
                                        <span class="pill pill-off">Dado de baja</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>