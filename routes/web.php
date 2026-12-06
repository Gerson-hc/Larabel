<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VendedorController;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\LocalComercial;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/catalogo', function () {
    $productos = Producto::with(['categoria', 'local', 'inventario'])
        ->where('activo', 1)
        ->get();
    $categorias = Categoria::all();

    $plazasMap = DB::table('plaza')->pluck('nombre', 'id_plaza');
    $califLocales = DB::table('calificacion_local')
        ->join('usuario', 'calificacion_local.id_cliente', '=', 'usuario.id_usuario')
        ->select(
            'calificacion_local.*',
            'usuario.nombres as cliente_nombre'
        )
        ->orderByDesc('calificacion_local.id_calificacion')
        ->get()
        ->groupBy('id_local');

    $prodsPorLocal = $productos->groupBy('id_local');

    $locales = LocalComercial::with('vendedor')
        ->get()
        ->map(function ($loc) use ($plazasMap, $califLocales, $prodsPorLocal) {
            $resenas = $califLocales->get($loc->id_local, collect());
            $promedio = $resenas->count() > 0 ? round($resenas->avg('puntaje'), 1) : null;
            $items = $prodsPorLocal->get($loc->id_local, collect())->map(function ($prod) {
                return [
                    'id_producto' => $prod->id_producto,
                    'nombre'      => $prod->nombre,
                    'precio'      => (float) $prod->precio,
                    'unidad'      => $prod->unidad_medida,
                    'stock'       => (float) ($prod->inventario->cantidad ?? 0),
                ];
            })->values();

            $loc->plaza_nombre = $plazasMap[$loc->id_plaza] ?? ('Plaza #' . ($loc->id_plaza ?? 1));
            $loc->vendedor_nombre = $loc->vendedor
                ? trim($loc->vendedor->nombres . ' ' . $loc->vendedor->apellidos)
                : 'Por asignar';
            $loc->promedio_calif = $promedio;
            $loc->total_resenas = $resenas->count();
            $loc->resenas_lista = $resenas->take(5)->map(function ($r) {
                return [
                    'cliente'    => $r->cliente_nombre,
                    'puntaje'    => (int) $r->puntaje,
                    'comentario' => $r->comentario,
                ];
            })->values();
            $loc->productos_lista = $items;
            $loc->total_productos = $items->count();

            return $loc;
        });

    $misCompras = collect();
    $ventasLocal = collect();
    $calificacionesLocal = collect();

    if (Auth::check()) {
        $user = Auth::user();

        $misCompras = DB::table('venta')
            ->join('detalle_venta', 'venta.id_venta', '=', 'detalle_venta.id_venta')
            ->join('producto', 'detalle_venta.id_producto', '=', 'producto.id_producto')
            ->join('local_comercial', 'venta.id_local', '=', 'local_comercial.id_local')
            ->where('venta.id_cliente', $user->id_usuario)
            ->select(
                'venta.id_venta',
                'venta.fecha',
                'venta.total',
                'venta.estado',
                'producto.id_producto',
                'producto.id_local',
                'producto.nombre as producto_nombre',
                'producto.unidad_medida',
                'detalle_venta.cantidad',
                'local_comercial.nombre as local_nombre'
            )
            ->orderByDesc('venta.id_venta')
            ->get();

        if ((int) $user->id_rol === 2) {
            $localIds = DB::table('local_comercial')
                ->where('id_productor', $user->id_usuario)
                ->pluck('id_local');

            $ventasLocal = DB::table('venta')
                ->join('usuario', 'venta.id_cliente', '=', 'usuario.id_usuario')
                ->join('local_comercial', 'venta.id_local', '=', 'local_comercial.id_local')
                ->when($localIds->isNotEmpty(), fn($q) => $q->whereIn('venta.id_local', $localIds))
                ->select(
                    'venta.id_venta',
                    'venta.fecha',
                    'venta.total',
                    'venta.estado',
                    'usuario.nombres as cliente_nombre',
                    'local_comercial.nombre as local_nombre'
                )
                ->orderByDesc('venta.id_venta')
                ->get();

            $calificacionesLocal = DB::table('calificacion_local')
                ->join('usuario', 'calificacion_local.id_cliente', '=', 'usuario.id_usuario')
                ->join('local_comercial', 'calificacion_local.id_local', '=', 'local_comercial.id_local')
                ->when($localIds->isNotEmpty(), fn($q) => $q->whereIn('calificacion_local.id_local', $localIds))
                ->select(
                    'calificacion_local.*',
                    'usuario.nombres as cliente_nombre',
                    'local_comercial.nombre as local_nombre'
                )
                ->orderByDesc('calificacion_local.id_calificacion')
                ->get();
        }
    }

    return view('catalogo', compact(
        'productos',
        'categorias',
        'locales',
        'misCompras',
        'ventasLocal',
        'calificacionesLocal'
    ));
})->name('catalogo');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::post('/comprar', [AuthController::class, 'registrarCompra'])->name('comprar.store');
    Route::post('/calificar', [AuthController::class, 'calificar'])->name('calificar.store');

    Route::get('/productos/reporte-pdf', [ProductoController::class, 'reportePdf'])->name('productos.pdf');
    Route::resource('productos', ProductoController::class);

    Route::get('/admin', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::post('/admin/usuarios', [AuthController::class, 'adminStoreUsuario'])->name('admin.usuarios.store');
    Route::patch('/admin/usuarios/{id}/rol', [AuthController::class, 'adminCambiarRol'])->name('admin.usuarios.rol');
    Route::patch('/admin/usuarios/{id}/estado', [AuthController::class, 'adminToggleEstado'])->name('admin.usuarios.estado');
    Route::post('/admin/locales', [AuthController::class, 'adminStoreLocal'])->name('admin.locales.store');
    Route::patch('/admin/locales/{id}/vendedor', [AuthController::class, 'adminAsignarVendedor'])->name('admin.locales.vendedor');
});

Route::middleware('auth')->group(function () {
    Route::get('/vendedor/panel', [VendedorController::class, 'panel'])->name('vendedor.panel');
    Route::patch('/vendedor/pedidos/{id}/estado', [VendedorController::class, 'cambiarEstadoPedido'])->name('vendedor.pedidos.estado');
    Route::post('/vendedor/ventas/pos', [VendedorController::class, 'registrarVentaPos'])->name('vendedor.ventas.pos');
    Route::patch('/vendedor/inventario/{idProducto}/stock', [VendedorController::class, 'ajustarStock'])->name('vendedor.inventario.stock');
Route::get('/recuperar-password', [AuthController::class, 'mostrarRecuperarPassword'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/recuperar-password', [AuthController::class, 'actualizarPassword'])
    ->middleware('guest')
    ->name('password.update.custom');
});