@extends('layouts.app')
@section('title', 'Nuevo Producto')

@section('content')
<h2>Registrar Producto en Inventario</h2>
<form id="prodForm" action="{{ route('productos.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Local Comercial</label>
        <select name="id_local" required>
            @foreach($locales as $l)
                <option value="{{ $l->id_local }}">{{ $l->codigo }} - {{ $l->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Categoría</label>
        <select name="id_categoria" required>
            @foreach($categorias as $c)
                <option value="{{ $c->id_categoria }}">{{ $c->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Nombre del Producto</label>
        <input type="text" name="nombre" id="nombre" required>
        <span class="error-js" id="errNombre"></span>
    </div>
    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descripcion" rows="2"></textarea>
    </div>
    <div class="form-group">
        <label>Unidad de Medida (kg, libra, unidad, atado)</label>
        <input type="text" name="unidad_medida" id="unidad_medida" required>
    </div>
    <div class="form-group">
        <label>Precio ($ COP)</label>
        <input type="number" step="0.01" name="precio" id="precio" required>
        <span class="error-js" id="errPrecio"></span>
    </div>
    <div class="form-group">
        <label>Existencias Iniciales</label>
        <input type="number" step="0.01" name="cantidad" id="cantidad" required>
    </div>
    <div class="form-group">
        <label>Stock Mínimo (Alerta)</label>
        <input type="number" step="0.01" name="stock_minimo" id="stock_minimo" required>
    </div>
    <button type="submit" class="btn btn-primary">Guardar Producto</button>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection

@section('scripts')
<script>
document.getElementById('prodForm').addEventListener('submit', function(e) {
    const precio = parseFloat(document.getElementById('precio').value);
    const cantidad = parseFloat(document.getElementById('cantidad').value);
    document.getElementById('errPrecio').textContent = '';

    if (isNaN(precio) || precio < 0 || isNaN(cantidad) || cantidad < 0) {
        document.getElementById('errPrecio').textContent = 'El precio y las existencias no pueden ser negativos (HU-10).';
        e.preventDefault();
    }
});
</script>
@endsection
