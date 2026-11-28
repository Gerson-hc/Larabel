<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Feriapp</title>
    <link rel="stylesheet" href="{{ asset('css/autenticacion.css') }}">
</head>
<body>
    <div class="contenedor-auth">
        <a href="{{ route('inicio') }}" class="logo-auth">feriapp</a>
        <h2 style="color:#333; margin-bottom:20px;">bienvenido de vuelta</h2>
        
        {{-- Alertas de error desde el backend de Laravel --}}
        @if ($errors->any())
            <div style="background:#ffe5e8; color:#d90429; padding:10px; border-radius:6px; margin-bottom:15px; font-size:0.85rem; font-weight:bold;">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div style="background:#e6f4ea; color:#1e7e34; padding:10px; border-radius:6px; margin-bottom:15px; font-size:0.85rem; font-weight:bold;">
                {{ session('status') }}
            </div>
        @endif

        <form id="form-login-laravel" class="form-auth" method="POST" action="{{ route('login.post') }}" novalidate>
            @csrf

            <label for="inp-correo">correo electrónico</label>
            <input type="email" id="inp-correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" autocomplete="email" required>
            <p id="err-correo" class="error-inline" style="display:none; color:#d90429; font-size:0.85rem; margin-top:-10px; margin-bottom:15px; font-weight:bold;"></p>

            <label for="inp-pass">contraseña</label>
            <div style="position: relative; width: 100%;">
                <input type="password" id="inp-pass" name="password" placeholder="••••••••" autocomplete="current-password" style="padding-right: 40px; width: 100%; box-sizing: border-box;" required>
                <button type="button" id="btn-ojo-pass" aria-label="Mostrar contraseña" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 1.2rem; user-select: none; z-index: 10; border:0; background:transparent; padding:6px;">👁️</button>
            </div>
            <p id="err-pass" class="error-inline" style="display:none; color:#d90429; font-size:0.85rem; margin-top:5px; margin-bottom:15px; font-weight:bold;"></p>

            <button type="submit" id="btn-accion-auth" class="btn-auth">iniciar sesión</button>
        </form>

        <div class="enlaces-auth">
            <p style="margin-top:10px;">¿no tienes cuenta? <a href="{{ route('register') }}">regístrate</a></p>
            <p style="margin-top:10px;"><a href="{{ route('inicio') }}">continuar como visitante</a></p>
        </div>
    </div>
    
    {{-- Script limpio de validación frontend + botón mostrar contraseña (sin bloquear envío a Laravel) --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnOjo = document.getElementById('btn-ojo-pass');
            const inpPass = document.getElementById('inp-pass');
            const inpCorreo = document.getElementById('inp-correo');
            const errCorreo = document.getElementById('err-correo');
            const errPass = document.getElementById('err-pass');
            const form = document.getElementById('form-login-laravel');

            btnOjo.addEventListener('click', () => {
                const esPassword = inpPass.type === 'password';
                inpPass.type = esPassword ? 'text' : 'password';
                btnOjo.textContent = esPassword ? '🙈' : '👁️';
            });

            form.addEventListener('submit', (e) => {
                let valido = true;
                errCorreo.style.display = 'none';
                errPass.style.display = 'none';

                if (!inpCorreo.value.trim() || !inpCorreo.value.includes('@')) {
                    errCorreo.textContent = 'Ingresa un correo electrónico válido.';
                    errCorreo.style.display = 'block';
                    valido = false;
                }

                if (!inpPass.value.trim()) {
                    errPass.textContent = 'Ingresa tu contraseña.';
                    errPass.style.display = 'block';
                    valido = false;
                }

                if (!valido) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>