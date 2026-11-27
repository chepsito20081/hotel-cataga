<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Models\Cliente;
use App\Models\Recepcionista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $key = 'login:' . $request->ip();

        // Fuerza bruta (D-003): 5 intentos, bloqueo de 15 minutos
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $min = ceil(RateLimiter::availableIn($key) / 60);
            return back()->withErrors(['login' => "Demasiados intentos. Intenta de nuevo en {$min} min."]);
        }

        $data = $request->validate(['correo' => 'required|string', 'clave' => 'required|string']);

        // Se busca el correo en cada perfil: administrador, recepcionista y cliente
        $cuentas = [
            [Administrador::class, 'administrador', 'admin.panel'],
            [Recepcionista::class, 'recepcionista', 'recepcion.panel'],
            [Cliente::class, 'cliente', 'cliente.buscar'],
        ];

        foreach ($cuentas as [$modelo, $rol, $ruta]) {
            $consulta = $modelo::where('correo', $data['correo']);
            if ($rol !== 'administrador') {
                $consulta->where('activo', true); // una cuenta desactivada (cambio de rol) no inicia sesión
            }
            $usuario = $consulta->first();

            if ($usuario && Hash::check($data['clave'], $usuario->clave)) {
                RateLimiter::clear($key);
                $request->session()->regenerate();
                $request->session()->put([
                    'usuario_id' => $usuario->getKey(),
                    'rol'        => $rol,
                    'nombre'     => $usuario->nombre,
                ]);
                return redirect()->route($ruta);
            }
        }

        RateLimiter::hit($key, 15 * 60);
        return back()->withErrors(['login' => 'Credenciales inválidas'])->onlyInput('correo');
    }

    public function formRegistro()
    {
        return view('auth.registro');
    }

    public function registro(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'dni'    => 'required|digits_between:8,12|unique:cliente,dni',
            'correo' => 'required|email|max:100|unique:cliente,correo',
            'clave'  => 'required|string|min:6',
        ]);
        $data['clave'] = Hash::make($data['clave']);
        Cliente::create($data);

        return redirect()->route('login')->with('ok', 'Cuenta creada. Ya puedes iniciar sesión.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
