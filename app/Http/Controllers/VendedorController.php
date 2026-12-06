<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendedorController extends Controller
{
    public function panel()
    {
        $idLocal = $this->obtenerLocalActual();

        $local = DB::table('local_comercial')
            ->join('plaza', 'local_comercial.id_plaza', '=', 'plaza.id_plaza')
            ->where('local_comercial.id_local', $idLocal)
            ->select(
                'local_comercial.id_local',
                'local_comercial.codigo',
                'local_comercial.nombre',
                'local_comercial.descripcion',
                'local_comercial.estado',
                'plaza.nombre as nombre_plaza',
                'plaza.localidad'
            )
            ->first();

        $productos = DB::table('producto')
            ->join('categoria', 'producto.id_categoria', '=', 'categoria.id_categoria')
            ->leftJoin('inventario', 'producto.id_producto', '=', 'inventario.id_producto')
            ->where('producto.id_local', $idLocal)
            ->where('producto.activo', 1)
            ->select(
                'producto.id_producto',
                'producto.nombre',
                'producto.unidad_medida',
                'producto.precio',
                'categoria.nombre as categoria',
                DB::raw('COALESCE(inventario.cantidad, 0) as cantidad'),
                DB::raw('COALESCE(inventario.stock_minimo, 0) as stock_minimo')
            )
            ->get();

        $pedidos = DB::table('venta')
            ->join('usuario', 'venta.id_cliente', '=', 'usuario.id_usuario')
            ->where('venta.id_local', $idLocal)
            ->orderByDesc('venta.fecha')
            ->select(
                'venta.id_venta',
                'venta.fecha',
                'venta.total',
                'venta.estado',
                'usuario.nombres',
                'usuario.apellidos'
            )
            ->get();

        $ventasHoy = DB::table('venta')
            ->where('id_local', $idLocal)
            ->whereDate('fecha', now()->toDateString())
            ->where('estado', '!=', 'cancelada')
            ->sum('total');

        return view('vendedor.panel', compact('local', 'productos', 'pedidos', 'ventasHoy'));
    }

    public function cambiarEstadoPedido(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:registrada,lista,entregada,cancelada',
        ]);

        DB::table('venta')
            ->where('id_venta', $id)
            ->update(['estado' => $request->estado]);

        return response()->json(['ok' => true, 'estado' => $request->estado]);
    }
public function registrarVentaPos(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id_producto' => 'required|integer',
            'items.*.cantidad' => 'required|numeric|min:0.1',
            'metodo_pago' => 'nullable|string|max:50',
        ]);

        $idLocal = $this->obtenerLocalActual();
        $idClienteMostrador = DB::table('usuario')->value('id_usuario') ?? 1;

        DB::beginTransaction();

        try {
            $totalVenta = 0;
            $detalles = [];

            foreach ($request->items as $item) {
                $prod = DB::table('producto')
                    ->leftJoin('inventario', 'producto.id_producto', '=', 'inventario.id_producto')
                    ->where('producto.id_producto', $item['id_producto'])
                    ->where('producto.id_local', $idLocal)
                    ->select('producto.id_producto', 'producto.precio', 'inventario.cantidad')
                    ->first();

                if (!$prod) {
                    throw new \Exception('Producto no encontrado en el local.');
                }

                $cant = (float) $item['cantidad'];
                $stockActual = (float) ($prod->cantidad ?? 0);

                if ($cant > $stockActual) {
                    throw new \Exception('Stock insuficiente para uno de los productos.');
                }

                $subtotal = $cant * (float) $prod->precio;
                $totalVenta += $subtotal;

                $detalles[] = [
                    'id_producto' => $prod->id_producto,
                    'cantidad' => $cant,
                    'precio_unitario' => $prod->precio,
                    'subtotal' => $subtotal,
                ];
            }

            $idVenta = DB::table('venta')->insertGetId([
                'id_cliente' => $idClienteMostrador,
                'id_local' => $idLocal,
                'fecha' => now(),
                'total' => $totalVenta,
                'estado' => 'entregada',
            ]);

            foreach ($detalles as $det) {
                DB::table('detalle_venta')->insert([
                    'id_venta' => $idVenta,
                    'id_producto' => $det['id_producto'],
                    'cantidad' => $det['cantidad'],
                    'precio_unitario' => $det['precio_unitario'],
                    'subtotal' => $det['subtotal'],
                ]);

                DB::table('inventario')
                    ->where('id_producto', $det['id_producto'])
                    ->decrement('cantidad', $det['cantidad']);
            }

            DB::commit();

            return response()->json([
                'ok' => true,
                'id_venta' => $idVenta,
                'total' => $totalVenta,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
    
   private function obtenerLocalActual()
    {
        if (auth()->check()) {
            $user = auth()->user();

            $local = DB::table('local_comercial')
                ->where('id_productor', $user->id_usuario)
                ->first();

            if ($local) {
                return (int) $local->id_local;
            }
        }

        return 1;
    }
    public function ajustarStock(Request $request, $idProducto)
    {
        $request->validate([
            'delta' => 'required|numeric',
        ]);

        $idLocal = $this->obtenerLocalActual();

        $prod = DB::table('producto')
            ->where('id_producto', $idProducto)
            ->where('id_local', $idLocal)
            ->first();

        if (!$prod) {
            return response()->json(['ok' => false, 'message' => 'Producto no encontrado.'], 404);
        }

        $inv = DB::table('inventario')->where('id_producto', $idProducto)->first();

        if ($inv) {
            $nuevaCantidad = max(0, (float) $inv->cantidad + (float) $request->delta);
            DB::table('inventario')
                ->where('id_producto', $idProducto)
                ->update(['cantidad' => $nuevaCantidad]);
        } else {
            $nuevaCantidad = max(0, (float) $request->delta);
            DB::table('inventario')->insert([
                'id_producto' => $idProducto,
                'cantidad' => $nuevaCantidad,
                'stock_minimo' => 5,
            ]);
        }

        return response()->json(['ok' => true, 'cantidad' => $nuevaCantidad]);
    }private function autorizarVendedor()
    {
        if (!auth()->check()) {
            return null;
        }

        $user = auth()->user();
        $rol = strtolower((string) ($user->rol ?? $user->tipo_usuario ?? ''));

        if (in_array($user->id_rol ?? null, [1, 2], true) || in_array($rol, ['vendedor', 'locatario', 'admin', 'administrador'], true)) {
            return $user;
        }

        abort(403, 'No tienes permisos para acceder al panel de vendedor.');
    }
} // <- Última llave que cierra la clase VendedorController}