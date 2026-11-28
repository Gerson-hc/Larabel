@extends('layouts.app')
@section('title', 'Gestión de Productos e Inventario')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center;">
    <h2>Módulo de Inventarios y Productos</h2>
    <div>
        <a href="{{ route('productos.pdf') }}" class="btn btn-secondary">Descargar Reporte PDF</a>
        <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
    </div>
</div>

<form method="GET" action="{{ route('productos.index') }}" style="margin-top:1rem; display:flex; gap:0.5rem;">
    <input type="text" name="buscar" placeholder="Buscar producto..." value="{{ request('buscar') }}" style="padding:0.5rem; flex:1;">
    <button type="submit" class="btn btn-primary">Buscar</button>
</form>

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Local</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Existencias</th>
            <th>Estado Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($productos as $p)
        <tr>
            <td><strong>{{ $p->nombre }}</strong><br><small>{{ $p->unidad_medida }}</small></td>
            <td>{{ $p->local->nombre ?? 'N/A' }}</td>
            <td>{{ $p->categoria->nombre ?? 'N/A' }}</td>
            <td>${{ number_format($p->precio, 0, ',', '.') }}</td>
            <td>{{ $p->inventario->cantidad ?? 0 }} (Mín: {{ $p->inventario->stock_minimo ?? 0 }})</td>
            <td>
                @if($p->inventario && $p->inventario->cantidad < $p->inventario->stock_minimo)
                    <span class="badge-low">Stock Bajo</span>
                @else
                    <span class="badge-ok">Disponible</span>
                @endif
            </td>
            <td>
                <a href="{{ route('productos.edit', $p->id_producto) }}" class="btn btn-secondary" style="padding:0.3rem 0.6rem;">Editar</a>
                <form action="{{ route('productos.destroy', $p->id_producto) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar este producto?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="padding:0.3rem 0.6rem;">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7">No hay productos registrados.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
