<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Feriapp</title>
    <link rel="stylesheet" href="{{ asset('css/principal.css') }}">
    <style>
        .filtros { display: flex; flex-wrap: wrap; gap: var(--space-1); margin-bottom: var(--space-3); }
        .filtros input, .filtros select { padding: 10px 14px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); background: var(--color-surface); }
        .filtros input { flex: 2 1 220px; }
        .filtros select { flex: 1 1 170px; }
        .cat-grilla { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: var(--space-2); }
        .prod { background: var(--color-surface); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: var(--space-2); display: flex; flex-direction: column; gap: 8px; }
        .prod img { width: 100%; height: 160px; object-fit: cover; border-radius: var(--radius-sm); background: #f3f4f6; }
        .prod h3 { color: var(--color-primary); font-size: 1.1rem; margin: 0; }
        .prod .meta { color: var(--color-text-muted); font-size: .85rem; margin: 0; }
        .prod .precio { font-weight: bold; font-size: 1.15rem; color: #111; }
        .bajo { color: var(--color-danger); font-size: .8rem; font-weight: bold; }
        .ok-stock { color: var(--color-primary); font-size: .8rem; font-weight: bold; }
    </style>
</head>
<body>
    <header class="encabezado">
        <a href="{{ route('inicio') }}" class="enlacelogo">
            <img src="{{ asset('Imagenes/logo_sin_fondo.png') }}" alt="Feriapp" style="height: 70px; width: auto; display: block;">
        </a>
        <nav class="navegacion">
            <a href="{{ route('inicio') }}" class="enlacenav">inicio</a>
            <a href="{{ route('catalogo') }}" class="enlacenav">catálogo</a>
            @auth
                <a href="{{ route('productos.index') }}" class="enlacenav">mi inventario</a>
            @else
                <a href="{{ route('login') }}" class="enlacenav">iniciar sesión</a>
            @endauth
        </nav>
    </header>

    <div class="contenedorinterno">
        <h1 class="titulointerno">catálogo de productos</h1>
        <p style="color: var(--color-text-muted); margin-bottom: var(--space-2);">Productos frescos disponibles en nuestras plazas de mercado.</p>

        <div class="filtros">
            <input type="search" id="fbusca" value="{{ request('q') }}" placeholder="¿Qué buscas? ej: tomate, papa, queso...">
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
                    <option value="{{ $loc->id_local }}">{{ $loc->codigo_local }} · {{ $loc->nombre }}</option>
                @endforeach
            </select>
        </div>

        <section class="cat-grilla" id="grilla">
            @forelse($productos as $p)
                @php
                    $cant = $p->inventario->cantidad_disponible ?? 0;
                    $min = $p->inventario->stock_minimo ?? 5;
                    $nombreLower = mb_strtolower($p->nombre);
                    // Asignación automática de foto libre de derechos en public/Imagenes/productos/
                    $foto = 'plaza.jpg';
                    if (str_contains($nombreLower, 'tomate')) $foto = 'productos/tomate.jpg';
                    elseif (str_contains($nombreLower, 'papa')) $foto = 'productos/papa.jpg';
                    elseif (str_contains($nombreLower, 'zanahoria')) $foto = 'productos/zanahoria.jpg';
                    elseif (str_contains($nombreLower, 'platano') || str_contains($nombreLower, 'plátano')) $foto = 'productos/platano.jpg';
                    elseif (str_contains($nombreLower, 'cebolla')) $foto = 'productos/cebolla.jpg';
                    elseif (str_contains($nombreLower, 'queso')) $foto = 'productos/queso.jpg';
                    elseif (str_contains($nombreLower, 'cilantro')) $foto = 'productos/cilantro.jpg';
                @endphp
                <article class="prod item-prod"
                         data-nombre="{{ mb_strtolower($p->nombre) }}"
                         data-cat="{{ $p->id_categoria }}"
                         data-local="{{ $p->id_local }}">
                    <img src="{{ asset('Imagenes/' . $foto) }}"
                         onerror="this.onerror=null; this.src='{{ asset('Imagenes/plaza.jpg') }}';"
                         alt="{{ $p->nombre }}">
                    <h3>{{ $p->nombre }}</h3>
                    <p class="meta">
                        {{ $p->local->nombre ?? 'Local' }} ({{ $p->local->codigo_local ?? 'S/N' }})<br>
                        Categoría: {{ $p->categoria->nombre ?? 'General' }}
                    </p>
                    <p>
                        <span class="precio">${{ number_format($p->precio, 0, ',', '.') }}</span>
                        <span class="meta">por {{ $p->unidad_medida }}</span>
                    </p>
                    <p>
                        @if($cant <= 0)
                            <span class="bajo">Agotado</span>
                        @elseif($cant <= $min)
                            <span class="bajo">Quedan {{ $cant }} {{ $p->unidad_medida }} · ¡Pocas existencias!</span>
                        @else
                            <span class="ok-stock">Disponible: {{ $cant }} {{ $p->unidad_medida }}</span>
                        @endif
                    </p>
                </article>
            @empty
                <p>No hay productos activos registrados en este momento.</p>
            @endforelse
        </section>
    </div>

    <script>
        function filtrarCatalogo() {
            const q = document.getElementById('fbusca').value.trim().toLowerCase();
            const cat = document.getElementById('fcat').value;
            const loc = document.getElementById('flocal').value;

            document.querySelectorAll('.item-prod').forEach(card => {
                const matchNombre = !q || card.dataset.nombre.includes(q);
                const matchCat = !cat || card.dataset.cat === cat;
                const matchLoc = !loc || card.dataset.local === loc;
                card.style.display = (matchNombre && matchCat && matchLoc) ? 'flex' : 'none';
            });
        }

        document.getElementById('fbusca').addEventListener('input', filtrarCatalogo);
        document.getElementById('fcat').addEventListener('change', filtrarCatalogo);
        document.getElementById('flocal').addEventListener('change', filtrarCatalogo);
        document.addEventListener('DOMContentLoaded', filtrarCatalogo);
    </script>
</body>
</html>