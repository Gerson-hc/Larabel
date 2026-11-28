<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo'   => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('correo', $request->correo)->first();

        if (!$user || !Hash::check($request->password, $user->contrasena_hash)) {
            return back()->withErrors(['correo' => 'Credenciales incorrectas.'])->withInput();
        }

        if ($user->estado !== 'activo') {
            return back()->withErrors(['correo' => 'Tu cuenta se encuentra inactiva.'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('productos.index')->with('success', 'Bienvenido a FeriApp, ' . $user->nombres);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nombres'   => 'required|string|max:80',
            'apellidos' => 'required|string|max:80',
            'correo'    => 'required|email|max:120|unique:usuario,correo',
            'telefono'  => 'nullable|string|max:20',
            'password'  => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'id_rol'          => 3,
            'nombres'         => $request->nombres,
            'apellidos'       => $request->apellidos,
            'correo'          => $request->correo,
            'contrasena_hash' => Hash::make($request->password),
            'telefono'        => $request->telefono,
            'estado'          => 'activo',
        ]);

        Auth::login($user);

        return redirect()->route('productos.index')->with('success', 'Cuenta creada exitosamente.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
