@extends('layouts.app')
@section('title', 'Editar Producto')

@section('content')
<h2>Editar Producto: {{ $producto->nombre }}</h2>
<form action="{{ route('productos.update', $producto->id_producto) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Local Comercial</label>
        <select name="id_local" required>
            @foreach($locales as $l)
                <option value="{{ $l->id_local }}" {{ old('id_local', $producto->id_local) == $l->id_local ? 'selected' : '' }}>
                    {{ $l->codigo }} - {{ $l->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Categoría</label>
        <select name="id_categoria" required>
            @foreach($categorias as $c)
                <option value="{{ $c->id_categoria }}" {{ old('id_categoria', $producto->id_categoria) == $c->id_categoria ? 'selected' : '' }}>
                    {{ $c->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
    </div>
    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descripcion" rows="2">{{ old('descripcion', $producto->descripcion) }}</textarea>
    </div>
    <div class="form-group">
        <label>Unidad de Medida</label>
        <input type="text" name="unidad_medida" value="{{ old('unidad_medida', $producto->unidad_medida) }}" required>
    </div>
    <div class="form-group">
        <label>Precio ($ COP)</label>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" min="0" required>
    </div>
    <div class="form-group">
        <label>Existencias Actuales</label>
        <input type="number" step="0.01" name="cantidad" value="{{ old('cantidad', $producto->inventario->cantidad ?? 0) }}" min="0" required>
    </div>
    <div class="form-group">
        <label>Stock Mínimo</label>
        <input type="number" step="0.01" name="stock_minimo" value="{{ old('stock_minimo', $producto->inventario->stock_minimo ?? 0) }}" min="0" required>
    </div>
    <div class="form-group">
        <label>Estado en Catálogo</label>
        <select name="activo">
            <option value="1" {{ old('activo', $producto->activo) == 1 ? 'selected' : '' }}>Activo</option>
            <option value="0" {{ old('activo', $producto->activo) == 0 ? 'selected' : '' }}>Inactivo (Dar de baja)</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver</a>
</form>
@endsection