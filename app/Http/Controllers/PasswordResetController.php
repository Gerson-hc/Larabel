<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class PasswordResetController extends Controller
{
    public function forgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $datos = $request->validate([
            'correo' => ['required', 'email', 'max:120'],
        ], [
            'correo.required' => 'Ingresa tu correo electrónico registrado.',
            'correo.email'    => 'El formato del correo no es válido.',
        ]);

        $usuario = User::where('correo', $datos['correo'])
            ->where('estado', 'activo')
            ->first();

        if ($usuario) {
            $token = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $usuario->correo],
                [
                    'token'      => Hash::make($token),
                    'created_at' => Carbon::now(),
                ]
            );

            $url = route('password.reset', [
                'token'  => $token,
                'correo' => $usuario->correo,
            ]);

            Mail::send('emails.recuperar-contrasena', [
                'usuario' => $usuario,
                'url'     => $url,
            ], function ($mensaje) use ($usuario) {
                $mensaje->to($usuario->correo)
                    ->subject('Restablecer contraseña - FeriApp');
            });
        }

        return back()->with('ok', 'Si el correo está registrado y activo, recibirás un enlace para restablecer tu contraseña.');
    }

    public function resetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token'  => $token,
            'correo' => $request->query('correo', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $datos = $request->validate([
            'token'    => ['required', 'string'],
            'correo'   => ['required', 'email', 'max:120'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ], [
            'correo.required'    => 'El correo electrónico es obligatorio.',
            'password.required'  => 'Debes ingresar una nueva contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $registro = DB::table('password_reset_tokens')
            ->where('email', $datos['correo'])
            ->first();

        if (!$registro || !Hash::check($datos['token'], $registro->token)) {
            return back()
                ->withInput(['correo' => $datos['correo']])
                ->withErrors(['correo' => 'El enlace de recuperación no es válido o ya fue utilizado.']);
        }

        if (Carbon::parse($registro->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $datos['correo'])->delete();

            return back()
                ->withInput(['correo' => $datos['correo']])
                ->withErrors(['correo' => 'El enlace ha expirado. Solicita uno nuevo.']);
        }

        $usuario = User::where('correo', $datos['correo'])
            ->where('estado', 'activo')
            ->first();

        if (!$usuario) {
            return back()->withErrors(['correo' => 'No se encontró una cuenta activa con ese correo.']);
        }

        $usuario->contrasena_hash = Hash::make($datos['password']);
        $usuario->save();

        DB::table('password_reset_tokens')->where('email', $datos['correo'])->delete();

        $destino = Route::has('login') ? route('login') : url('/login');

        return redirect($destino)->with('ok', 'Contraseña actualizada correctamente. Ya puedes iniciar sesión.');
    }
}