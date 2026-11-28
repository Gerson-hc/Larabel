<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feriapp - Plaza de mercado digital</title>
    <link rel="stylesheet" href="{{ asset('css/principal.css') }}">
    <style>
        .titulo-seccion { text-align: center; color: var(--color-primary); font-size: var(--text-2xl); margin-bottom: var(--space-1); }
        .sub-seccion { text-align: center; color: var(--color-text-muted); margin-bottom: var(--space-2); }
        .como-funciona { max-width: 1000px; margin: 0 auto; padding: var(--space-3) var(--space-3) 0; }
        .pasos { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: var(--space-3); }
        .paso { background: var(--color-surface); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: var(--space-2); text-align: center; }
        .paso .num { width: 36px; height: 36px; margin: 0 var(--space-1) var(--space-1) 0; border-radius: 50%; background: var(--color-primary); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; font-size: var(--text-base); vertical-align: middle; }
        .paso .ico { font-size: 1.75rem; display: inline-block; margin-bottom: var(--space-1); vertical-align: middle; }
        .paso h3 { color: var(--color-primary); margin-bottom: 4px; }
        .paso p { color: var(--color-text-muted); font-size: var(--text-sm); }
        .cta { text-align: center; padding: var(--space-4) var(--space-3) var(--space-5); }
        .cta .botonaccion { display: inline-block; font-size: var(--text-lg); padding: 16px 40px; }
        .hero-cta { margin-top: var(--space-2); padding: 10px var(--space-3); border: 2px solid #fff; border-radius: var(--radius-pill); background: transparent; color: #fff; font-weight: bold; text-decoration: none; text-align: center; transition: background-color .25s ease, color .25s ease; }
        .hero-cta:hover, .hero-cta:focus-visible { background: #fff; color: var(--color-primary); }
        .nav-auth-btns { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .btn-nav-login { padding: 8px 16px; border: 2px solid #fff; color: #fff; border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 0.9rem; white-space: nowrap; transition: background-color .2s ease, color .2s ease; }
        .btn-nav-login:hover { background: #fff; color: var(--color-primary); }
        .btn-nav-reg { padding: 8px 16px; background: #fff; color: var(--color-primary); border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 0.9rem; border: 2px solid #fff; cursor: pointer; white-space: nowrap; transition: opacity .2s ease; }
        .btn-nav-reg:hover { opacity: 0.9; }
        @media (max-width: 600px) { .seccionhero { padding: 0 var(--space-2); } .hero-cta { width: 100%; max-width: 600px; } }
    </style>
</head>
<body>

    <header class="encabezado" style="justify-content: space-between;">
        <a href="{{ route('inicio') }}" class="enlacelogo">
            <img src="{{ asset('Imagenes/3d.jpg') }}" alt="Feriapp" style="height: 85px; width: auto; display: block;">
        </a>

        <div class="contenedornaviconos" style="display: flex; align-items: center; gap: 16px;">
            @guest
                <div class="nav-auth-btns">
                    <a href="{{ route('login') }}" class="btn-nav-login">iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn-nav-reg">registrarse</a>
                </div>
            @else
                <nav class="navegacion" style="display: flex; gap: 16px;">
                    <a href="{{ route('catalogo') }}" class="enlacenav">catálogo</a>
                    <a href="{{ route('productos.index') }}" class="enlacenav">gestionar inventario</a>
                    <a href="{{ route('productos.pdf') }}" class="enlacenav">reporte PDF</a>
                </nav>
                <div class="nav-auth-btns">
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-nav-reg" style="background:#d90429; border-color:#d90429; color:#fff;">salir ({{ Auth::user()->nombres }})</button>
                    </form>
                </div>
            @endguest
        </div>
    </header>

    <section class="seccionhero">
        <div class="hero-bg activo" style="background-image: url('{{ asset('Imagenes/plaza.jpg') }}');"></div>
        <div class="hero-bg" style="background-image: url('{{ asset('Imagenes/plazafotos.jpeg') }}');"></div>
        <div class="hero-bg" style="background-image: url('{{ asset('Imagenes/fotoplaza.jpg') }}');"></div>
        <div class="hero-overlay"></div>

        <h1>siempre lo mejor... siempre fresco</h1>
        <form action="{{ route('catalogo') }}" method="GET" class="cajabuscador">
            <input type="text" name="q" id="inputbuscador" placeholder="¿qué buscas hoy? ej: mango, tomate, queso..." aria-label="Buscar producto">
            <button type="submit" id="botonbuscar" aria-label="Buscar">🔍</button>
        </form>
        <a href="{{ route('catalogo') }}" class="hero-cta">Ver catálogo completo →</a>
    </section>

    <section class="como-funciona" aria-labelledby="titulo-como">
        <h2 class="titulo-seccion" id="titulo-como">cómo funciona</h2>
        <p class="sub-seccion">Del puesto de la plaza a tu bolsa, en tres pasos.</p>
        <div class="pasos">
            <div class="paso">
                <div class="num">1</div><span class="ico" aria-hidden="true">🔍</span>
                <h3>consulta</h3>
                <p>Explora los productos, precios y existencias reales de las plazas de mercado.</p>
            </div>
            <div class="paso">
                <div class="num">2</div><span class="ico" aria-hidden="true">🧺</span>
                <h3>reserva tu pedido</h3>
                <p>Elige las cantidades de un mismo local y resérvalas. Las existencias quedan apartadas para ti.</p>
            </div>
            <div class="paso">
                <div class="num">3</div><span class="ico" aria-hidden="true">🏪</span>
                <h3>recoge en la plaza</h3>
                <p>Cuando el vendedor lo marque como listo, pásalo a recoger al local con tu número de reserva.</p>
            </div>
        </div>
    </section>

    <nav class="barracategorias-circulos" aria-label="Categorías de productos">
        <a href="{{ route('catalogo', ['cat' => 1]) }}" class="circulocategoria" style="text-decoration:none;">
            <div class="circulo-interno"><div class="circulo-frente"><span class="icono-cat">🍎</span></div><div class="circulo-dorso"><span>frutas</span></div></div>
            <span class="cat-label">frutas</span>
        </a>
        <a href="{{ route('catalogo', ['cat' => 2]) }}" class="circulocategoria" style="text-decoration:none;">
            <div class="circulo-interno"><div class="circulo-frente"><span class="icono-cat">🥬</span></div><div class="circulo-dorso"><span>verduras</span></div></div>
            <span class="cat-label">verduras</span>
        </a>
        <a href="{{ route('catalogo', ['cat' => 3]) }}" class="circulocategoria" style="text-decoration:none;">
            <div class="circulo-interno"><div class="circulo-frente"><span class="icono-cat">🧀</span></div><div class="circulo-dorso"><span>lácteos</span></div></div>
            <span class="cat-label">lácteos</span>
        </a>
        <a href="{{ route('catalogo', ['cat' => 4]) }}" class="circulocategoria" style="text-decoration:none;">
            <div class="circulo-interno"><div class="circulo-frente"><span class="icono-cat">🥔</span></div><div class="circulo-dorso"><span>tubérculos</span></div></div>
            <span class="cat-label">tubérculos</span>
        </a>
        <a href="{{ route('catalogo', ['cat' => 5]) }}" class="circulocategoria" style="text-decoration:none;">
            <div class="circulo-interno"><div class="circulo-frente"><span class="icono-cat">🌿</span></div><div class="circulo-dorso"><span>hierbas</span></div></div>
            <span class="cat-label">hierbas</span>
        </a>
    </nav>

    <section class="cta">
        <a href="{{ route('catalogo') }}" class="botonaccion">ver catálogo completo</a>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fondos = document.querySelectorAll('.hero-bg');
            if (fondos.length > 1) {
                let idx = 0;
                setInterval(() => {
                    fondos[idx].classList.remove('activo');
                    idx = (idx + 1) % fondos.length;
                    fondos[idx].classList.add('activo');
                }, 5000);
            }
        });
    </script>
</body>
</html>