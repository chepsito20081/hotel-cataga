<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        [$codigo, $datos] = self::procesar(
            (string) $request->input('codigoQR'),
            $request->input('monto'),
            $request->input('nroOperacion')
        );
        return response()->json($datos, $codigo);
    }

    // Lógica común: la usan el webhook y la pantalla de pago del QR
    public static function procesar(string $codigoQR, $monto, ?string $nroOperacion): array
    {
        $pago = Pago::with('reserva')->where('codigoQR', $codigoQR)->first();
        if (!$pago) {
            return [404, ['error' => 'QR no encontrado']];
        }
        // RN04: QR vigente
        if ($pago->fechaExpiracion->isPast()) {
            return [409, ['error' => 'QR vencido']];
        }
        // RN05: monto exacto
        if (abs((float) $monto - (float) $pago->monto) > 0.001) {
            return [422, ['error' => 'Monto no coincide']];
        }
        if (!in_array($pago->estado, ['Generado', 'Pendiente de validacion'], true)) {
            return [409, ['error' => 'Pago ya procesado']];
        }

        DB::transaction(function () use ($pago, $nroOperacion) {
            $datos = [
                'notificadoBot' => true,
                'nroOperacion'  => $nroOperacion ?: $pago->nroOperacion,
            ];
            if ($pago->estado === 'Generado') {
                $datos['estado'] = 'Pendiente de validacion';
                if ($pago->reserva->estado === 'Temporal') {
                    $pago->reserva->update(['estado' => 'Pendiente de validacion']);
                }
            }
            $pago->update($datos);
        });

        return [200, ['ok' => true, 'mensaje' => 'Pago notificado a recepción']];
    }

    // Simulador para la demo en clase
    public function simulador()
    {
        $pagos = Pago::whereIn('estado', ['Generado', 'Pendiente de validacion'])
            ->where('fechaExpiracion', '>', now())->get();
        return view('bot.simulador', compact('pagos'));
    }
}
