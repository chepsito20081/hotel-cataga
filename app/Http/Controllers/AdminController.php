<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Models\Cliente;
use App\Models\Recepcionista;
use App\Models\Reserva;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function panel()
    {
        $clientes = Cliente::where('activo', true)
            ->withCount(['reservas as activas_count' => fn ($q) => $q->whereIn('estado', Reserva::ACTIVAS)])
            ->orderBy('nombre')->get();
        $recepcionistas = Recepcionista::where('activo', true)->orderBy('nombre')->get();
        $admins = Administrador::orderBy('nombre')->get();

        return view('admin.panel', compact('clientes', 'recepcionistas', 'admins'));
    }

    // Cliente -> Recepcionista (la cuenta de cliente se desactiva, el historial se conserva)
    public function promover(Cliente $cliente)
    {
        if (!$cliente->activo) {
            return back()->withErrors(['rol' => 'Ese cliente ya no está activo.']);
        }
        $activas = $cliente->reservas()->whereIn('estado', Reserva::ACTIVAS)->count();
        if ($activas > 0) {
            return back()->withErrors(['rol' => "{$cliente->nombre} tiene {$activas} reserva(s) activa(s). Cancélalas o espera a que terminen antes de cambiar su rol."]);
        }

        DB::transaction(function () use ($cliente) {
            $rec = Recepcionista::where('correo', $cliente->correo)->orWhere('dni', $cliente->dni)->first();
            if ($rec) {
                $rec->update(['activo' => true]);
            } else {
                Recepcionista::create([
                    'nombre' => $cliente->nombre, 'dni' => $cliente->dni,
                    'correo' => $cliente->correo, 'clave' => $cliente->clave, 'activo' => true,
                ]);
            }
            $cliente->update(['activo' => false]);
        });

        return back()->with('ok', "{$cliente->nombre} ahora es recepcionista. Entra con el mismo correo y clave.");
    }

    // Recepcionista -> Cliente
    public function degradar(Recepcionista $recepcionista)
    {
        if (!$recepcionista->activo) {
            return back()->withErrors(['rol' => 'Ese recepcionista ya no está activo.']);
        }

        DB::transaction(function () use ($recepcionista) {
            $cli = Cliente::where('correo', $recepcionista->correo)->orWhere('dni', $recepcionista->dni)->first();
            if ($cli) {
                $cli->update(['activo' => true]);
            } else {
                Cliente::create([
                    'nombre' => $recepcionista->nombre, 'dni' => $recepcionista->dni,
                    'correo' => $recepcionista->correo, 'clave' => $recepcionista->clave, 'activo' => true,
                ]);
            }
            $recepcionista->update(['activo' => false]);
        });

        return back()->with('ok', "{$recepcionista->nombre} ahora es cliente.");
    }
}
