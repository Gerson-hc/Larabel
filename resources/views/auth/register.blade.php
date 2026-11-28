<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - Feriapp</title>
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
            grid-template-columns: 0.95fr 1.15fr;
            width: 100%;
            min-height: 100vh;
        }
        .auth-visual {
            position: relative;
            background-image: url('{{ asset('Imagenes/plazafotos.jpeg') }}');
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
            background: linear-gradient(160deg, rgba(20, 54, 39, 0.9) 0%, rgba(27, 67, 50, 0.8) 65%, rgba(217, 119, 6, 0.45) 100%);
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
            font-size: 1.9rem;
            line-height: 1.25;
            margin: 0 0 12px;
            color: #fff;
        }
        .visual-copy p {
            font-size: 0.98rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.9);
            max-width: 400px;
            margin: 0 0 18px;
        }
        .lista-beneficios {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 0.9rem;
        }
        .lista-beneficios li {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .check-ico {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .auth-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 20px;
        }
        .auth-card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border-radius: 18px;
            padding: 32px 30px;
            box-shadow: 0 12px 32px rgba(27, 67, 50, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-top: 5px solid #d97706;
        }
        .mobile-logo { display: none; margin-bottom: 16px; justify-content: center; }
        .auth-card h1 {
            margin: 0 0 4px;
            font-size: 1.55rem;
            color: #1b4332;
        }
        .auth-sub {
            margin: 0 0 20px;
            color: #6b7280;
            font-size: 0.9rem;
        }
        .alerta-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }
        .fila-doble {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .campo { margin-bottom: 15px; }
        .campo label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.94rem;
            background: #fdfcf9;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .input-wrap input.con-ojo { padding-right: 40px; }
        .input-wrap input:focus {
            outline: none;
            border-color: #1b4332;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.12);
        }
        .toggle-pass {
            position: absolute;
            right: 11px;
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
            display: flex;
        }
        .toggle-pass:hover { color: #1b4332; }

        .reglas-pass {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 12px;
            font-size: 0.8rem;
        }
        .regla-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #6b7280;
            transition: color .2s ease;
        }
        .regla-item .dot {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 1.5px solid #d1d5db;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: bold;
            flex-shrink: 0;
        }
        .regla-item.ok {
            color: #15803d;
            font-weight: 600;
        }
        .regla-item.ok .dot {
            background: #15803d;
            border-color: #15803d;
            color: #fff;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #d97706;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
            box-shadow: 0 6px 16px rgba(217, 119, 6, 0.25);
            transition: background-color .2s ease, transform .15s ease;
        }
        .btn-submit:hover {
            background: #b45309;
            transform: translateY(-1px);
        }

        .auth-links {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f3f4f6;
            text-align: center;
            font-size: 0.9rem;
            color: #4b5563;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .auth-links a {
            color: #1b4332;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-links a:hover { text-decoration: underline; }

        @media (max-width: 860px) {
            .auth-layout { grid-template-columns: 1fr; }
            .auth-visual { display: none; }
            .mobile-logo { display: flex; }
        }
        @media (max-width: 520px) {
            .fila-doble, .reglas-pass { grid-template-columns: 1fr; gap: 6px; }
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
                <h2>Únete a la plaza de mercado digital</h2>
                <p>Crea tu cuenta en menos de un minuto y empieza a comprar fresco o administrar los productos de tu local.</p>
                <ul class="lista-beneficios">
                    <li>
                        <span class="check-ico">✓</span>
                        <span>Consulta precios y disponibilidad real al instante</span>
                    </li>
                    <li>
                        <span class="check-ico">✓</span>
                        <span>Aparta tus productos y recoge sin hacer fila</span>
                    </li>
                    <li>
                        <span class="check-ico">✓</span>
                        <span>Apoya directamente a los comerciantes de la plaza</span>
                    </li>
                </ul>
            </div>

            <div style="font-size: 0.82rem; color: rgba(255,255,255,0.75);">
                FeriApp · Equipo GAES 3
            </div>
        </aside>

        <main class="auth-form-side">
            <div class="auth-card">
                <div class="mobile-logo">
                    <a href="{{ route('inicio') }}">
                        <img src="{{ asset('Imagenes/logo_sin_fondo.png') }}" alt="Feriapp" style="height: 54px;">
                    </a>
                </div>

                <h1>crea tu cuenta</h1>
                <p class="auth-sub">Completa tus datos para registrarte en FeriApp.</p>

                @if ($errors->any())
                    <div class="alerta-error">
                        <ul style="margin: 0; padding-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="error-js" class="alerta-error" style="display: none;"></div>

                <form method="POST" action="{{ route('register.post') }}" id="form-registro">
                    @csrf
                    <div class="fila-doble">
                        <div class="campo">
                            <label for="nombres">nombres</label>
                            <div class="input-wrap">
                                <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}" placeholder="Ej: Carlos" required autofocus>
                            </div>
                        </div>

                        <div class="campo">
                            <label for="apellidos">apellidos</label>
                            <div class="input-wrap">
                                <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" placeholder="Ej: Gómez" required>
                            </div>
                        </div>
                    </div>

                    <div class="fila-doble">
                        <div class="campo">
                            <label for="correo">correo electrónico</label>
                            <div class="input-wrap">
                                <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" required>
                            </div>
                        </div>

                        <div class="campo">
                            <label for="telefono">teléfono / celular</label>
                            <div class="input-wrap">
                                <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="300 123 4567" required>
                            </div>
                        </div>
                    </div>

                    <div class="fila-doble">
                        <div class="campo">
                            <label for="password">contraseña</label>
                            <div class="input-wrap">
                                <input type="password" id="password" name="password" class="con-ojo" placeholder="Crea una contraseña" required>
                                <button type="button" class="toggle-pass" onclick="verClave('password', this)" aria-label="Mostrar u ocultar contraseña">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            </div>
                        </div>

                        <div class="campo">
                            <label for="password_confirmation">confirmar contraseña</label>
                            <div class="input-wrap">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="con-ojo" placeholder="Repite la contraseña" required>
                                <button type="button" class="toggle-pass" onclick="verClave('password_confirmation', this)" aria-label="Mostrar u ocultar confirmación">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="reglas-pass" aria-label="Requisitos de contraseña">
                        <div class="regla-item" id="r-len"><span class="dot">✓</span> Mínimo 8 caracteres</div>
                        <div class="regla-item" id="r-may"><span class="dot">✓</span> Al menos 1 mayúscula</div>
                        <div class="regla-item" id="r-min"><span class="dot">✓</span> Al menos 1 minúscula</div>
                        <div class="regla-item" id="r-num"><span class="dot">✓</span> Al menos 1 número</div>
                        <div class="regla-item" id="r-esp"><span class="dot">✓</span> 1 carácter especial (!@#$%*)</div>
                        <div class="regla-item" id="r-igu"><span class="dot">✓</span> Las contraseñas coinciden</div>
                    </div>

                    <button type="submit" class="btn-submit">crear cuenta</button>
                </form>

                <div class="auth-links">
                    <span>¿ya tienes una cuenta? <a href="{{ route('login') }}">inicia sesión</a></span>
                    <a href="{{ route('inicio') }}" style="color:#6b7280; font-weight:600; font-size:0.85rem;">← volver al inicio</a>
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

        const passInput = document.getElementById('password');
        const confInput = document.getElementById('password_confirmation');
        const errorJs = document.getElementById('error-js');

        function validarReglas() {
            const v = passInput.value;
            const c = confInput.value;

            const cumpleLen = v.length >= 8;
            const cumpleMay = /[A-Z]/.test(v);
            const cumpleMin = /[a-z]/.test(v);
            const cumpleNum = /[0-9]/.test(v);
            const cumpleEsp = /[^A-Za-z0-9]/.test(v);
            const cumpleIgu = v.length > 0 && v === c;

            document.getElementById('r-len').classList.toggle('ok', cumpleLen);
            document.getElementById('r-may').classList.toggle('ok', cumpleMay);
            document.getElementById('r-min').classList.toggle('ok', cumpleMin);
            document.getElementById('r-num').classList.toggle('ok', cumpleNum);
            document.getElementById('r-esp').classList.toggle('ok', cumpleEsp);
            document.getElementById('r-igu').classList.toggle('ok', cumpleIgu);

            return cumpleLen && cumpleMay && cumpleMin && cumpleNum && cumpleEsp && cumpleIgu;
        }

        passInput.addEventListener('input', validarReglas);
        confInput.addEventListener('input', validarReglas);

        document.getElementById('form-registro').addEventListener('submit', function(e) {
            if (!validarReglas()) {
                e.preventDefault();
                errorJs.textContent = 'Por favor cumple todos los requisitos de contraseña segura antes de continuar.';
                errorJs.style.display = 'block';
            } else {
                errorJs.style.display = 'none';
            }
        });
    </script>
</body>
</html>