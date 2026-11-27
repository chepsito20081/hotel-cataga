<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Pago;

class ComprobanteController extends Controller
{
    // ---- Reembolso ----
    public function reembolsoRecepcion(Pago $pago)
    {
        return $this->vistaReembolso($pago);
    }

    public function reembolsoCliente(Pago $pago)
    {
        abort_unless($pago->reserva->idCliente === session('usuario_id'), 403);
        return $this->vistaReembolso($pago);
    }

    private function vistaReembolso(Pago $pago)
    {
        abort_unless($pago->estado === 'Reembolsado', 404);
        $pago->load(['reserva.cliente', 'reserva.habitacion', 'recepcionista']);
        return view('comprobantes.reembolso', compact('pago'));
    }

    // ---- Cargo adicional ----
    public function cargoRecepcion(Cargo $cargo)
    {
        return $this->vistaCargo($cargo);
    }

    public function cargoCliente(Cargo $cargo)
    {
        abort_unless($cargo->reserva->idCliente === session('usuario_id'), 403);
        return $this->vistaCargo($cargo);
    }

    private function vistaCargo(Cargo $cargo)
    {
        abort_unless($cargo->estado === 'Cobrado', 404);
        $cargo->load(['reserva.cliente', 'reserva.habitacion', 'recepcionista']);
        return view('comprobantes.cargo', compact('cargo'));
    }
}
