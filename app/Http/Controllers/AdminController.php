<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Inventario;
use App\Models\LocalComercial;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function index()
    {
        $usuarios   = User::with('rol')->orderByDesc('id_usuario')->get();
        $roles      = Rol::orderBy('id_rol')->get();
        $plazas     = DB::table('plaza')->orderBy('nombre')->get();
        $locales    = LocalComercial::with('vendedor')->orderBy('id_local')->get();
        $vendedores = User::where('id_rol', 2)->where('estado', 'activo')->orderBy('nombres')->get();
        $categorias = Categoria::orderBy('nombre')->get();
        $productos  = Producto::with(['categoria', 'local', 'inventario'])->orderByDesc('id_producto')->get();

        $ventas = DB::table('venta')
            ->join('usuario', 'venta.id_cliente', '=', 'usuario.id_usuario')
            ->join('local_comercial', 'venta.id_local', '=', 'local_comercial.id_local')
            ->select(
                'venta.id_venta',
                'venta.fecha',
                'venta.total',
                'venta.estado',
                DB::raw("CONCAT(usuario.nombres, ' ', usuario.apellidos) as cliente_nombre"),
                'local_comercial.nombre as local_nombre'
            )
            ->orderByDesc('venta.id_venta')
            ->get();

        $detalles = DB::table('detalle_venta')
            ->join('producto', 'detalle_venta.id_producto', '=', 'producto.id_producto')
            ->select(
                'detalle_venta.id_venta',
                'detalle_venta.cantidad',
                'detalle_venta.precio_unitario',
                'detalle_venta.subtotal',
                'producto.nombre as producto_nombre',
                'producto.unidad_medida'
            )
            ->get()
            ->groupBy('id_venta');

        $calProductos = DB::table('calificacion_producto')
            ->join('producto', 'calificacion_producto.id_producto', '=', 'producto.id_producto')
            ->join('usuario', 'calificacion_producto.id_cliente', '=', 'usuario.id_usuario')
            ->select(
                'calificacion_producto.*',
                'producto.nombre as producto_nombre',
                DB::raw("CONCAT(usuario.nombres, ' ', usuario.apellidos) as cliente_nombre")
            )
            ->orderByDesc('calificacion_producto.id_calificacion')
            ->get();

        $calLocales = DB::table('calificacion_local')
            ->join('local_comercial', 'calificacion_local.id_local', '=', 'local_comercial.id_local')
            ->join('usuario', 'calificacion_local.id_cliente', '=', 'usuario.id_usuario')
            ->select(
                'calificacion_local.*',
                'local_comercial.nombre as local_nombre',
                DB::raw("CONCAT(usuario.nombres, ' ', usuario.apellidos) as cliente_nombre")
            )
            ->orderByDesc('calificacion_local.id_calificacion')
            ->get();

        $alertas = $productos->filter(function ($p) {
            return $p->inventario && (float) $p->inventario->cantidad <= (float) $p->inventario->stock_minimo;
        })->values();

        $ventasValidas = $ventas->where('estado', '!=', 'cancelada');

        $stats = [
            'usuarios'    => $usuarios->count(),
            'vendedores'  => $usuarios->where('id_rol', 2)->where('estado', 'activo')->count(),
            'clientes'    => $usuarios->where('id_rol', 3)->count(),
            'locales'     => $locales->count(),
            'productos'   => $productos->count(),
            'ventas'      => $ventas->count(),
            'ingresos'    => (float) $ventasValidas->sum('total'),
            'stock_bajo'  => $alertas->count(),
        ];

        $ventasPorEstado = $ventas->groupBy('estado')->map->count();

        $topLocales = $ventasValidas
            ->groupBy('local_nombre')
            ->map(fn ($g) => (float) $g->sum('total'))
            ->sortDesc()
            ->take(5);

        return view('admin', compact(
            'usuarios',
            'roles',
            'plazas',
            'locales',
            'vendedores',
            'categorias',
            'productos',
            'ventas',
            'detalles',
            'calProductos',
            'calLocales',
            'alertas',
            'stats',
            'ventasPorEstado',
            'topLocales'
        ));
    }

    public function storeUsuario(Request $request)
    {
        $datos = $request->validate([
            'nombres'   => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'correo'    => ['required', 'email', 'max:120', 'unique:usuario,correo'],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'id_rol'    => ['required', 'integer', 'exists:rol,id_rol'],
            'password'  => ['required', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        User::create([
            'nombres'         => $datos['nombres'],
            'apellidos'       => $datos['apellidos'],
            'correo'          => $datos['correo'],
            'telefono'        => $datos['telefono'] ?? null,
            'id_rol'          => $datos['id_rol'],
            'contrasena_hash' => Hash::make($datos['password']),
            'estado'          => 'activo',
        ]);

        return back()->with('ok', 'Usuario registrado correctamente.');
    }

    public function updateUsuario(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $datos = $request->validate([
            'nombres'   => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'correo'    => ['required', 'email', 'max:120', Rule::unique('usuario', 'correo')->ignore($usuario->id_usuario, 'id_usuario')],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'id_rol'    => ['required', 'integer', 'exists:rol,id_rol'],
        ]);

        if ($usuario->id_usuario === Auth::user()->id_usuario && (int) $datos['id_rol'] !== 1) {
            return back()->withErrors(['admin' => 'No puedes quitarte a ti mismo el rol de administrador.']);
        }

        $usuario->update([
            'nombres'   => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'correo'    => $datos['correo'],
            'telefono'  => $datos['telefono'] ?? null,
            'id_rol'    => $datos['id_rol'],
        ]);

        return back()->with('ok', 'Usuario actualizado correctamente.');
    }

    public function passwordUsuario(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $datos = $request->validate([
            'password' => ['required', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $usuario->contrasena_hash = Hash::make($datos['password']);
        $usuario->save();

        return back()->with('ok', 'Contraseña restablecida para ' . $usuario->nombres . '.');
    }

    public function estadoUsuario($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id_usuario === Auth::user()->id_usuario) {
            return back()->withErrors(['admin' => 'No puedes desactivar tu propia cuenta.']);
        }

        $usuario->estado = $usuario->estado === 'activo' ? 'inactivo' : 'activo';
        $usuario->save();

        return back()->with('ok', 'Estado actualizado para ' . $usuario->nombres . '.');
    }

    public function destroyUsuario($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id_usuario === Auth::user()->id_usuario) {
            return back()->withErrors(['admin' => 'No puedes eliminar tu propia cuenta.']);
        }

        try {
            $usuario->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['admin' => 'No se puede eliminar el usuario porque tiene registros asociados. Desactívalo en su lugar.']);
        }

        return back()->with('ok', 'Usuario eliminado correctamente.');
    }

    public function storePlaza(Request $request)
    {
        $datos = $request->validate([
            'nombre'    => ['required', 'string', 'max:100', 'unique:plaza,nombre'],
            'localidad' => ['required', 'string', 'max:60'],
            'ciudad'    => ['required', 'string', 'max:60'],
        ]);

        DB::table('plaza')->insert($datos);

        return back()->with('ok', 'Plaza creada correctamente.');
    }

    public function updatePlaza(Request $request, $id)
    {
        $datos = $request->validate([
            'nombre'    => ['required', 'string', 'max:100', Rule::unique('plaza', 'nombre')->ignore($id, 'id_plaza')],
            'localidad' => ['required', 'string', 'max:60'],
            'ciudad'    => ['required', 'string', 'max:60'],
        ]);

        DB::table('plaza')->where('id_plaza', $id)->update($datos);

        return back()->with('ok', 'Plaza actualizada correctamente.');
    }

    public function destroyPlaza($id)
    {
        try {
            DB::table('plaza')->where('id_plaza', $id)->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['admin' => 'No se puede eliminar la plaza porque tiene locales asociados.']);
        }

        return back()->with('ok', 'Plaza eliminada correctamente.');
    }

    public function storeLocal(Request $request)
    {
        $datos = $request->validate([
            'nombre'        => ['required', 'string', 'max:100'],
            'numero_puesto' => ['nullable', 'string', 'max:30'],
            'descripcion'   => ['nullable', 'string', 'max:255'],
            'id_plaza'      => ['required', 'integer'],
            'id_usuario'    => ['nullable', 'integer'],
        ]);

        LocalComercial::create([
            'nombre'        => $datos['nombre'],
            'numero_puesto' => $datos['numero_puesto'] ?? null,
            'descripcion'   => $datos['descripcion'] ?? null,
            'id_plaza'      => $datos['id_plaza'],
            'id_usuario'    => $datos['id_usuario'] ?: null,
            'activo'        => 1,
        ]);

        return back()->with('ok', 'Local creado correctamente.');
    }

    public function updateLocal(Request $request, $id)
    {
        $local = LocalComercial::findOrFail($id);

        $datos = $request->validate([
            'nombre'        => ['required', 'string', 'max:100'],
            'numero_puesto' => ['nullable', 'string', 'max:30'],
            'descripcion'   => ['nullable', 'string', 'max:255'],
            'id_plaza'      => ['required', 'integer'],
            'id_usuario'    => ['nullable', 'integer'],
        ]);

        $local->update([
            'nombre'        => $datos['nombre'],
            'numero_puesto' => $datos['numero_puesto'] ?? null,
            'descripcion'   => $datos['descripcion'] ?? null,
            'id_plaza'      => $datos['id_plaza'],
            'id_usuario'    => $datos['id_usuario'] ?: null,
        ]);

        return back()->with('ok', 'Local actualizado correctamente.');
    }

    public function estadoLocal($id)
    {
        $local = LocalComercial::findOrFail($id);
        $local->activo = $local->activo ? 0 : 1;
        $local->save();

        return back()->with('ok', 'Estado del local ' . $local->nombre . ' actualizado.');
    }

    public function destroyLocal($id)
    {
        $local = LocalComercial::findOrFail($id);

        try {
            $local->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['admin' => 'No se puede eliminar el local porque tiene productos o ventas asociados. Desactívalo en su lugar.']);
        }

        return back()->with('ok', 'Local eliminado correctamente.');
    }

    public function storeCategoria(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:50', 'unique:categoria,nombre'],
        ]);

        Categoria::create($datos);

        return back()->with('ok', 'Categoría creada correctamente.');
    }

    public function updateCategoria(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:50', Rule::unique('categoria', 'nombre')->ignore($categoria->id_categoria, 'id_categoria')],
        ]);

        $categoria->update($datos);

        return back()->with('ok', 'Categoría actualizada correctamente.');
    }

    public function destroyCategoria($id)
    {
        $categoria = Categoria::findOrFail($id);

        try {
            $categoria->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['admin' => 'No se puede eliminar la categoría porque tiene productos asociados.']);
        }

        return back()->with('ok', 'Categoría eliminada correctamente.');
    }

    public function updateProducto(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'nombre'        => ['required', 'string', 'max:100'],
            'descripcion'   => ['nullable', 'string', 'max:255'],
            'unidad_medida' => ['required', 'string', 'max:20'],
            'precio'        => ['required', 'numeric', 'min:0'],
            'id_categoria'  => ['required', 'integer', 'exists:categoria,id_categoria'],
            'id_local'      => ['required', 'integer', 'exists:local_comercial,id_local'],
        ]);

        $producto->update($datos);

        return back()->with('ok', 'Producto actualizado correctamente.');
    }

    public function estadoProducto($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->activo = $producto->activo ? 0 : 1;
        $producto->save();

        return back()->with('ok', 'Estado del producto ' . $producto->nombre . ' actualizado.');
    }

    public function destroyProducto($id)
    {
        $producto = Producto::findOrFail($id);

        try {
            DB::transaction(function () use ($producto) {
                Inventario::where('id_producto', $producto->id_producto)->delete();
                $producto->delete();
            });
        } catch (QueryException $e) {
            return back()->withErrors(['admin' => 'No se puede eliminar el producto porque tiene ventas o calificaciones asociadas. Desactívalo en su lugar.']);
        }

        return back()->with('ok', 'Producto eliminado correctamente.');
    }

    public function updateInventario(Request $request, $idProducto)
    {
        Producto::findOrFail($idProducto);

        $datos = $request->validate([
            'cantidad'     => ['required', 'numeric', 'min:0'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
        ]);

        Inventario::updateOrCreate(
            ['id_producto' => $idProducto],
            [
                'cantidad'            => $datos['cantidad'],
                'stock_minimo'        => $datos['stock_minimo'],
                'fecha_actualizacion' => now(),
            ]
        );

        return back()->with('ok', 'Inventario actualizado correctamente.');
    }

    public function estadoVenta(Request $request, $id)
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(['registrada', 'lista', 'entregada', 'cancelada'])],
        ]);

        $venta = DB::table('venta')->where('id_venta', $id)->first();

        if (!$venta) {
            abort(404);
        }

        if ($venta->estado === 'cancelada') {
            return back()->withErrors(['admin' => 'Una venta cancelada no puede cambiar de estado.']);
        }

        DB::transaction(function () use ($id, $datos) {
            if ($datos['estado'] === 'cancelada') {
                $items = DB::table('detalle_venta')->where('id_venta', $id)->get();

                foreach ($items as $item) {
                    DB::table('inventario')
                        ->where('id_producto', $item->id_producto)
                        ->increment('cantidad', $item->cantidad);
                }
            }

            DB::table('venta')->where('id_venta', $id)->update(['estado' => $datos['estado']]);
        });

        return back()->with('ok', 'Venta #' . $id . ' actualizada a ' . $datos['estado'] . '.');
    }

    public function exportVentas()
    {
        $filas = DB::table('venta')
            ->join('usuario', 'venta.id_cliente', '=', 'usuario.id_usuario')
            ->join('local_comercial', 'venta.id_local', '=', 'local_comercial.id_local')
            ->select(
                'venta.id_venta',
                'venta.fecha',
                DB::raw("CONCAT(usuario.nombres, ' ', usuario.apellidos) as cliente"),
                'local_comercial.nombre as local',
                'venta.total',
                'venta.estado'
            )
            ->orderByDesc('venta.id_venta')
            ->get();

        return response()->streamDownload(function () use ($filas) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, ['ID', 'Fecha', 'Cliente', 'Local', 'Total', 'Estado'], ';');

            foreach ($filas as $fila) {
                fputcsv($salida, [$fila->id_venta, $fila->fecha, $fila->cliente, $fila->local, $fila->total, $fila->estado], ';');
            }

            fclose($salida);
        }, 'ventas_feriapp_' . now()->format('Ymd_His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroyCalificacionProducto($id)
    {
        DB::table('calificacion_producto')->where('id_calificacion', $id)->delete();

        return back()->with('ok', 'Reseña de producto eliminada.');
    }

    public function destroyCalificacionLocal($id)
    {
        DB::table('calificacion_local')->where('id_calificacion', $id)->delete();

        return back()->with('ok', 'Reseña de local eliminada.');
    }
}