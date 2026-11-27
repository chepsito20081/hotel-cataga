<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagoController extends Controller
{
    private function propia(Reserva $reserva): Reserva
    {
        abort_unless($reserva->idCliente === session('usuario_id'), 403);
        return $reserva;
    }

    // UI-04: genera (o recupera) el pago con QR dinámico
    public function mostrar(Reserva $reserva)
    {
        $this->propia($reserva);
        Reserva::liberarVencidas();
        $reserva->refresh()->load('habitacion');

        if ($reserva->estado !== 'Temporal') {
            return redirect()->route('cliente.reservas');
        }

        $pago = $reserva->pagos()->latest('idPago')->first();
        if (!$pago) {
            // "BotPagos" simulado: código único firmado con HMAC
            $base = 'CATAGA-RES-' . $reserva->idReserva . '-' . time();
            $codigo = $base . '-' . substr(hash_hmac('sha256', $base, config('cataga.qr_secret')), 0, 12);

            $pago = Pago::create([
                'monto'           => $reserva->montoTotal,
                'estado'          => 'Generado',
                'codigoQR'        => $codigo,
                'fechaGeneracion' => now(),
                'fechaExpiracion' => now()->addMinutes(config('cataga.minutos_pago')),
                'idReserva'       => $reserva->idReserva,
            ]);
        }

        $restante = max(0, $pago->fechaExpiracion->timestamp - now()->timestamp);
        $total = config('cataga.minutos_pago') * 60;
        return view('cliente.pago_qr', compact('reserva', 'pago', 'restante', 'total'));
    }

    // La pantalla del QR consulta esto cada 3 s para saber si ya pagaron
    public function estado(Reserva $reserva)
    {
        $this->propia($reserva);
        $pago = $reserva->pagos()->latest('idPago')->first();
        return response()->json([
            'pagado' => (bool) ($pago && $pago->notificadoBot),
            'estado' => $pago->estado ?? null,
        ]);
    }

    public function enviarComprobante(Request $request, Reserva $reserva)
    {
        $this->propia($reserva);

        $request->validate([
            'comprobante'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'nroOperacion' => 'nullable|string|max:50',
        ], [
            'comprobante.mimes' => 'Formato no válido (solo JPG, PNG o PDF).',
            'comprobante.max'   => 'El archivo supera los 5 MB.',
        ]);

        $pago = $reserva->pagos()->where('estado', 'Generado')->latest('idPago')->first();
        if (!$pago || $reserva->estado !== 'Temporal') {
            return back()->withErrors(['comprobante' => 'No hay un pago pendiente para esta reserva.']);
        }
        if ($pago->fechaExpiracion->isPast()) {
            $reserva->expirar();
            return redirect()->route('cliente.pago', $reserva);
        }

        $ruta = $request->file('comprobante')->store('comprobantes');

        DB::transaction(function () use ($pago, $reserva, $ruta, $request) {
            $pago->update([
                'comprobante'  => $ruta,
                'nroOperacion' => $request->input('nroOperacion'),
                'estado'       => 'Pendiente de validacion',
            ]);
            $reserva->update(['estado' => 'Pendiente de validacion']);
        });

        return redirect()->route('cliente.reservas')->with('ok', 'Comprobante enviado. Recepción validará tu pago.');
    }

    // Lo llama el temporizador JS al llegar a 00:00
    public function expirar(Reserva $reserva)
    {
        $this->propia($reserva);
        $vencido = $reserva->pagos()->where('estado', 'Generado')->where('fechaExpiracion', '<=', now())->exists();
        if ($vencido) {
            $reserva->expirar();
        }
        return response()->json(['ok' => $vencido]);
    }
}
