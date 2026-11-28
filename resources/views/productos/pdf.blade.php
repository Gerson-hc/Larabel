<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { color: #2e7d32; border-bottom: 2px solid #2e7d32; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background-color: #e8f5e9; }
        .alerta { color: #c62828; font-weight: bold; }
    </style>
</head>
<body>
    <h1>FeriApp — Reporte General de Inventario</h1>
    <p><strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }} | <strong>Equipo:</strong> GAES 3 (Ficha 3478080)</p>

    <h3>1. Alerta de Reposición (Productos bajo stock mínimo - RF-12)</h3>
    @if($bajoStock->count() > 0)
        <table>
            <thead>
                <tr><th>Producto</th><th>Local</th><th>Existencias</th><th>Stock Mínimo</th></tr>
            </thead>
            <tbody>
                @foreach($bajoStock as $item)
                <tr>
                    <td>{{ $item->nombre }}</td>
                    <td>{{ $item->local->nombre ?? 'N/A' }}</td>
                    <td class="alerta">{{ $item->inventario->cantidad }} {{ $item->unidad_medida }}</td>
                    <td>{{ $item->inventario->stock_minimo }} {{ $item->unidad_medida }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Todos los productos cuentan con existencias por encima del mínimo.</p>
    @endif

    <h3>2. Inventario Consolidado de Plazas</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Producto</th><th>Categoría</th><th>Local</th><th>Precio</th><th>Cantidad</th></tr>
        </thead>
        <tbody>
            @foreach($productos as $p)
            <tr>
                <td>{{ $p->id_producto }}</td>
                <td>{{ $p->nombre }}</td>
                <td>{{ $p->categoria->nombre ?? '' }}</td>
                <td>{{ $p->local->nombre ?? '' }}</td>
                <td>${{ number_format($p->precio, 0, ',', '.') }}</td>
                <td>{{ $p->inventario->cantidad ?? 0 }} {{ $p->unidad_medida }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
