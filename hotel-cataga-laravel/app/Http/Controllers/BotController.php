<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BotController extends Controller
{
    // POST /api/webhook-bot  (JSON desde BotPagos)
    public function webhook(Request $request)
    {
        // RN03: token oficial del hotel
        if (!hash_equals(config('cataga.bot_token'), (string) $request->input('token_bot'))) {
            Log::warning('[ALERTA SEGURIDAD] Webhook con token inválido', ['ip' => $request->ip()]);
            return response()->json(['error' => 'Token inválido'], 401);
        }

        $pago = Pago::where('codigoQR', (string) $request->input('codigoQR'))->first();
        if (!$pago) {
            return response()->json(['error' => 'QR no encontrado'], 404);
        }
        // RN04: QR vigente
        if ($pago->fechaExpiracion->isPast()) {
            return response()->json(['error' => 'QR vencido'], 409);
        }
        // RN05: monto exacto
        if (bccomp((string) $request->input('monto'), (string) $pago->monto, 2) !== 0) {
            return response()->json(['error' => 'Monto no coincide'], 422);
        }
        if (!in_array($pago->estado, ['Generado', 'Pendiente de validacion'], true)) {
            return response()->json(['error' => 'Pago ya procesado'], 409);
        }

        $pago->update([
            'notificadoBot' => true,
            'nroOperacion'  => $request->input('nroOperacion') ?: $pago->nroOperacion,
        ]);

        return response()->json(['ok' => true, 'mensaje' => 'Pago notificado a recepción']);
    }

    // Simulador para la demo en clase
    public function simulador()
    {
        $pagos = Pago::whereIn('estado', ['Generado', 'Pendiente de validacion'])
            ->where('fechaExpiracion', '>', now())->get();
        return view('bot.simulador', compact('pagos'));
    }
}
