<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use App\Models\LocalComercial;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function index()
    {
        $usuarios   = User::with('rol')->orderBy('id_usuario', 'desc')->get();
        $roles      = Rol::all();
        $locales    = LocalComercial::with('vendedor')->get();
        $plazas     = DB::table('plaza')->get();
        $vendedores = User::where('id_rol', 2)->where('estado', 'activo')->get();
        $productos  = Producto::with(['categoria', 'local', 'inventario'])->get();

        return view('admin.dashboard', compact(
            'usuarios',
            'roles',
            'locales',
            'plazas',
            'vendedores',
            'productos'
        ));
    }

    public function storeUsuario(Request $request)
    {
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

    public function cambiarRol(Request $request, $id)
    {
        $request->validate(['id_rol' => ['required', 'integer']]);
        $usuario = User::findOrFail($id);
        $usuario->id_rol = $request->id_rol;
        $usuario->save();

        return back()->with('ok', 'Rol actualizado para ' . $usuario->nombres . '.');
    }

    public function toggleEstado($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->estado = ($usuario->estado === 'activo') ? 'inactivo' : 'activo';
        $usuario->save();

        return back()->with('ok', 'Estado actualizado para ' . $usuario->nombres . '.');
    }

    public function storeLocal(Request $request)
    {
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

    public function asignarVendedor(Request $request, $idLocal)
    {
        $local = LocalComercial::findOrFail($idLocal);
        $local->id_usuario = $request->id_usuario ?: null;
        $local->save();

        return back()->with('ok', 'Vendedor asignado al local ' . $local->nombre . '.');
    }
}