@extends('layouts.app')
@section('title', 'Iniciar Sesión')

@section('content')
<h2>Iniciar Sesión en FeriApp</h2>
<form id="loginForm" action="{{ route('login.post') }}" method="POST" novalidate>
    @csrf
    <div class="form-group">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
        <span class="error-js" id="errCorreo"></span>
    </div>
    <div class="form-group">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>
        <span class="error-js" id="errPass"></span>
    </div>
    <button type="submit" class="btn btn-primary">Ingresar</button>
    <a href="{{ route('register') }}" style="margin-left:1rem;">¿No tienes cuenta? Regístrate</a>
</form>
@endsection

@section('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    let valid = true;
    const correo = document.getElementById('correo').value.trim();
    const pass = document.getElementById('password').value;

    document.getElementById('errCorreo').textContent = '';
    document.getElementById('errPass').textContent = '';

    if (!correo || !correo.includes('@')) {
        document.getElementById('errCorreo').textContent = 'Ingresa un correo electrónico válido.';
        valid = false;
    }
    if (pass.length < 4) {
        document.getElementById('errPass').textContent = 'La contraseña es obligatoria.';
        valid = false;
    }
    if (!valid) e.preventDefault();
});
</script>
@endsection
