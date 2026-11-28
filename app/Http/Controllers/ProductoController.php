<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Inventario;
use App\Models\Categoria;
use App\Models\LocalComercial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with(['categoria', 'local', 'inventario']);

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        $productos = $query->orderBy('id_producto', 'desc')->get();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $locales = LocalComercial::all();
        return view('productos.create', compact('categorias', 'locales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_local'      => 'required|exists:local_comercial,id_local',
            'id_categoria'  => 'required|exists:categoria,id_categoria',
            'nombre'        => 'required|string|max:100',
            'descripcion'   => 'nullable|string|max:255',
            'unidad_medida' => 'required|string|max:20',
            'precio'        => 'required|numeric|min:0',
            'cantidad'      => 'required|numeric|min:0',
            'stock_minimo'  => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $producto = Producto::create([
                'id_local'      => $request->id_local,
                'id_categoria'  => $request->id_categoria,
                'nombre'        => $request->nombre,
                'descripcion'   => $request->descripcion,
                'unidad_medida' => $request->unidad_medida,
                'precio'        => $request->precio,
                'activo'        => 1,
            ]);

            Inventario::create([
                'id_producto'         => $producto->id_producto,
                'cantidad'            => $request->cantidad,
                'stock_minimo'        => $request->stock_minimo,
                'fecha_actualizacion' => now(),
            ]);
        });

        return redirect()->route('productos.index')->with('success', 'Producto e inventario registrados.');
    }

    public function edit($id)
    {
        $producto = Producto::with('inventario')->findOrFail($id);
        $categorias = Categoria::all();
        $locales = LocalComercial::all();
        return view('productos.edit', compact('producto', 'categorias', 'locales'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_local'      => 'required|exists:local_comercial,id_local',
            'id_categoria'  => 'required|exists:categoria,id_categoria',
            'nombre'        => 'required|string|max:100',
            'descripcion'   => 'nullable|string|max:255',
            'unidad_medida' => 'required|string|max:20',
            'precio'        => 'required|numeric|min:0',
            'cantidad'      => 'required|numeric|min:0',
            'stock_minimo'  => 'required|numeric|min:0',
            'activo'        => 'required|boolean',
        ]);

        DB::transaction(function () use ($request, $id) {
            $producto = Producto::findOrFail($id);
            $producto->update($request->only([
                'id_local', 'id_categoria', 'nombre', 'descripcion', 'unidad_medida', 'precio', 'activo'
            ]));

            Inventario::updateOrCreate(
                ['id_producto' => $producto->id_producto],
                [
                    'cantidad'            => $request->cantidad,
                    'stock_minimo'        => $request->stock_minimo,
                    'fecha_actualizacion' => now(),
                ]
            );
        });

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            Inventario::where('id_producto', $id)->delete();
            Producto::findOrFail($id)->delete();
        });

        return redirect()->route('productos.index')->with('success', 'Producto eliminado del sistema.');
    }

    public function reportePdf()
    {
        $productos = Producto::with(['categoria', 'local', 'inventario'])->get();
        $bajoStock = $productos->filter(function ($p) {
            return $p->inventario && $p->inventario->cantidad < $p->inventario->stock_minimo;
        });

        $pdf = Pdf::loadView('productos.pdf', compact('productos', 'bajoStock'));
        return $pdf->download('reporte_inventario_feriapp.pdf');
    }
}
