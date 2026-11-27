<?php

namespace App\Http\Controllers;

use App\Models\Pago;

class PagoSimuladoController extends Controller
{
    // Página a la que lleva el QR (simula la app de pago)
    public function mostrar(string $codigo)
    {
        $pago = Pago::with(['reserva.habitacion'])->where('codigoQR', $codigo)->firstOrFail();

        $estado = 'pendiente';
        if (in_array($pago->estado, ['Cancelado', 'Reembolso pendiente', 'Reembolsado'], true)) {
            $estado = 'cancelado';
        } elseif ($pago->notificadoBot || in_array($pago->estado, ['Pendiente de validacion', 'Pagado'], true)) {
            $estado = 'pagado';
        } elseif ($pago->fechaExpiracion->isPast() || $pago->estado === 'Vencido') {
            $estado = 'vencido';
        }

        return view('bot.pagar', compact('pago', 'estado'));
    }

    public function confirmar(string $codigo)
    {
        $pago = Pago::where('codigoQR', $codigo)->firstOrFail();
        $nroOp = 'YP' . random_int(10000000, 99999999);

        [$codigoHttp, $datos] = BotController::procesar($codigo, $pago->monto, $nroOp);

        if ($codigoHttp !== 200) {
            return back()->withErrors(['pago' => $datos['error'] ?? 'No se pudo procesar el pago.']);
        }
        return redirect()->route('pagar', $codigo);
    }
}
