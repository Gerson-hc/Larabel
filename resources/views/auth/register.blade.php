@extends('layouts.app')
@section('title', 'Registro de Usuario')

@section('content')
<h2>Registro de Cliente</h2>
<form id="registerForm" action="{{ route('register.post') }}" method="POST" novalidate>
    @csrf
    <div class="form-group">
        <label>Nombres</label>
        <input type="text" name="nombres" id="nombres" value="{{ old('nombres') }}" required>
        <span class="error-js" id="errNombres"></span>
    </div>
    <div class="form-group">
        <label>Apellidos</label>
        <input type="text" name="apellidos" id="apellidos" value="{{ old('apellidos') }}" required>
        <span class="error-js" id="errApellidos"></span>
    </div>
    <div class="form-group">
        <label>Correo electrónico</label>
        <input type="email" name="correo" id="correo" value="{{ old('correo') }}" required>
        <span class="error-js" id="errCorreo"></span>
    </div>
    <div class="form-group">
        <label>Teléfono</label>
        <input type="text" name="telefono" value="{{ old('telefono') }}">
    </div>
    <div class="form-group">
        <label>Contraseña (mínimo 6 caracteres)</label>
        <input type="password" name="password" id="password" required>
        <span class="error-js" id="errPass"></span>
    </div>
    <div class="form-group">
        <label>Confirmar contraseña</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required>
    </div>
    <button type="submit" class="btn btn-primary">Registrarme</button>
</form>
@endsection

@section('scripts')
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    let valid = true;
    const nombres = document.getElementById('nombres').value.trim();
    const correo = document.getElementById('correo').value.trim();
    const pass = document.getElementById('password').value;
    const confirm = document.getElementById('password_confirmation').value;

    document.querySelectorAll('.error-js').forEach(el => el.textContent = '');

    if (nombres.length < 2) {
        document.getElementById('errNombres').textContent = 'Ingresa tus nombres.';
        valid = false;
    }
    if (!correo.includes('@')) {
        document.getElementById('errCorreo').textContent = 'Correo inválido.';
        valid = false;
    }
    if (pass.length < 6 || pass !== confirm) {
        document.getElementById('errPass').textContent = 'La contraseña debe tener mínimo 6 caracteres y coincidir.';
        valid = false;
    }
    if (!valid) e.preventDefault();
});
</script>
@endsection
