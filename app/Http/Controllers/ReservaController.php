<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReservaController extends Controller
{
    private const MENSAJES = [
        'fechaCheckIn.after_or_equal' => 'La fecha de entrada no puede ser anterior a hoy.',
        'fechaCheckOut.after'         => 'La fecha de salida debe ser posterior a la de entrada',
    ];

    private function reglas(): array
    {
        return [
            'fechaCheckIn'  => ['required', 'date', 'after_or_equal:today'],
            'fechaCheckOut' => ['required', 'date', 'after:fechaCheckIn'], // noches >= 1 (D-001)
        ];
    }

    public function buscar()
    {
        return view('cliente.buscar', ['habitaciones' => Habitacion::orderBy('precioNoche')->get()]);
    }

    public function buscarPost(Request $request)
    {
        $data = $request->validate($this->reglas(), self::MENSAJES);
        return redirect()->route('cliente.catalogo', ['in' => $data['fechaCheckIn'], 'out' => $data['fechaCheckOut']]);
    }

    public function catalogo(Request $request)
    {
        Reserva::liberarVencidas();

        $v = Validator::make(
            ['fechaCheckIn' => $request->query('in'), 'fechaCheckOut' => $request->query('out')],
            $this->reglas(), self::MENSAJES
        );
        if ($v->fails()) {
            return redirect()->route('cliente.buscar')->withErrors($v);
        }

        $in = $request->query('in');
        $out = $request->query('out');
        $noches = Carbon::parse($in)->diffInDays(Carbon::parse($out));

        return view('cliente.catalogo', [
            'in' => $in, 'out' => $out, 'noches' => $noches,
            'habitaciones' => Habitacion::disponibles($in, $out),
        ]);
    }

    public function reservar(Request $request)
    {
        $data = $request->validate($this->reglas() + ['idHabitacion' => 'required|integer'], self::MENSAJES);

        $reserva = DB::transaction(function () use ($data) {
            $hab = Habitacion::lockForUpdate()->find($data['idHabitacion']);
            if (!$hab || !Habitacion::disponibles($data['fechaCheckIn'], $data['fechaCheckOut'])->contains('idHabitacion', $hab->idHabitacion)) {
                return null;
            }
            $noches = Carbon::parse($data['fechaCheckIn'])->diffInDays(Carbon::parse($data['fechaCheckOut']));

            $reserva = Reserva::create([
                'fechaCheckIn'  => $data['fechaCheckIn'],
                'fechaCheckOut' => $data['fechaCheckOut'],
                'noches'        => $noches,
                'montoTotal'    => $noches * $hab->precioNoche,
                'estado'        => 'Temporal',
                'fechaCreacion' => now(),
                'idCliente'     => session('usuario_id'),
                'idHabitacion'  => $hab->idHabitacion,
            ]);
            $hab->update(['estado' => 'Bloqueada']);
            return $reserva;
        });

        if (!$reserva) {
            return redirect()->route('cliente.catalogo', ['in' => $data['fechaCheckIn'], 'out' => $data['fechaCheckOut']])
                ->withErrors(['reserva' => 'La habitación ya no está disponible para esas fechas.']);
        }
        return redirect()->route('cliente.pago', $reserva);
    }

    public function misReservas()
    {
        Reserva::liberarVencidas();
        $reservas = Reserva::with(['habitacion', 'pagos', 'cargos'])->where('idCliente', session('usuario_id'))->orderByDesc('idReserva')->get();
        return view('cliente.mis_reservas', compact('reservas'));
    }

    // El cliente cancela su propia reserva
    public function cancelar(Reserva $reserva)
    {
        abort_unless($reserva->idCliente === session('usuario_id'), 403);

        if (!$reserva->es_activa) {
            return back()->withErrors(['reserva' => 'Esta reserva ya no se puede cancelar.']);
        }
        if (!$reserva->puedeModificarCliente()) {
            return back()->withErrors(['reserva' => 'El plazo de cancelación terminó. Comunícate con recepción al 967 051 543.']);
        }

        $reserva->cancelar();
        $pago = $reserva->pagos()->latest('idPago')->first();
        $msg = 'Tu reserva ' . $reserva->codigo . ' fue cancelada.';
        if ($pago && $pago->estado === 'Reembolso pendiente') {
            $msg .= ' Recepción coordinará tu reembolso.';
        }
        return redirect()->route('cliente.reservas')->with('ok', $msg);
    }

    // El cliente mueve su estadía a otra fecha (misma habitación y mismas noches)
    public function reprogramar(Request $request, Reserva $reserva)
    {
        abort_unless($reserva->idCliente === session('usuario_id'), 403);

        $request->validate(
            ['fechaCheckIn' => ['required', 'date', 'after_or_equal:today']],
            ['fechaCheckIn.after_or_equal' => 'La nueva fecha de entrada no puede ser anterior a hoy.']
        );

        if (!$reserva->es_activa) {
            return back()->withErrors(['reserva' => 'Esta reserva ya no se puede modificar.']);
        }
        if (!$reserva->puedeModificarCliente()) {
            return back()->withErrors(['reserva' => 'El plazo para cambiar la fecha terminó. Comunícate con recepción al 967 051 543.']);
        }

        if ($error = $reserva->reprogramar($request->input('fechaCheckIn'))) {
            return back()->withErrors(['reserva' => $error]);
        }

        $reserva->refresh();
        return redirect()->route('cliente.reservas')->with('ok',
            'Listo, tu reserva ' . $reserva->codigo . ' ahora es del ' . $reserva->fechaCheckIn->format('d/m/Y') . ' al ' . $reserva->fechaCheckOut->format('d/m/Y') . '.');
    }

    public function comprobante(Reserva $reserva)
    {
        abort_unless($reserva->idCliente === session('usuario_id') && in_array($reserva->estado, ['Confirmada', 'Finalizada'], true), 404);
        $pago = $reserva->pagos()->where('estado', 'Pagado')->firstOrFail();
        $reserva->load(['cliente', 'habitacion']);
        return view('cliente.comprobante', compact('reserva', 'pago'));
    }
}
