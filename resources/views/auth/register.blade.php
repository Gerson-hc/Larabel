<!-- FeriApp - Equipo GAES 3 - SENA ADSO - Ficha 3478080 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Feriapp</title>
    <link rel="stylesheet" href="{{ asset('css/autenticacion.css') }}">
</head>
<body>
    <div class="contenedor-auth">
        <a href="{{ route('inicio') }}" class="logo-auth">feriapp</a>
        <h2 style="color:#333; margin-bottom:5px;">crear cuenta nueva</h2>
        <p style="color:#666; font-size:0.9rem; margin-bottom:20px;">únete a feriapp</p>
        
        {{-- Errores de validación desde el servidor Laravel --}}
        @if ($errors->any())
            <div style="background:#ffe5e8; color:#d90429; padding:10px; border-radius:6px; margin-bottom:15px; font-size:0.85rem; text-align:left;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="form-registro-laravel" class="form-auth" method="POST" action="{{ route('register.post') }}" novalidate>
            @csrf

            <p style="color:#666; font-size:0.85rem; margin-bottom:15px;">regístrate para gestionar tus productos e inventarios en las plazas de mercado.</p>

            <label for="inp-nombres">nombres</label>
            <input type="text" id="inp-nombres" name="nombres" value="{{ old('nombres') }}" placeholder="ej: Juan Carlos" autocomplete="given-name" required>
            <p id="err-nombres" class="error-inline" style="display:none; color:#d90429; font-size:0.85rem; margin-top:-10px; margin-bottom:15px; font-weight:bold;"></p>

            <label for="inp-apellidos">apellidos</label>
            <input type="text" id="inp-apellidos" name="apellidos" value="{{ old('apellidos') }}" placeholder="ej: Pérez Gómez" autocomplete="family-name" required>
            <p id="err-apellidos" class="error-inline" style="display:none; color:#d90429; font-size:0.85rem; margin-top:-10px; margin-bottom:15px; font-weight:bold;"></p>

            <label for="inp-correo">correo electrónico</label>
            <input type="email" id="inp-correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" autocomplete="email" required>
            <p id="err-correo" class="error-inline" style="display:none; color:#d90429; font-size:0.85rem; margin-top:-10px; margin-bottom:15px; font-weight:bold;"></p>

            <label for="inp-pass">crear contraseña</label>
            <div style="position: relative; width: 100%;">
                <input type="password" id="inp-pass" name="password" placeholder="••••••••" autocomplete="new-password" style="padding-right: 40px; width: 100%; box-sizing: border-box;" required>
                <button type="button" id="btn-ojo-pass" aria-label="Mostrar contraseña" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 1.2rem; user-select: none; z-index: 10; border:0; background:transparent; padding:6px;">👁️</button>
            </div>
            
            <ul id="checklist-pass" style="list-style:none; padding:0; margin:8px 0 12px; font-size:0.85rem; color:#666; text-align:left;">
                <li data-regla="len"><span>☐</span> Mínimo 8 caracteres</li>
                <li data-regla="may"><span>☐</span> Una mayúscula</li>
                <li data-regla="min"><span>☐</span> Una minúscula</li>
                <li data-regla="num"><span>☐</span> Un número</li>
                <li data-regla="esp"><span>☐</span> Un carácter especial</li>
            </ul>
            <p id="err-pass" class="error-inline" style="display:none; color:#d90429; font-size:0.85rem; margin-top:5px; margin-bottom:15px; font-weight:bold;"></p>

            <label for="inp-pass-confirm">confirmar contraseña</label>
            <input type="password" id="inp-pass-confirm" name="password_confirmation" placeholder="••••••••" autocomplete="new-password" required>
            <p id="err-pass-confirm" class="error-inline" style="display:none; color:#d90429; font-size:0.85rem; margin-top:-10px; margin-bottom:15px; font-weight:bold;"></p>

            <button type="submit" id="btn-accion-auth" class="btn-auth">completar registro</button>
        </form>

        <div class="enlaces-auth">
            <p style="margin-top:10px;"><a href="{{ route('login') }}">¿ya tienes cuenta? inicia sesión aquí</a></p>
            <p style="margin-top:10px;"><a href="{{ route('inicio') }}">volver al inicio</a></p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnOjo = document.getElementById('btn-ojo-pass');
            const inpPass = document.getElementById('inp-pass');
            const inpPassConfirm = document.getElementById('inp-pass-confirm');
            const inpNombres = document.getElementById('inp-nombres');
            const inpApellidos = document.getElementById('inp-apellidos');
            const inpCorreo = document.getElementById('inp-correo');
            const form = document.getElementById('form-registro-laravel');

            const reglas = {
                len: (v) => v.length >= 8,
                may: (v) => /[A-Z]/.test(v),
                min: (v) => /[a-z]/.test(v),
                num: (v) => /[0-9]/.test(v),
                esp: (v) => /[^A-Za-z0-9]/.test(v)
            };

            btnOjo.addEventListener('click', () => {
                const esPass = inpPass.type === 'password';
                inpPass.type = esPass ? 'text' : 'password';
                inpPassConfirm.type = esPass ? 'text' : 'password';
                btnOjo.textContent = esPass ? '🙈' : '👁️';
            });

            inpPass.addEventListener('input', () => {
                const val = inpPass.value;
                Object.keys(reglas).forEach(key => {
                    const item = document.querySelector(`#checklist-pass li[data-regla="${key}"]`);
                    const cumple = reglas[key](val);
                    item.querySelector('span').textContent = cumple ? '✅' : '☐';
                    item.style.color = cumple ? '#1e7e34' : '#666';
                });
            });

            form.addEventListener('submit', (e) => {
                let valido = true;
                document.querySelectorAll('.error-inline').forEach(el => el.style.display = 'none');

                if (!inpNombres.value.trim()) {
                    document.getElementById('err-nombres').textContent = 'Ingresa tus nombres.';
                    document.getElementById('err-nombres').style.display = 'block';
                    valido = false;
                }
                if (!inpApellidos.value.trim()) {
                    document.getElementById('err-apellidos').textContent = 'Ingresa tus apellidos.';
                    document.getElementById('err-apellidos').style.display = 'block';
                    valido = false;
                }
                if (!inpCorreo.value.trim() || !inpCorreo.value.includes('@')) {
                    document.getElementById('err-correo').textContent = 'Ingresa un correo electrónico válido.';
                    document.getElementById('err-correo').style.display = 'block';
                    valido = false;
                }
                if (inpPass.value.length < 8) {
                    document.getElementById('err-pass').textContent = 'La contraseña debe tener al menos 8 caracteres.';
                    document.getElementById('err-pass').style.display = 'block';
                    valido = false;
                }
                if (inpPass.value !== inpPassConfirm.value) {
                    document.getElementById('err-pass-confirm').textContent = 'Las contraseñas no coinciden.';
                    document.getElementById('err-pass-confirm').style.display = 'block';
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