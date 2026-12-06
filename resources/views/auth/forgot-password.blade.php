<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña | FeriApp</title>
    <style>
        :root {
            --primary: #15803d;
            --primary-hover: #166534;
            --primary-soft: #dcfce7;
            --bg-page: #f5f7f4;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: var(--card-bg);
            width: 100%;
            max-width: 430px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .card-header {
            background: var(--primary);
            color: #ffffff;
            padding: 26px 28px;
            text-align: center;
        }

        .card-header .badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .card-header h1 {
            font-size: 22px;
            font-weight: 700;
        }

        .card-body {
            padding: 28px;
        }

        .description {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 20px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 18px;
            line-height: 1.45;
        }

        .alert-ok {
            background: var(--primary-soft);
            color: #14532d;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type="email"] {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="email"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.15);
        }

        .btn-primary {
            width: 100%;
            background: var(--primary);
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13.5px;
        }

        .footer-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <span class="badge">FeriApp</span>
            <h1>¿Olvidaste tu contraseña?</h1>
        </div>
        <div class="card-body">
            <p class="description">
                Escribe el correo asociado a tu cuenta y te enviaremos un enlace para que puedas crear una nueva contraseña.
            </p>

            @if (session('ok'))
                <div class="alert alert-ok">{{ session('ok') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label for="correo">Correo electrónico</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="{{ old('correo') }}"
                        placeholder="ejemplo@feriapp.com"
                        required
                        autofocus
                    >
                </div>

                <button type="submit" class="btn-primary">Enviar enlace de recuperación</button>
            </form>

            <div class="footer-link">
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}">← Volver al inicio de sesión</a>
            </div>
        </div>
    </div>
</body>
</html>