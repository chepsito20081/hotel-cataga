<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RecepcionController extends Controller
{
    private function pagos()
    {
        Reserva::liberarVencidas();
        return Pago::with(['reserva.cliente', 'reserva.habitacion'])->orderByDesc('fechaGeneracion')->get();
    }

    public function panel()
    {
        return view('recepcion.panel', ['pagos' => $this->pagos()]);
    }

    // Se refresca cada 5 s con fetch()
    public function tabla()
    {
        return view('recepcion._tabla', ['pagos' => $this->pagos()]);
    }

    public function validar(Pago $pago)
    {
        if ($pago->estado === 'Pendiente de validacion') {
            DB::transaction(function () use ($pago) {
                $pago->update(['estado' => 'Pagado', 'idRecepcionista' => session('usuario_id')]);
                $pago->reserva->update(['estado' => 'Confirmada']);
                $pago->reserva->habitacion->update(['estado' => 'Reservada']);
            });
        }
        return back();
    }

    public function rechazar(Pago $pago)
    {
        if ($pago->estado === 'Pendiente de validacion') {
            DB::transaction(function () use ($pago) {
                $pago->update(['estado' => 'Rechazado', 'idRecepcionista' => session('usuario_id')]);
                $pago->reserva->update(['estado' => 'Rechazada']);
                $pago->reserva->habitacion->update(['estado' => 'Disponible']);
            });
        }
        return back();
    }

    public function verComprobante(Pago $pago)
    {
        abort_unless($pago->comprobante && Storage::exists($pago->comprobante), 404);
        return response()->file(Storage::path($pago->comprobante));
    }
}
