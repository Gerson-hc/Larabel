<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inventario - Feriapp</title>
    <link rel="stylesheet" href="{{ asset('css/principal.css') }}">
    <style>
        .tabla-wrap { overflow-x: auto; }
        .acciones { display: flex; flex-wrap: wrap; gap: 6px; }
        .acciones a, .acciones button { border: 0; border-radius: var(--radius-sm); padding: 6px 10px; cursor: pointer; font-weight: bold; color: #fff; text-decoration: none; font-size: 0.85rem; }
        .acciones .editar { background: #e09f3e; }
        .acciones .peligro { background: var(--color-danger); }
        .badge-ok { color: var(--color-primary); font-weight: bold; }
        .badge-no { color: var(--color-danger); font-weight: bold; }
        .bajo { color: var(--color-danger); font-size: .8rem; font-weight: bold; }
        .alerta-ok { background: #e6f4ea; color: #1e7e34; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: bold; }
    </style>
</head>
<body>
    <header class="encabezado">
        <a href="{{ route('inicio') }}" class="enlacelogo">
            <img src="{{ asset('Imagenes/logo_sin_fondo.png') }}" alt="Feriapp" style="height: 70px; width: auto; display: block;">
        </a>
        <nav class="navegacion">
            <a href="{{ route('inicio') }}" class="enlacenav">inicio</a>
            <a href="{{ route('catalogo') }}" class="enlacenav">ver catálogo</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="enlacenav" style="background:none; border:none; cursor:pointer; color:#d90429; font-weight:bold;">cerrar sesión</button>
            </form>
        </nav>
    </header>

    <div class="contenedorinterno">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h1 class="titulointerno" style="margin:0;">gestión de inventario</h1>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('productos.create') }}" class="botonaccion">+ nuevo producto</a>
                <a href="{{ route('productos.pdf') }}" class="botonaccion" style="background:#b91c1c;">📄 descargar reporte PDF</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alerta-ok">{{ session('success') }}</div>
        @endif

        <div class="layoutpanel">
            <section class="contenidopanel" style="flex: 1; min-width: 0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <h2>productos registrados en MySQL</h2>
                        <p style="color: #666; font-size: 0.9rem;">Administra precios, existencias y alertas de stock mínimo.</p>
                    </div>
                    <input type="text" id="vendedor-buscar" placeholder="🔍 Buscar producto..." style="padding: 10px 15px; border-radius: 20px; border: 1px solid #ccc; outline: none; width: 250px;">
                </div>

                <div class="tabla-wrap">
                    <table class="tabladatos" id="tablavendedor">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Local</th>
                                <th>Precio</th>
                                <th>Existencias</th>
                                <th>Stock mínimo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productos as $p)
                                @php
                                    $cant = $p->inventario->cantidad_disponible ?? 0;
                                    $min = $p->inventario->stock_minimo ?? 5;
                                @endphp
                                <tr class="fila-prod" data-nombre="{{ mb_strtolower($p->nombre) }}">
                                    <td style="font-weight:bold; color:var(--color-primary);">{{ $p->nombre }}</td>
                                    <td>{{ $p->categoria->nombre ?? 'Sin categoría' }}</td>
                                    <td>{{ $p->local->nombre ?? 'Sin local' }}</td>
                                    <td>${{ number_format($p->precio, 0, ',', '.') }} / {{ $p->unidad_medida }}</td>
                                    <td>
                                        {{ $cant }} {{ $p->unidad_medida }}
                                        @if($cant <= 0)
                                            <span class="bajo"> (agotado)</span>
                                        @elseif($cant <= $min)
                                            <span class="bajo"> (stock bajo)</span>
                                        @endif
                                    </td>
                                    <td>{{ $min }} {{ $p->unidad_medida }}</td>
                                    <td>
                                        @if($p->activo)
                                            <span class="badge-ok">activo</span>
                                        @else
                                            <span class="badge-no">inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="acciones">
                                            <a href="{{ route('productos.edit', $p->id_producto) }}" class="editar">✏️ editar</a>
                                            <form action="{{ route('productos.destroy', $p->id_producto) }}" method="POST" style="margin:0;" onsubmit="return confirm('¿Eliminar {{ $p->nombre }} del inventario?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="peligro">🗑️ eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align:center; color:#666;">No hay productos registrados todavía.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script>
        document.getElementById('vendedor-buscar').addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.fila-prod').forEach(tr => {
                tr.style.display = tr.dataset.nombre.includes(q) ? '' : 'none';
            });
        });
    </script>
</body>
</html>