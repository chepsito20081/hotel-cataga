<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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

    public function getCodigoAttribute(): string
    {
        return '#RES-' . str_pad($this->idReserva, 4, '0', STR_PAD_LEFT);
    }

    // Tiempo agotado: pago Vencido, reserva Liberada, habitación Disponible
    public function expirar(): void
    {
        DB::transaction(function () {
            $this->pagos()->where('estado', 'Generado')->update(['estado' => 'Vencido']);
            if ($this->estado === 'Temporal') {
                $this->update(['estado' => 'Liberada']);
                $this->habitacion()->update(['estado' => 'Disponible']);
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
    }
}
