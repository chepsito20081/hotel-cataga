<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Habitacion;
use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RecepcionController extends Controller
{
    private const MEDIOS_REEMBOLSO = 'Yape,Transferencia BCP,Efectivo,Otro';
    private const MEDIOS_COBRO = 'Efectivo,Yape,Transferencia BCP,Otro';

    private function pagos()
    {
        Reserva::liberarVencidas();
        return Pago::with(['reserva.cliente', 'reserva.habitacion'])->orderByDesc('fechaGeneracion')->get();
    }

    public function panel()
    {
        return view('recepcion.panel', [
            'pagos' => $this->pagos(),
            'habitaciones' => Habitacion::orderBy('numero')->get(),
        ]);
    }

    // Se refresca cada 5 s con fetch(): devuelve las tarjetas y las filas ya armadas
    public function tabla()
    {
        $pagos = $this->pagos();
        return response()->json([
            'stats' => view('recepcion._stats', compact('pagos'))->render(),
            'filas' => view('recepcion._tabla', compact('pagos'))->render(),
        ]);
    }

    public function habitaciones()
    {
        Reserva::liberarVencidas();
        $habitaciones = Habitacion::orderBy('numero')->get();
        return view('recepcion.habitaciones', compact('habitaciones'));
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
                $pago->reserva->liberarHabitacion();
            });
        }
        return back();
    }

    // El cliente pidió cancelar (llamada o en persona)
    public function cancelar(Reserva $reserva)
    {
        if (!$reserva->es_activa) {
            return back()->withErrors(['reserva' => 'Esa reserva ya no está activa.']);
        }

        $reserva->cancelar();
        $pago = $reserva->pagos()->latest('idPago')->first();
        $msg = 'Reserva ' . $reserva->codigo . ' cancelada.';
        if ($pago && $pago->estado === 'Reembolso pendiente') {
            $msg .= ' El pago quedó como reembolso pendiente.';
        }
        return back()->with('ok', $msg);
    }

    // El cliente pidió cambiar el día: misma habitación y mismas noches
    public function reprogramar(Request $request, Reserva $reserva)
    {
        $request->validate(
            ['fechaCheckIn' => ['required', 'date', 'after_or_equal:today']],
            ['fechaCheckIn.after_or_equal' => 'La nueva fecha de entrada no puede ser anterior a hoy.']
        );

        if (!$reserva->es_activa) {
            return back()->withErrors(['reserva' => 'Esa reserva ya no está activa.']);
        }
        if ($error = $reserva->reprogramar($request->input('fechaCheckIn'))) {
            return back()->withErrors(['reserva' => $error]);
        }

        $reserva->refresh();
        return back()->with('ok', 'Reserva ' . $reserva->codigo . ' movida al ' . $reserva->fechaCheckIn->format('d/m/Y') . ' - ' . $reserva->fechaCheckOut->format('d/m/Y') . '.');
    }

    // Ya se le devolvió el dinero al cliente: queda registrado y se genera el comprobante de reembolso
    public function reembolsar(Request $request, Pago $pago)
    {
        $data = $request->validate([
            'medioReembolso' => 'required|in:' . self::MEDIOS_REEMBOLSO,
            'refReembolso'   => 'nullable|string|max:50',
        ]);

        if ($pago->estado !== 'Reembolso pendiente') {
            return back();
        }

        $pago->update([
            'estado'          => 'Reembolsado',
            'fechaReembolso'  => now(),
            'medioReembolso'  => $data['medioReembolso'],
            'refReembolso'    => $data['refReembolso'] ?? null,
            'idRecepcionista' => session('usuario_id'),
        ]);
        return back()->with('ok', 'Reembolso registrado para ' . $pago->reserva->codigo . '. Ya puedes ver su comprobante.');
    }

    // ---------- Cargos por inconvenientes en la habitación ----------
    public function cargos()
    {
        $cargos = Cargo::with(['reserva.cliente', 'reserva.habitacion'])->orderByDesc('idCargo')->get();
        $reservas = Reserva::with(['cliente', 'habitacion'])->whereIn('estado', ['Confirmada', 'Finalizada'])->orderByDesc('idReserva')->get();
        $habitaciones = Habitacion::orderBy('numero')->get();
        return view('recepcion.cargos', compact('cargos', 'reservas', 'habitaciones'));
    }

    public function crearCargo(Request $request, Reserva $reserva)
    {
        $data = $request->validate([
            'concepto' => 'required|string|max:150',
            'monto'    => 'required|numeric|min:1|max:99999',
        ], [
            'monto.min' => 'El monto debe ser de al menos S/ 1.00.',
        ]);

        if (!in_array($reserva->estado, ['Confirmada', 'Finalizada'], true)) {
            return back()->withErrors(['reserva' => 'Solo se pueden cobrar cargos a reservas confirmadas o finalizadas.']);
        }

        $cargo = Cargo::create([
            'idReserva'       => $reserva->idReserva,
            'concepto'        => $data['concepto'],
            'monto'           => $data['monto'],
            'estado'          => 'Por cobrar',
            'fechaRegistro'   => now(),
            'idRecepcionista' => session('usuario_id'),
        ]);
        return back()->with('ok', 'Cargo ' . $cargo->codigo . ' de S/ ' . number_format($cargo->monto, 2) . ' registrado a ' . $reserva->cliente->nombre . '.');
    }

    public function cobrarCargo(Request $request, Cargo $cargo)
    {
        $data = $request->validate([
            'medioPago' => 'required|in:' . self::MEDIOS_COBRO,
            'refPago'   => 'nullable|string|max:50',
        ]);

        if ($cargo->estado !== 'Por cobrar') {
            return back();
        }

        $cargo->update([
            'estado'          => 'Cobrado',
            'fechaPago'       => now(),
            'medioPago'       => $data['medioPago'],
            'refPago'         => $data['refPago'] ?? null,
            'idRecepcionista' => session('usuario_id'),
        ]);
        return back()->with('ok', 'Cargo ' . $cargo->codigo . ' cobrado. Ya puedes ver su comprobante.');
    }

    public function anularCargo(Cargo $cargo)
    {
        if ($cargo->estado === 'Por cobrar') {
            $cargo->update(['estado' => 'Anulado']);
            return back()->with('ok', 'Cargo ' . $cargo->codigo . ' anulado.');
        }
        return back();
    }

    public function verComprobante(Pago $pago)
    {
        abort_unless($pago->comprobante && Storage::exists($pago->comprobante), 404);
        return response()->file(Storage::path($pago->comprobante));
    }
}
