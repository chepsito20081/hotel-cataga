<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RolMiddleware
{
    // Uso: ->middleware('rol:cliente') o 'rol:recepcionista'  (prueba S-04)
    public function handle(Request $request, Closure $next, string $rol)
    {
        if (!$request->session()->has('usuario_id') || $request->session()->get('rol') !== $rol) {
            return redirect()->route('login');
        }
        return $next($request);
    }
}
