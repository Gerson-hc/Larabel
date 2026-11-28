<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo y Mapa de Locales - Feriapp</title>
    <link rel="stylesheet" href="{{ asset('css/principal.css') }}">
    <style>
        .logo-badge {
            background: rgba(255, 255, 255, 0.94);
            padding: 6px 14px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: transform .2s ease;
        }
        .logo-badge:hover { transform: scale(1.02); }

        .cat-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 12px;
            border-bottom: 2px solid rgba(217, 119, 6, 0.35);
            padding-bottom: 14px;
            margin-bottom: var(--space-3);
        }
        .cat-header .titulointerno {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 4px;
        }
        .cat-contador {
            font-size: 0.85rem;
            color: var(--color-primary);
            background: rgba(27, 67, 50, 0.08);
            padding: 6px 14px;
            border-radius: var(--radius-pill);
            font-weight: 600;
        }

        .filtros {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: var(--space-3);
            background: var(--color-surface);
            padding: 12px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .filtros input, .filtros select {
            padding: 11px 14px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            background: #fdfcf9;
            font-size: 0.95rem;
            color: #1f2937;
        }
        .filtros input { flex: 2 1 240px; }
        .filtros select { flex: 1 1 180px; }

        .cat-grilla {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
            gap: 20px;
        }
        .prod {
            background: var(--color-surface);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .prod:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(27, 67, 50, 0.1);
        }
        .prod.sin-stock { opacity: 0.82; }
        .prod-img-wrap {
            position: relative;
            width: 100%;
            height: 170px;
            border-radius: var(--radius-sm);
            overflow: hidden;
            background: #f3f4f6;
        }
        .prod-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .tag-cat {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 253, 248, 0.92);
            color: var(--color-primary);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: var(--radius-pill);
        }
        .prod h3 { color: #163024; font-size: 1.15rem; margin: 4px 0 0; }
        .prod .meta-local {
            color: var(--color-text-muted);
            font-size: 0.84rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .prod-footer {
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px dashed rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .prod .precio { font-weight: 800; font-size: 1.22rem; color: var(--color-primary); }
        .prod .unidad { color: var(--color-text-muted); font-size: 0.82rem; }

        .badge-stock {
            font-size: 0.76rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: var(--radius-pill);
            white-space: nowrap;
        }
        .ok-stock { background: #dcfce7; color: #166534; }
        .bajo-stock { background: #fef3c7; color: #92400e; }
        .agotado-stock { background: #f3f4f6; color: #6b7280; }

        .btn-comprar {
            width: 100%;
            margin-top: 6px;
            padding: 10px;
            border: none;
            border-radius: 10px;
            background: var(--color-primary);
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background-color .2s ease;
        }
        .btn-comprar:hover { background: #143627; }

        /* Mapa / Directorio de Locales */
        .mapa-seccion {
            margin-top: 40px;
            background: var(--color-surface);
            border-radius: var(--radius-md);
            padding: 22px;
            box-shadow: var(--shadow-sm);
            border-top: 4px solid var(--color-primary);
        }
        .mapa-controles {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }
        .mapa-controles input, .mapa-controles select {
            padding: 10px 12px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            background: #fdfcf9;
            font-size: 0.9rem;
        }
        .mapa-controles input { flex: 2 1 220px; }
        .mapa-controles select { flex: 1 1 180px; }

        .mapa-plano {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 16px;
        }
        .puesto-card {
            background: #fdfcf9;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }
        .puesto-card:hover {
            transform: translateY(-3px);
            border-color: #d97706;
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
        }
        .puesto-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .puesto-num {
            background: #1b4332;
            color: #fff;
            font-size: 0.78rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .puesto-rating {
            font-size: 0.82rem;
            font-weight: 700;
            color: #b45309;
            background: #fef3c7;
            padding: 3px 9px;
            border-radius: 999px;
        }
        .puesto-acciones {
            margin-top: auto;
            padding-top: 8px;
            display: flex;
            gap: 8px;
        }
        .btn-detalle {
            flex: 1;
            padding: 8px 10px;
            border: 1px solid #1b4332;
            background: #fff;
            color: #1b4332;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
        }
        .btn-detalle:hover { background: #1b4332; color: #fff; }
        .btn-filtrar-loc {
            padding: 8px 10px;
            border: none;
            background: #d97706;
            color: #fff;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
        }

        .modal-fondo {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 16px;
        }
        .modal-fondo.abierto { display: flex; }
        .modal-caja {
            background: #fff;
            border-radius: 16px;
            max-width: 480px;
            width: 100%;
            max-height: 88vh;
            overflow-y: auto;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            border-top: 5px solid #d97706;
        }
        .modal-caja h2 { margin: 0 0 6px; color: var(--color-primary); font-size: 1.3rem; }
        .modal-campo { margin-bottom: 14px; }
        .modal-campo label { display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 4px; }
        .modal-campo input, .modal-campo select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .resumen-pago {
            background: #f8f7f3;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 0.92rem;
        }

        .recibo-card {
            background: #fff;
            border: 2px solid #1b4332;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
        }
        .recibo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-top: 14px;
            font-size: 0.95rem;
        }

        .historial-box {
            margin-top: 32px;
            background: var(--color-surface);
            border-radius: var(--radius-md);
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }
        .historial-box table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        .historial-box th, .historial-box td { text-align: left; padding: 10px; border-bottom: 1px solid #eee; }
        .historial-box th { color: var(--color-primary); background: #f8f7f3; }

        @media print {
            body * { visibility: hidden; }
            #recibo-compra, #recibo-compra * { visibility: visible; }
            #recibo-compra {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                border: 2px solid #1b4332;
                box-shadow: none;
            }
            .btn-no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <header class="encabezado" style="justify-content: space-between;">
        <a href="{{ route('inicio') }}" class="enlacelogo logo-badge">
            <img src="{{ asset('Imagenes/logo_sin_fondo.png') }}" alt="Feriapp" style="height: 54px; width: auto; display: block;">
        </a>
        <nav class="navegacion" style="display: flex; gap: 18px; align-items: center;">
            <a href="{{ route('inicio') }}" class="enlacelogo enlacenav">inicio</a>
            <a href="{{ route('catalogo') }}" class="enlacenav">catálogo</a>
            <a href="#mapa-locales" class="enlacenav">mapa de locales</a>
            @auth
                @if((int) Auth::user()->id_rol === 1)
                    <a href="{{ route('admin.dashboard') }}" class="enlacenav">panel admin</a>
                @elseif((int) Auth::user()->id_rol === 2)
                    <a href="{{ route('productos.index') }}" class="enlacenav">mi inventario</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" style="background:#d90429; color:#fff; border:none; padding:7px 14px; border-radius:20px; font-weight:bold; cursor:pointer;">
                        salir ({{ Auth::user()->nombres }})
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="enlacenav">iniciar sesión</a>
            @endauth
        </nav>
    </header>

    <div class="contenedorinterno">
        @if(session('error_compra'))
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:10px; margin-bottom:18px; font-weight:600;">
                {{ session('error_compra') }}
            </div>
        @endif

        @if(session('ok_calificacion'))
            <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:10px; margin-bottom:18px; font-weight:600;">
                {{ session('ok_calificacion') }}
            </div>
        @endif

        @if(session('recibo'))
            @php $r = session('recibo'); @endphp
            <section class="recibo-card" id="recibo-compra">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                    <div>
                        <span style="background:#dcfce7; color:#166534; padding:4px 10px; border-radius:999px; font-size:0.78rem; font-weight:700;">FERIAPP · COMPROBANTE OFICIAL</span>
                        <h2 style="margin:6px 0 0; color:#1b4332;">Recibo de Reserva #{{ str_pad($r['id_venta'], 5, '0', STR_PAD_LEFT) }}</h2>
                    </div>
                    <button type="button" class="btn-no-print" onclick="window.print()" style="background:#1b4332; color:#fff; border:none; padding:8px 14px; border-radius:8px; font-weight:700; cursor:pointer;">
                        Imprimir recibo
                    </button>
                </div>
                <div class="recibo-grid">
                    <div><strong>Cliente:</strong> {{ $r['cliente'] }}</div>
                    <div><strong>Fecha:</strong> {{ $r['fecha'] }}</div>
                    <div><strong>Local:</strong> {{ $r['local'] }}</div>
                    <div><strong>Producto:</strong> {{ $r['producto'] }} ({{ $r['cantidad'] }})</div>
                    <div><strong>Método de pago:</strong> {{ $r['metodo_pago'] }}</div>
                    <div><strong>Descuento:</strong> -${{ number_format($r['descuento'], 0, ',', '.') }}</div>
                    <div style="font-size:1.08rem; color:#1b4332;"><strong>Total pagado: ${{ number_format($r['total'], 0, ',', '.') }}</strong></div>
                </div>
            </section>
        @endif

        <div class="cat-header">
            <div>
                <h1 class="titulointerno">catálogo de productos</h1>
                <p style="color: var(--color-text-muted); margin: 0;">Productos frescos disponibles en nuestras plazas de mercado.</p>
            </div>
            <span class="cat-contador" id="contador-prod">{{ count($productos) }} productos</span>
        </div>

        <div class="filtros">
            <input type="search" id="fbusca" value="{{ request('q') }}" placeholder="¿Qué buscas? ej: tomate, papa, cuajada...">
            <select id="fcat">
                <option value="">todas las categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id_categoria }}" {{ request('cat') == $cat->id_categoria ? 'selected' : '' }}>
                        {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
            <select id="flocal">
                <option value="">todos los locales</option>
                @foreach($locales as $loc)
                    <option value="{{ $loc->id_local }}">Local #{{ $loc->id_local }} · {{ $loc->nombre }}</option>
                @endforeach
            </select>
        </div>

        <section class="cat-grilla" id="grilla">
            @forelse($productos as $p)
                @php
                    $cant = (float) ($p->inventario->cantidad ?? 0);
                    $min = (float) ($p->inventario->stock_minimo ?? 5);
                    $nombreLower = mb_strtolower($p->nombre);

                    $mapaImagenes = [
                        'productos/banano.jpg'     => ['banano', 'platano', 'plátano'],
                        'productos/mango.jpg'      => ['mango'],
                        'productos/mora.jpg'       => ['mora'],
                        'productos/tomate.jpg'     => ['tomate'],
                        'productos/cebolla.jpg'    => ['cebolla'],
                        'productos/papa.jpg'       => ['papa'],
                        'productos/cilantro.jpg'   => ['cilantro'],
                        'productos/queso.jpg'      => ['queso', 'quesillo'],
                        'productos/cuajada.jpg'    => ['cuajada'],
                        'productos/zanahoria.jpg'  => ['zanahoria'],
                        'productos/aguacate.jpg'   => ['aguacate'],
                        'productos/fresa.jpg'      => ['fresa'],
                        'productos/naranja.jpg'    => ['naranja'],
                        'productos/limon.jpg'      => ['limon', 'limón'],
                        'productos/arveja.jpg'     => ['arveja'],
                        'productos/habichuela.jpg' => ['habichuela'],
                        'productos/yuca.jpg'       => ['yuca'],
                        'productos/perejil.jpg'    => ['perejil'],
                        'productos/leche.jpg'      => ['leche'],
                    ];

                    $foto = 'plaza.jpg';
                    foreach ($mapaImagenes as $rutaRelativa => $palabras) {
                        foreach ($palabras as $palabra) {
                            if (str_contains($nombreLower, $palabra)) {
                                $foto = $rutaRelativa;
                                break 2;
                            }
                        }
                    }
                @endphp
                <article class="prod item-prod {{ $cant <= 0 ? 'sin-stock' : '' }}"
                         data-nombre="{{ mb_strtolower($p->nombre) }}"
                         data-cat="{{ $p->id_categoria }}"
                         data-local="{{ $p->id_local }}">
                    <div class="prod-img-wrap">
                        <img src="{{ asset('Imagenes/' . $foto) }}"
                             onerror="this.onerror=null; this.src='{{ asset('Imagenes/plaza.jpg') }}';"
                             alt="{{ $p->nombre }}">
                        <span class="tag-cat">{{ $p->categoria->nombre ?? 'General' }}</span>
                    </div>

                    <h3>{{ $p->nombre }}</h3>
                    <p class="meta-local">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span>{{ $p->local->nombre ?? 'Local' }} · Local #{{ $p->local->id_local ?? '' }}</span>
                    </p>

                    <div class="prod-footer">
                        <div>
                            <span class="precio">${{ number_format($p->precio, 0, ',', '.') }}</span>
                            <span class="unidad">/ {{ $p->unidad_medida }}</span>
                        </div>

                        @if($cant <= 0)
                            <span class="badge-stock agotado-stock">Agotado</span>
                        @elseif($cant <= $min)
                            <span class="badge-stock bajo-stock">Últimas {{ (int) $cant }}</span>
                        @else
                            <span class="badge-stock ok-stock">{{ (int) $cant }} disp.</span>
                        @endif
                    </div>

                    @if($cant > 0)
                        <button type="button" class="btn-comprar"
                                onclick="abrirCompra({{ $p->id_producto }}, '{{ addslashes($p->nombre) }}', {{ $p->precio }}, '{{ $p->unidad_medida }}', {{ $cant }})">
                            Reservar / Comprar
                        </button>
                    @endif
                </article>
            @empty
                <p>No hay productos activos registrados en este momento.</p>
            @endforelse
        </section>

        <!-- Caso de uso: Consultar mapa de locales (filtrar, ordenar y ver detalle) -->
        <section class="mapa-seccion" id="mapa-locales" aria-labelledby="titulo-mapa">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                <div>
                    <h2 id="titulo-mapa" style="color:var(--color-primary); margin:0;">mapa y directorio de locales</h2>
                    <p style="color:var(--color-text-muted); margin:4px 0 0; font-size:0.9rem;">
                        Ubica los puestos de la plaza, revisa su calificación y consulta su detalle.
                    </p>
                </div>
                <span class="cat-contador">{{ count($locales) }} locales registrados</span>
            </div>

            <div class="mapa-controles">
                <input type="search" id="mbusca" placeholder="Buscar local, puesto o vendedor...">
                <select id="morden">
                    <option value="id">Ordenar: Puesto / ID</option>
                    <option value="nombre">Ordenar: Nombre (A-Z)</option>
                    <option value="rating">Ordenar: Mejor calificación</option>
                </select>
            </div>

            <div class="mapa-plano" id="plano-locales">
                @foreach($locales as $loc)
                    <article class="puesto-card item-local"
                             data-id="{{ $loc->id_local }}"
                             data-nombre="{{ mb_strtolower($loc->nombre . ' ' . ($loc->numero_puesto ?? '') . ' ' . $loc->vendedor_nombre) }}"
                             data-rating="{{ $loc->promedio_calif ?? 0 }}">
                        <div class="puesto-top">
                            <span class="puesto-num">
                                Puesto {{ $loc->numero_puesto ?: ('#' . $loc->id_local) }}
                            </span>
                            <span class="puesto-rating">
                                @if($loc->promedio_calif)
                                    ★ {{ $loc->promedio_calif }} ({{ $loc->total_resenas }})
                                @else
                                    Sin reseñas aún
                                @endif
                            </span>
                        </div>

                        <h3 style="margin:2px 0 0; color:#163024; font-size:1.1rem;">{{ $loc->nombre }}</h3>
                        <div style="font-size:0.84rem; color:#4b5563;">
                            <div><strong>Plaza:</strong> {{ $loc->plaza_nombre }}</div>
                            <div><strong>Vendedor:</strong> {{ $loc->vendedor_nombre }}</div>
                            <div><strong>Productos activos:</strong> {{ $loc->total_productos }}</div>
                        </div>

                        <div class="puesto-acciones">
                            <button type="button" class="btn-detalle" onclick="abrirDetalleLocal({{ $loc->id_local }})">
                                Ver detalle
                            </button>
                            <button type="button" class="btn-filtrar-loc" onclick="filtrarPorLocalEnCatalogo({{ $loc->id_local }})">
                                Ver productos
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        @auth
            @if($misCompras->count() > 0)
                <section class="historial-box">
                    <h2 style="color:var(--color-primary); margin:0 0 12px;">Mis compras y calificaciones</h2>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Recibo</th>
                                    <th>Producto</th>
                                    <th>Local</th>
                                    <th>Total</th>
                                    <th>Calificar producto y local</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($misCompras as $compra)
                                    <tr>
                                        <td>#{{ str_pad($compra->id_venta, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td><strong>{{ $compra->producto_nombre }}</strong> ({{ (float) $compra->cantidad }} {{ $compra->unidad_medida }})</td>
                                        <td>{{ $compra->local_nombre }}</td>
                                        <td><strong>${{ number_format($compra->total, 0, ',', '.') }}</strong></td>
                                        <td>
                                            <form method="POST" action="{{ route('calificar.store') }}" style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                                                @csrf
                                                <input type="hidden" name="id_producto" value="{{ $compra->id_producto }}">
                                                <input type="hidden" name="id_local" value="{{ $compra->id_local }}">
                                                <select name="puntaje" style="padding:5px 8px; border-radius:6px; border:1px solid #ccc;">
                                                    <option value="5">5 estrellas</option>
                                                    <option value="4">4 estrellas</option>
                                                    <option value="3">3 estrellas</option>
                                                    <option value="2">2 estrellas</option>
                                                    <option value="1">1 estrella</option>
                                                </select>
                                                <input type="text" name="comentario" placeholder="Escribe reseña..." style="padding:5px 8px; border-radius:6px; border:1px solid #ccc; width:150px;">
                                                <button type="submit" style="background:#d97706; color:#fff; border:none; padding:6px 10px; border-radius:6px; font-weight:700; cursor:pointer; font-size:0.8rem;">
                                                    Calificar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            @if((int) Auth::user()->id_rol === 2)
                <section class="historial-box">
                    <h2 style="color:var(--color-primary); margin:0 0 12px;">Ventas de mi local</h2>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Venta #</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Local</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ventasLocal as $v)
                                    <tr>
                                        <td>#{{ str_pad($v->id_venta, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($v->fecha)->format('d/m/Y H:i') }}</td>
                                        <td>{{ $v->cliente_nombre }}</td>
                                        <td>{{ $v->local_nombre }}</td>
                                        <td><strong>${{ number_format($v->total, 0, ',', '.') }}</strong></td>
                                        <td><span class="badge-stock ok-stock">{{ $v->estado }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6">Aún no hay ventas registradas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="historial-box">
                    <h2 style="color:var(--color-primary); margin:0 0 12px;">Calificaciones y reseñas del local</h2>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Local</th>
                                    <th>Puntaje</th>
                                    <th>Reseña</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($calificacionesLocal as $cal)
                                    <tr>
                                        <td>{{ $cal->cliente_nombre }}</td>
                                        <td>{{ $cal->local_nombre }}</td>
                                        <td><strong>{{ $cal->puntaje }} / 5</strong></td>
                                        <td>{{ $cal->comentario ?: 'Sin comentario' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4">Aún no hay calificaciones registradas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        @endauth
    </div>

    <!-- Modal de Compra -->
    <div class="modal-fondo" id="modal-compra">
        <div class="modal-caja">
            <h2 id="m-titulo">Reservar producto</h2>
            <p id="m-sub" style="color:#6b7280; font-size:0.88rem; margin:0 0 14px;"></p>

            <form method="POST" action="{{ route('comprar.store') }}">
                @csrf
                <input type="hidden" name="id_producto" id="m-id-prod">

                <div class="modal-campo">
                    <label for="m-cant">Cantidad (<span id="m-unidad"></span>)</label>
                    <input type="number" name="cantidad" id="m-cant" step="0.5" min="0.5" value="1" required oninput="recalcularTotal()">
                </div>

                <div class="modal-campo">
                    <label for="m-pago">Método de pago</label>
                    <select name="metodo_pago" id="m-pago" required>
                        <option value="Efectivo en el local">Efectivo al recoger en el local</option>
                        <option value="Nequi / Daviplata">Transferencia (Nequi / Daviplata)</option>
                        <option value="Tarjeta débito / crédito">Tarjeta débito / crédito</option>
                    </select>
                </div>

                <div class="modal-campo">
                    <label for="m-cupon">Código de descuento (opcional · prueba: FERIA10)</label>
                    <input type="text" name="cupon" id="m-cupon" placeholder="Ej: FERIA10" oninput="recalcularTotal()">
                </div>

                <div class="resumen-pago">
                    <div>Subtotal: <strong id="m-subtotal">$0</strong></div>
                    <div style="color:#15803d;">Descuento: <strong id="m-desc">$0</strong></div>
                    <div style="font-size:1.1rem; color:#1b4332; margin-top:4px;">Total a pagar: <strong id="m-total">$0</strong></div>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="cerrarCompra()" style="flex:1; padding:11px; border:1px solid #d1d5db; background:#fff; border-radius:8px; font-weight:700; cursor:pointer;">
                        Cancelar
                    </button>
                    <button type="submit" style="flex:2; padding:11px; border:none; background:#1b4332; color:#fff; border-radius:8px; font-weight:700; cursor:pointer;">
                        Confirmar compra
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de Detalle del Local -->
    <div class="modal-fondo" id="modal-local">
        <div class="modal-caja">
            <h2 id="dl-titulo">Detalle del local</h2>
            <p id="dl-info" style="color:#4b5563; font-size:0.88rem; margin:0 0 12px;"></p>

            <h3 style="font-size:0.95rem; color:#1b4332; margin:12px 0 6px;">Productos disponibles en este puesto</h3>
            <ul id="dl-productos" style="margin:0 0 14px; padding-left:18px; font-size:0.88rem;"></ul>

            <h3 style="font-size:0.95rem; color:#1b4332; margin:12px 0 6px;">Reseñas recientes</h3>
            <div id="dl-resenas" style="font-size:0.86rem; margin-bottom:16px;"></div>

            <button type="button" onclick="cerrarDetalleLocal()" style="width:100%; padding:10px; border:none; background:#1b4332; color:#fff; border-radius:8px; font-weight:700; cursor:pointer;">
                Cerrar
            </button>
        </div>
    </div>

    @php
        $localesJson = $locales->keyBy('id_local')->map(function ($loc) {
            return [
                'id_local'    => $loc->id_local,
                'nombre'      => $loc->nombre,
                'puesto'      => $loc->numero_puesto ?: ('#' . $loc->id_local),
                'plaza'       => $loc->plaza_nombre,
                'vendedor'    => $loc->vendedor_nombre,
                'promedio'    => $loc->promedio_calif,
                'productos'   => $loc->productos_lista,
                'resenas'     => $loc->resenas_lista,
            ];
        });
    @endphp

    <script>
        const DATOS_LOCALES = @json($localesJson);
        let precioActual = 0;

        function abrirCompra(id, nombre, precio, unidad, maxStock) {
            precioActual = Number(precio);
            document.getElementById('m-id-prod').value = id;
            document.getElementById('m-titulo').textContent = nombre;
            document.getElementById('m-sub').textContent = `Precio: $${precioActual.toLocaleString('es-CO')} / ${unidad} · Disponible: ${maxStock}`;
            document.getElementById('m-unidad').textContent = unidad;

            const inputCant = document.getElementById('m-cant');
            inputCant.max = maxStock;
            inputCant.value = 1;
            document.getElementById('m-cupon').value = '';

            recalcularTotal();
            document.getElementById('modal-compra').classList.add('abierto');
        }

        function cerrarCompra() {
            document.getElementById('modal-compra').classList.remove('abierto');
        }

        function recalcularTotal() {
            const cant = Number(document.getElementById('m-cant').value || 0);
            const cupon = document.getElementById('m-cupon').value.trim().toUpperCase();
            const sub = cant * precioActual;
            const desc = (cupon === 'FERIA10') ? Math.round(sub * 0.10) : 0;
            const total = Math.max(0, sub - desc);

            document.getElementById('m-subtotal').textContent = '$' + sub.toLocaleString('es-CO');
            document.getElementById('m-desc').textContent = '-$' + desc.toLocaleString('es-CO');
            document.getElementById('m-total').textContent = '$' + total.toLocaleString('es-CO');
        }

        function filtrarCatalogo() {
            const q = document.getElementById('fbusca').value.trim().toLowerCase();
            const cat = document.getElementById('fcat').value;
            const loc = document.getElementById('flocal').value;
            let visibles = 0;

            document.querySelectorAll('.item-prod').forEach(card => {
                const matchNombre = !q || card.dataset.nombre.includes(q);
                const matchCat = !cat || card.dataset.cat === cat;
                const matchLoc = !loc || card.dataset.local === loc;
                const mostrar = matchNombre && matchCat && matchLoc;
                card.style.display = mostrar ? 'flex' : 'none';
                if (mostrar) visibles++;
            });

            const contador = document.getElementById('contador-prod');
            if (contador) {
                contador.textContent = visibles === 1 ? '1 producto' : `${visibles} productos`;
            }
        }

        function filtrarPorLocalEnCatalogo(idLocal) {
            const selectLocal = document.getElementById('flocal');
            selectLocal.value = String(idLocal);
            filtrarCatalogo();
            document.getElementById('grilla').scrollIntoView({ behavior: 'smooth' });
        }

        function abrirDetalleLocal(idLocal) {
            const loc = DATOS_LOCALES[idLocal];
            if (!loc) return;

            document.getElementById('dl-titulo').textContent = `${loc.nombre} (Puesto ${loc.puesto})`;
            document.getElementById('dl-info').textContent = `Plaza: ${loc.plaza} · Vendedor: ${loc.vendedor}` + (loc.promedio ? ` · Calificación: ★ ${loc.promedio}/5` : '');

            const ulProds = document.getElementById('dl-productos');
            ulProds.innerHTML = '';
            if (!loc.productos || loc.productos.length === 0) {
                ulProds.innerHTML = '<li>No hay productos activos en este local.</li>';
            } else {
                loc.productos.forEach(p => {
                    const li = document.createElement('li');
                    li.textContent = `${p.nombre} — $${Number(p.precio).toLocaleString('es-CO')} / ${p.unidad} (${p.stock} disp.)`;
                    ulProds.appendChild(li);
                });
            }

            const divRes = document.getElementById('dl-resenas');
            divRes.innerHTML = '';
            if (!loc.resenas || loc.resenas.length === 0) {
                divRes.innerHTML = '<p style="color:#6b7280; margin:0;">Aún no hay reseñas para este local.</p>';
            } else {
                loc.resenas.forEach(r => {
                    const item = document.createElement('div');
                    item.style.cssText = 'background:#f8f7f3; padding:8px 10px; border-radius:8px; margin-bottom:6px;';
                    item.innerHTML = `<strong>${r.cliente}</strong> · ★ ${r.puntaje}/5<br><span>${r.comentario || 'Sin comentario'}</span>`;
                    divRes.appendChild(item);
                });
            }

            document.getElementById('modal-local').classList.add('abierto');
        }

        function cerrarDetalleLocal() {
            document.getElementById('modal-local').classList.remove('abierto');
        }

        function filtrarYOrdenarLocales() {
            const q = document.getElementById('mbusca').value.trim().toLowerCase();
            const orden = document.getElementById('morden').value;
            const contenedor = document.getElementById('plano-locales');
            const tarjetas = Array.from(contenedor.querySelectorAll('.item-local'));

            tarjetas.sort((a, b) => {
                if (orden === 'nombre') {
                    return a.dataset.nombre.localeCompare(b.dataset.nombre);
                }
                if (orden === 'rating') {
                    return Number(b.dataset.rating) - Number(a.dataset.rating);
                }
                return Number(a.dataset.id) - Number(b.dataset.id);
            });

            tarjetas.forEach(card => {
                const coincide = !q || card.dataset.nombre.includes(q);
                card.style.display = coincide ? 'flex' : 'none';
                contenedor.appendChild(card);
            });
        }

        document.getElementById('fbusca').addEventListener('input', filtrarCatalogo);
        document.getElementById('fcat').addEventListener('change', filtrarCatalogo);
        document.getElementById('flocal').addEventListener('change', filtrarCatalogo);
        document.getElementById('mbusca').addEventListener('input', filtrarYOrdenarLocales);
        document.getElementById('morden').addEventListener('change', filtrarYOrdenarLocales);
        document.addEventListener('DOMContentLoaded', filtrarCatalogo);
    </script>
</body>
</html>