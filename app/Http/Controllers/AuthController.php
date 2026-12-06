<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use App\Models\LocalComercial;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function mostrarRecuperarPassword()
    {
        return view('auth.recuperar-password');
    }

    public function actualizarPassword(Request $request)
    {
        $datos = $request->validate([
            'correo'   => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'correo.required'    => 'Ingresa tu correo electrónico.',
            'correo.email'       => 'El correo electrónico no es válido.',
            'password.required'  => 'Ingresa tu nueva contraseña.',
            'password.min'       => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario = DB::table('usuario')
            ->where('correo', $datos['correo'])
            ->first();

        if (!$usuario) {
            return back()->withErrors([
                'correo' => 'No encontramos ninguna cuenta registrada con ese correo.',
            ])->onlyInput('correo');
        }

        DB::table('usuario')
            ->where('correo', $datos['correo'])
            ->update([
                'password' => Hash::make($datos['password']),
            ]);

        return redirect('/login')->with('status', 'Contraseña actualizada correctamente. Ya puedes iniciar sesión.');
    }
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'correo'   => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'correo.required'   => 'Ingresa tu correo electrónico.',
            'correo.email'      => 'El correo electrónico no es válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        if (Auth::attempt(['correo' => $credenciales['correo'], 'password' => $credenciales['password']])) {
            $usuario = Auth::user();

            if (($usuario->estado ?? 'activo') !== 'activo') {
                Auth::logout();
                $request->session()->invalidate();
                return back()->withErrors([
                    'correo' => 'Tu usuario está inactivo. Comunícate con el administrador.',
                ])->onlyInput('correo');
            }

            $request->session()->regenerate();

            return match ((int) $usuario->id_rol) {
                1       => redirect()->route('admin.dashboard'),
                2       => redirect()->route('productos.index'),
                default => redirect()->route('catalogo'),
            };
        }

        return back()->withErrors([
            'correo' => 'El correo o la contraseña no coinciden con nuestros registros.',
        ])->onlyInput('correo');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $datos = $request->validate([
            'nombres'   => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'correo'    => ['required', 'email', 'max:120', 'unique:usuario,correo'],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'password'  => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'nombres.required'   => 'Ingresa tus nombres.',
            'apellidos.required' => 'Ingresa tus apellidos.',
            'correo.required'    => 'Ingresa tu correo electrónico.',
            'correo.email'       => 'El formato del correo no es válido.',
            'correo.unique'      => 'Este correo ya está registrado.',
            'password.required'  => 'Crea una contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.mixed'     => 'La contraseña debe incluir al menos una mayúscula y una minúscula.',
            'password.numbers'   => 'La contraseña debe incluir al menos un número.',
            'password.symbols'   => 'La contraseña debe incluir al menos un carácter especial (!@#$%*).',
        ]);

        $usuario = User::create([
            'nombres'         => $datos['nombres'],
            'apellidos'       => $datos['apellidos'],
            'correo'          => $datos['correo'],
            'telefono'        => $datos['telefono'] ?? null,
            'contrasena_hash' => Hash::make($datos['password']),
            'id_rol'          => 3,
            'estado'          => 'activo',
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('catalogo');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }

    public function registrarCompra(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors([
                'correo' => 'Inicia sesión para reservar o comprar productos.',
            ]);
        }

        $datos = $request->validate([
            'id_producto' => ['required', 'integer'],
            'cantidad'    => ['required', 'numeric', 'min:0.5'],
            'metodo_pago' => ['required', 'string'],
            'cupon'       => ['nullable', 'string'],
        ]);

        $producto = Producto::with(['inventario', 'local'])->findOrFail($datos['id_producto']);
        $stockActual = (float) ($producto->inventario->cantidad ?? 0);
        $cantPedida  = (float) $datos['cantidad'];

        if ($cantPedida > $stockActual) {
            return back()->with('error_compra', 'No hay suficiente stock disponible (máximo ' . $stockActual . ' ' . $producto->unidad_medida . ').');
        }

        $subtotalBruto = $cantPedida * (float) $producto->precio;
        $descuento = 0;
        $cuponIngresado = strtoupper(trim($datos['cupon'] ?? ''));

        if ($cuponIngresado === 'FERIA10') {
            $descuento = round($subtotalBruto * 0.10, 2);
        }

        $totalFinal = max(0, $subtotalBruto - $descuento);
        $idVentaCreada = null;

        DB::transaction(function () use ($producto, $cantPedida, $totalFinal, &$idVentaCreada) {
            $idVentaCreada = DB::table('venta')->insertGetId([
                'id_cliente' => Auth::user()->id_usuario,
                'id_local'   => $producto->id_local,
                'fecha'      => now(),
                'total'      => $totalFinal,
                'estado'     => 'registrada',
            ]);

            DB::table('detalle_venta')->insert([
                'id_venta'        => $idVentaCreada,
                'id_producto'     => $producto->id_producto,
                'cantidad'        => $cantPedida,
                'precio_unitario' => $producto->precio,
                'subtotal'        => $totalFinal,
            ]);

            DB::table('inventario')
                ->where('id_producto', $producto->id_producto)
                ->decrement('cantidad', $cantPedida);
        });

        return back()->with('recibo', [
            'id_venta'    => $idVentaCreada,
            'fecha'       => now()->format('d/m/Y h:i A'),
            'cliente'     => Auth::user()->nombres . ' ' . Auth::user()->apellidos,
            'local'       => $producto->local->nombre ?? 'Local #' . $producto->id_local,
            'producto'    => $producto->nombre,
            'cantidad'    => $cantPedida . ' ' . $producto->unidad_medida,
            'precio_unit' => $producto->precio,
            'descuento'   => $descuento,
            'total'       => $totalFinal,
            'metodo_pago' => $datos['metodo_pago'],
        ]);
    }

    // ==================== CASO DE USO: CALIFICAR PRODUCTO Y LOCAL ====================

    public function calificar(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $datos = $request->validate([
            'id_producto' => ['required', 'integer'],
            'id_local'    => ['required', 'integer'],
            'puntaje'     => ['required', 'integer', 'min:1', 'max:5'],
            'comentario'  => ['nullable', 'string', 'max:255'],
        ]);

        $idCliente = Auth::user()->id_usuario;

        // Verificar que el cliente haya comprado ese producto al menos una vez
        $comproProducto = DB::table('detalle_venta')
            ->join('venta', 'detalle_venta.id_venta', '=', 'venta.id_venta')
            ->where('venta.id_cliente', $idCliente)
            ->where('detalle_venta.id_producto', $datos['id_producto'])
            ->exists();

        if (!$comproProducto) {
            return back()->with('error_compra', 'Solo puedes calificar productos que ya hayas comprado.');
        }

        DB::table('calificacion_producto')->insert([
            'id_producto' => $datos['id_producto'],
            'id_cliente'  => $idCliente,
            'puntaje'     => $datos['puntaje'],
            'comentario'  => $datos['comentario'] ?? null,
            'fecha'       => now(),
        ]);

        DB::table('calificacion_local')->insert([
            'id_local'   => $datos['id_local'],
            'id_cliente' => $idCliente,
            'puntaje'    => $datos['puntaje'],
            'comentario' => $datos['comentario'] ?? null,
            'fecha'      => now(),
        ]);

        return back()->with('ok_calificacion', '¡Gracias! Tu calificación y reseña se guardaron correctamente.');
    }

    // ==================== PANEL ADMINISTRADOR ====================

    public function adminDashboard()
    {
        if (!Auth::check() || (int) Auth::user()->id_rol !== 1) {
            abort(403, 'Acceso exclusivo para administradores.');
        }

        $usuarios   = User::with('rol')->orderBy('id_usuario', 'desc')->get();
        $roles      = Rol::all();
        $locales    = LocalComercial::with('vendedor')->get();
        $plazas     = DB::table('plaza')->get();
        $vendedores = User::where('id_rol', 2)->where('estado', 'activo')->get();
        $productos  = Producto::with(['categoria', 'local', 'inventario'])->get();

        $ventas = DB::table('venta')
            ->join('usuario', 'venta.id_cliente', '=', 'usuario.id_usuario')
            ->join('local_comercial', 'venta.id_local', '=', 'local_comercial.id_local')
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

        $calificacionesProd = DB::table('calificacion_producto')
            ->join('producto', 'calificacion_producto.id_producto', '=', 'producto.id_producto')
            ->join('usuario', 'calificacion_producto.id_cliente', '=', 'usuario.id_usuario')
            ->select(
                'calificacion_producto.*',
                'producto.nombre as producto_nombre',
                'usuario.nombres as cliente_nombre'
            )
            ->orderByDesc('calificacion_producto.id_calificacion')
            ->get();

        return view('admin_dashboard', compact(
            'usuarios',
            'roles',
            'locales',
            'plazas',
            'vendedores',
            'productos',
            'ventas',
            'calificacionesProd'
        ));
    }

    public function adminStoreUsuario(Request $request)
    {
        if (!Auth::check() || (int) Auth::user()->id_rol !== 1) {
            abort(403);
        }

        $datos = $request->validate([
            'nombres'   => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'correo'    => ['required', 'email', 'max:120', 'unique:usuario,correo'],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'id_rol'    => ['required', 'integer'],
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

    public function adminCambiarRol(Request $request, $id)
    {
        if (!Auth::check() || (int) Auth::user()->id_rol !== 1) {
            abort(403);
        }

        $request->validate(['id_rol' => ['required', 'integer']]);
        $usuario = User::findOrFail($id);
        $usuario->id_rol = $request->id_rol;
        $usuario->save();

        return back()->with('ok', 'Rol actualizado para ' . $usuario->nombres . '.');
    }

    public function adminToggleEstado($id)
    {
        if (!Auth::check() || (int) Auth::user()->id_rol !== 1) {
            abort(403);
        }

        $usuario = User::findOrFail($id);
        $usuario->estado = ($usuario->estado === 'activo') ? 'inactivo' : 'activo';
        $usuario->save();

        return back()->with('ok', 'Estado actualizado para ' . $usuario->nombres . '.');
    }

    public function adminStoreLocal(Request $request)
    {
        if (!Auth::check() || (int) Auth::user()->id_rol !== 1) {
            abort(403);
        }

        $datos = $request->validate([
            'nombre'        => ['required', 'string', 'max:100'],
            'numero_puesto' => ['nullable', 'string', 'max:30'],
            'id_plaza'      => ['required', 'integer'],
            'id_usuario'    => ['nullable', 'integer'],
        ]);

        LocalComercial::create([
            'nombre'        => $datos['nombre'],
            'numero_puesto' => $datos['numero_puesto'] ?? null,
            'id_plaza'      => $datos['id_plaza'],
            'id_usuario'    => $datos['id_usuario'] ?: null,
            'activo'        => 1,
        ]);

        return back()->with('ok', 'Local creado correctamente.');
    }

    public function adminAsignarVendedor(Request $request, $idLocal)
    {
        if (!Auth::check() || (int) Auth::user()->id_rol !== 1) {
            abort(403);
        }

        $local = LocalComercial::findOrFail($idLocal);
        $local->id_usuario = $request->id_usuario ?: null;
        $local->save();

        return back()->with('ok', 'Vendedor asignado al local ' . $local->nombre . '.');
    }
}