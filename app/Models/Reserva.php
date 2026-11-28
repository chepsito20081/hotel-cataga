<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Reserva extends Model
{
    public const ACTIVAS = ['Temporal', 'Pendiente de validacion', 'Confirmada'];

    protected $table = 'reserva';
    protected $primaryKey = 'idReserva';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = [
        'fechaCheckIn'  => 'date',
        'fechaCheckOut' => 'date',
        'fechaCreacion' => 'datetime',
        'montoTotal'    => 'decimal:2',
    ];

    public function cliente()    { return $this->belongsTo(Cliente::class, 'idCliente', 'idCliente'); }
    public function habitacion() { return $this->belongsTo(Habitacion::class, 'idHabitacion', 'idHabitacion'); }
    public function pagos()      { return $this->hasMany(Pago::class, 'idReserva', 'idReserva'); }
    public function cargos()     { return $this->hasMany(Cargo::class, 'idReserva', 'idReserva'); }

    public function getCodigoAttribute(): string
    {
        return '#RES-' . str_pad($this->idReserva, 4, '0', STR_PAD_LEFT);
    }

    public function getEsActivaAttribute(): bool
    {
        return in_array($this->estado, self::ACTIVAS, true);
    }

    // La habitación vuelve a "Disponible" solo si no tiene otra reserva activa que siga vigente
    public function liberarHabitacion(): void
    {
        $ocupada = static::where('idHabitacion', $this->idHabitacion)
            ->where('idReserva', '!=', $this->idReserva)
            ->whereIn('estado', self::ACTIVAS)
            ->where('fechaCheckOut', '>=', now()->toDateString())
            ->exists();

        if (!$ocupada) {
            $this->habitacion()->update(['estado' => 'Disponible']);
        }
    }

    // Tiempo agotado: pago Vencido, reserva Liberada, habitación Disponible
    public function expirar(): void
    {
        DB::transaction(function () {
            $this->pagos()->where('estado', 'Generado')->update(['estado' => 'Vencido']);
            if ($this->estado === 'Temporal') {
                $this->update(['estado' => 'Liberada']);
                $this->liberarHabitacion();
            }
        });
    }

    // Libera todo lo vencido (se llama al entrar a las pantallas)
    public static function liberarVencidas(): void
    {
        Pago::where('estado', 'Generado')->where('fechaExpiracion', '<', now())
            ->with('reserva')->get()->each(fn ($p) => $p->reserva->expirar());

        static::where('estado', 'Temporal')
            ->where('fechaCreacion', '<', now()->subMinutes(config('cataga.minutos_pago')))
            ->doesntHave('pagos')->get()->each->expirar();

        static::finalizarTerminadas();
    }

    // Reservas confirmadas cuyo check-out ya pasó: pasan a "Finalizada" y la habitación se libera
    public static function finalizarTerminadas(): void
    {
        static::where('estado', 'Confirmada')
            ->where('fechaCheckOut', '<', now()->toDateString())
            ->get()->each->finalizar();
    }

    public function finalizar(): void
    {
        DB::transaction(function () {
            $this->update(['estado' => 'Finalizada']);
            $this->liberarHabitacion();
        });
    }

    // Política para el cliente: reserva confirmada solo hasta X días antes del check-in
    public function puedeModificarCliente(): bool
    {
        if (!$this->es_activa) {
            return false;
        }
        if ($this->estado !== 'Confirmada') {
            return true;
        }
        return now()->startOfDay()->addDays(config('cataga.dias_cancelacion'))
            ->lte($this->fechaCheckIn->copy()->startOfDay());
    }

    // Cancela la reserva y deja el pago como corresponde (sin cobro, o reembolso pendiente)
    public function cancelar(): void
    {
        DB::transaction(function () {
            $pago = $this->pagos()->latest('idPago')->first();
            if ($pago) {
                $conDinero = $pago->estado === 'Pagado'
                    || ($pago->estado === 'Pendiente de validacion' && $pago->notificadoBot);
                if ($conDinero) {
                    $pago->update(['estado' => 'Reembolso pendiente']);
                } elseif (in_array($pago->estado, ['Generado', 'Pendiente de validacion'], true)) {
                    $pago->update(['estado' => 'Cancelado']);
                }
            }
            $this->update(['estado' => 'Cancelada']);
            $this->liberarHabitacion();
        });
    }

    // Mueve la estadía a otra fecha de check-in: misma habitación y misma cantidad de noches.
    // Devuelve un mensaje de error, o null si se guardó.
    public function reprogramar(string $nuevoIn): ?string
    {
        $in = Carbon::parse($nuevoIn)->startOfDay();
        if ($in->lt(now()->startOfDay())) {
            return 'La nueva fecha de entrada no puede ser anterior a hoy.';
        }
        $out = $in->copy()->addDays($this->noches);

        return DB::transaction(function () use ($in, $out) {
            Habitacion::lockForUpdate()->find($this->idHabitacion);

            $choca = static::where('idHabitacion', $this->idHabitacion)
                ->where('idReserva', '!=', $this->idReserva)
                ->whereIn('estado', self::ACTIVAS)
                ->where('fechaCheckIn', '<', $out->toDateString())
                ->where('fechaCheckOut', '>', $in->toDateString())
                ->exists();
            if ($choca) {
                return 'La habitación no está disponible en esas fechas. Prueba con otro día.';
            }

            $this->update(['fechaCheckIn' => $in->toDateString(), 'fechaCheckOut' => $out->toDateString()]);
            return null;
        });
    }
}
