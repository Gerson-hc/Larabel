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
        .sub-seccion { text-align: center; color: var(--color-text-muted); margin-bottom: var(--space-3); }
        
        /* Chips rápidos en el Hero */
        .hero-chips { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 14px; position: relative; z-index: 2; }
        .hero-chip { padding: 6px 14px; border-radius: var(--radius-pill); background: rgba(255, 255, 255, 0.16); backdrop-filter: blur(4px); border: 1px solid rgba(255, 255, 255, 0.35); color: #fff; font-size: 0.85rem; text-decoration: none; transition: background-color .2s ease, transform .2s ease; }
        .hero-chip:hover { background: #fff; color: var(--color-primary); transform: translateY(-1px); }

        /* Sección Cómo Funciona */
        .como-funciona { max-width: 1020px; margin: 0 auto; padding: var(--space-4) var(--space-3) var(--space-2); }
        .pasos { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: var(--space-3); }
        .paso { background: var(--color-surface); border: 1px solid rgba(0, 0, 0, 0.05); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 24px 20px; text-align: left; position: relative; transition: transform .2s ease, box-shadow .2s ease; }
        .paso:hover { transform: translateY(-3px); box-shadow: var(--shadow-md, 0 8px 20px rgba(0,0,0,0.08)); }
        .paso-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .paso-ico-wrap { width: 44px; height: 44px; border-radius: 12px; background: rgba(27, 67, 50, 0.08); color: var(--color-primary); display: inline-flex; align-items: center; justify-content: center; }
        .paso-num { font-size: 0.8rem; font-weight: 700; letter-spacing: 0.06em; color: var(--color-primary); background: rgba(27, 67, 50, 0.08); padding: 4px 10px; border-radius: var(--radius-pill); }
        .paso h3 { color: var(--color-primary); font-size: 1.1rem; margin: 0 0 6px; }
        .paso p { color: var(--color-text-muted); font-size: var(--text-sm); line-height: 1.5; margin: 0; }

        /* Categorías con SVG limpio */
        .seccion-categorias { max-width: 900px; margin: 0 auto; padding-top: var(--space-3); }
        .circulo-frente svg { width: 34px; height: 34px; stroke: #ffffff; stroke-width: 1.8; fill: none; stroke-linecap: round; stroke-linejoin: round; }
        .circulocategoria:hover .circulo-interno { transform: rotateY(180deg); }

        /* Botón buscar con SVG */
        #botonbuscar { display: inline-flex; align-items: center; justify-content: center; }
        #botonbuscar svg { width: 20px; height: 20px; stroke: #ffffff; stroke-width: 2.2; fill: none; stroke-linecap: round; stroke-linejoin: round; }

        /* CTA inferior */
        .cta { text-align: center; padding: var(--space-3) var(--space-3) var(--space-5); }
        .cta .botonaccion { display: inline-flex; align-items: center; gap: 10px; font-size: var(--text-lg); padding: 15px 36px; border-radius: var(--radius-pill); box-shadow: 0 6px 18px rgba(217, 119, 6, 0.28); transition: transform .2s ease, box-shadow .2s ease; }
        .cta .botonaccion:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(217, 119, 6, 0.35); }

        /* Navegación */
        .nav-auth-btns { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .btn-nav-login { padding: 8px 16px; border: 2px solid #fff; color: #fff; border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 0.9rem; white-space: nowrap; transition: background-color .2s ease, color .2s ease; }
        .btn-nav-login:hover { background: #fff; color: var(--color-primary); }
        .btn-nav-reg { padding: 8px 16px; background: #fff; color: var(--color-primary); border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 0.9rem; border: 2px solid #fff; cursor: pointer; white-space: nowrap; transition: opacity .2s ease; }
        .btn-nav-reg:hover { opacity: 0.9; }
        @media (max-width: 600px) { .seccionhero { padding: 0 var(--space-2); } }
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
            <input type="text" name="q" id="inputbuscador" placeholder="¿qué buscas hoy? ej: mango, tomate, cuajada..." aria-label="Buscar producto">
            <button type="submit" id="botonbuscar" aria-label="Buscar">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.35" y2="16.35"></line></svg>
            </button>
        </form>

        <div class="hero-chips" aria-label="Búsquedas populares">
            <a href="{{ route('catalogo', ['q' => 'tomate']) }}" class="hero-chip">tomate chonto</a>
            <a href="{{ route('catalogo', ['q' => 'cuajada']) }}" class="hero-chip">cuajada fresca</a>
            <a href="{{ route('catalogo', ['q' => 'mango']) }}" class="hero-chip">mango tommy</a>
            <a href="{{ route('catalogo', ['q' => 'papa']) }}" class="hero-chip">papa pastusa</a>
        </div>
    </section>

    <section class="como-funciona" aria-labelledby="titulo-como">
        <h2 class="titulo-seccion" id="titulo-como">cómo funciona</h2>
        <p class="sub-seccion">Del puesto de la plaza a tu bolsa, en tres pasos.</p>
        <div class="pasos">
            <article class="paso">
                <div class="paso-top">
                    <span class="paso-ico-wrap" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.35" y2="16.35"></line></svg>
                    </span>
                    <span class="paso-num">paso 01</span>
                </div>
                <h3>consulta</h3>
                <p>Explora los productos, precios y existencias reales de las plazas de mercado.</p>
            </article>

            <article class="paso">
                <div class="paso-top">
                    <span class="paso-ico-wrap" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    </span>
                    <span class="paso-num">paso 02</span>
                </div>
                <h3>reserva tu pedido</h3>
                <p>Elige las cantidades de un mismo local y resérvalas. Las existencias quedan apartadas para ti.</p>
            </article>

            <article class="paso">
                <div class="paso-top">
                    <span class="paso-ico-wrap" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    </span>
                    <span class="paso-num">paso 03</span>
                </div>
                <h3>recoge en la plaza</h3>
                <p>Cuando el vendedor lo marque como listo, pásalo a recoger al local con tu número de reserva.</p>
            </article>
        </div>
    </section>

    <section class="seccion-categorias" aria-labelledby="titulo-cats">
        <h2 class="titulo-seccion" id="titulo-cats">explora por categoría</h2>
        <p class="sub-seccion">Selecciona una sección para filtrar los productos frescos del día.</p>

        <nav class="barracategorias-circulos" aria-label="Categorías de productos">
            <!-- 1. Frutas -->
            <a href="{{ route('catalogo', ['cat' => 1]) }}" class="circulocategoria" style="text-decoration:none;">
                <div class="circulo-interno">
                    <div class="circulo-frente">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.9 4.9 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"></path>
                            <path d="M10 2c1 .5 2 2 2 5"></path>
                        </svg>
                    </div>
                    <div class="circulo-dorso"><span>frutas</span></div>
                </div>
                <span class="cat-label">frutas</span>
            </a>

            <!-- 2. Verduras -->
            <a href="{{ route('catalogo', ['cat' => 2]) }}" class="circulocategoria" style="text-decoration:none;">
                <div class="circulo-interno">
                    <div class="circulo-frente">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2.27 21.7s9.87-3.5 12.73-6.36a4.5 4.5 0 0 0-6.36-6.37C5.77 11.84 2.27 21.7 2.27 21.7z"></path>
                            <path d="M8.64 14l-2.05-2.04M15.34 15l-2.46-2.46"></path>
                            <path d="M22 9s-1.33-2-3.5-2C16.86 7 15 9 15 9s1.33 2 3.5 2S22 9 22 9z"></path>
                            <path d="M15 2s-2 1.33-2 3.5S15 9 15 9s2-1.84 2-3.5C17 3.33 15 2 15 2z"></path>
                        </svg>
                    </div>
                    <div class="circulo-dorso"><span>verduras</span></div>
                </div>
                <span class="cat-label">verduras</span>
            </a>

            <!-- 3. Lácteos -->
            <a href="{{ route('catalogo', ['cat' => 3]) }}" class="circulocategoria" style="text-decoration:none;">
                <div class="circulo-interno">
                    <div class="circulo-frente">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M8 2h8l1 4v14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V6l1-4z"></path>
                            <line x1="7" y1="6" x2="17" y2="6"></line>
                            <path d="M7 13c3-1.5 7 1.5 10 0"></path>
                        </svg>
                    </div>
                    <div class="circulo-dorso"><span>lácteos</span></div>
                </div>
                <span class="cat-label">lácteos</span>
            </a>

            <!-- 4. Tubérculos -->
            <a href="{{ route('catalogo', ['cat' => 4]) }}" class="circulocategoria" style="text-decoration:none;">
                <div class="circulo-interno">
                    <div class="circulo-frente">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M16.5 4.5c3.2 1.8 4.8 6.4 3.2 10.4-1.6 4-6.3 6.1-10.5 4.6-4.2-1.5-6.4-5.9-4.9-10C5.8 5.4 13.3 2.7 16.5 4.5z"></path>
                            <circle cx="10" cy="10" r="0.8"></circle>
                            <circle cx="14.5" cy="13.5" r="0.8"></circle>
                            <circle cx="11" cy="15.5" r="0.8"></circle>
                        </svg>
                    </div>
                    <div class="circulo-dorso"><span>tubérculos</span></div>
                </div>
                <span class="cat-label">tubérculos</span>
            </a>

            <!-- 5. Hierbas -->
            <a href="{{ route('catalogo', ['cat' => 5]) }}" class="circulocategoria" style="text-decoration:none;">
                <div class="circulo-interno">
                    <div class="circulo-frente">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                        </svg>
                    </div>
                    <div class="circulo-dorso"><span>hierbas</span></div>
                </div>
                <span class="cat-label">hierbas</span>
            </a>
        </nav>
    </section>

    <section class="cta">
        <a href="{{ route('catalogo') }}" class="botonaccion">
            <span>ver catálogo completo</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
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