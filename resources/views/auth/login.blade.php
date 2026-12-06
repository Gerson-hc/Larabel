<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Feriapp</title>
    <link rel="stylesheet" href="{{ asset('css/principal.css') }}">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: #f7f5ef;
            display: flex;
            font-family: system-ui, -apple-system, sans-serif;
            color: #1f2937;
        }
        .auth-layout {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            width: 100%;
            min-height: 100vh;
        }
        .auth-visual {
            position: relative;
            background-image: url('{{ asset('Imagenes/plaza.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px;
            color: #fff;
        }
        .auth-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(20, 54, 39, 0.88) 0%, rgba(27, 67, 50, 0.78) 60%, rgba(180, 83, 9, 0.45) 100%);
        }
        .auth-visual > * { position: relative; z-index: 2; }
        .logo-pill {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 16px;
            border-radius: 14px;
            width: fit-content;
            box-shadow: 0 4px 14px rgba(0,0,0,0.18);
            text-decoration: none;
        }
        .visual-copy h2 {
            font-size: 2rem;
            line-height: 1.2;
            margin: 0 0 12px;
            color: #fff;
        }
        .visual-copy p {
            font-size: 1rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.9);
            max-width: 420px;
            margin: 0 0 20px;
        }
        .visual-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .visual-badge {
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
        }

        .auth-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 18px;
            padding: 36px 32px;
            box-shadow: 0 12px 32px rgba(27, 67, 50, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-top: 5px solid #1b4332;
        }
        .mobile-logo { display: none; margin-bottom: 18px; justify-content: center; }
        .auth-card h1 {
            margin: 0 0 6px;
            font-size: 1.6rem;
            color: #1b4332;
        }
        .auth-sub {
            margin: 0 0 24px;
            color: #6b7280;
            font-size: 0.92rem;
        }
        .alerta-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 18px;
        }
        .campo { margin-bottom: 18px; }
        .campo label {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-ico {
            position: absolute;
            left: 13px;
            color: #6b7280;
            display: flex;
            pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            padding: 12px 42px 12px 40px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            background: #fdfcf9;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .input-wrap input:focus {
            outline: none;
            border-color: #1b4332;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.12);
        }
        .toggle-pass {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
        }
        .toggle-pass:hover { color: #1b4332; }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #1b4332;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 6px;
            box-shadow: 0 6px 16px rgba(27, 67, 50, 0.22);
            transition: background-color .2s ease, transform .15s ease;
        }
        .btn-submit:hover {
            background: #143627;
            transform: translateY(-1px);
        }

        .auth-links {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f3f4f6;
            text-align: center;
            font-size: 0.9rem;
            color: #4b5563;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .auth-links a {
            color: #1b4332;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-links a:hover { text-decoration: underline; }
        .link-visitante {
            color: #b45309 !important;
            font-weight: 600 !important;
            font-size: 0.86rem;
        }

        @media (max-width: 860px) {
            .auth-layout { grid-template-columns: 1fr; }
            .auth-visual { display: none; }
            .mobile-logo { display: flex; }
        }
    </style>
</head>
<body>
    <div class="auth-layout">
        <aside class="auth-visual">
            <a href="{{ route('inicio') }}" class="logo-pill">
                <img src="{{ asset('Imagenes/logo_sin_fondo.png') }}" alt="Feriapp" style="height: 52px; width: auto;">
            </a>

            <div class="visual-copy">
                <h2>Del puesto de la plaza directo a tu mesa</h2>
                <p>Gestiona tu inventario en tiempo real o reserva productos frescos con precios justos de nuestros comerciantes locales.</p>
                <div class="visual-badges">
                    <span class="visual-badge">Productos del día</span>
                    <span class="visual-badge">Reserva sin filas</span>
                    <span class="visual-badge">Comercio local</span>
                </div>
            </div>

            <div style="font-size: 0.82rem; color: rgba(255,255,255,0.75);">
                FeriApp · Plazas de mercado digitales
            </div>
        </aside>

        <main class="auth-form-side">
            <div class="auth-card">
                <div class="mobile-logo">
                    <a href="{{ route('inicio') }}">
                        <img src="{{ asset('Imagenes/logo_sin_fondo.png') }}" alt="Feriapp" style="height: 56px;">
                    </a>
                </div>

                <h1>bienvenido de vuelta</h1>
                <p class="auth-sub">Ingresa tus datos para continuar en FeriApp.</p>

                @if ($errors->any())
                    <div class="alerta-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="campo">
                        <label for="correo">correo electrónico</label>
                        <div class="input-wrap">
                            <span class="input-ico" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                            </span>
                            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" required autofocus>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="password">contraseña</label>
                        <div class="input-wrap">
                            <span class="input-ico" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </span>
                            <input type="password" id="password" name="password" placeholder="••••••••" required>

                           <div style="text-align: left; margin-top: 60px; margin-left: -345px; margin-bottom: 0px;">
                            <a href="{{ route('password.request') }}" style="color: #15803d; font-size: 0.85rem; font-weight: 600; text-decoration: none;">
                                ¿Olvidaste tu contraseña?
                                 </a>
                            </div>

                            <button type="button" class="toggle-pass" onclick="verClave('password', this)" aria-label="Mostrar u ocultar contraseña">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">iniciar sesión</button>
                    @if (session('status'))

<div style="background:#e8f5e9; color:#1b5e20; padding:10px 12px; border-radius:8px; margin-bottom:12px; font-size:13px;">

{{ session('status') }}

</div>

@endif
                </form>

                <div class="auth-links">
                    <span>¿no tienes cuenta? <a href="{{ route('register') }}">regístrate aquí</a></span>
                    <a href="{{ route('catalogo') }}" class="link-visitante">continuar como visitante al catálogo →</a>
                </div>
            </div>
        </main>
    </div>

    <script>
        function verClave(id, btn) {
            const input = document.getElementById(id);
            const esOculto = input.type === 'password';
            input.type = esOculto ? 'text' : 'password';
            btn.style.color = esOculto ? '#1b4332' : '#6b7280';
        }
        <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
    </script>
</body>
</html>