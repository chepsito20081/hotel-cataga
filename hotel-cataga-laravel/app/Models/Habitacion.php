<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    protected $table = 'habitacion';
    protected $primaryKey = 'idHabitacion';
    public $timestamps = false;
    protected $guarded = [];

    // Habitaciones sin reservas activas que se solapen con el rango (defecto D-002)
    public static function disponibles(string $in, string $out)
    {
        $ocupadas = Reserva::whereIn('estado', Reserva::ACTIVAS)
            ->where('fechaCheckIn', '<', $out)
            ->where('fechaCheckOut', '>', $in)
            ->pluck('idHabitacion');

        return static::whereNotIn('idHabitacion', $ocupadas)->orderBy('precioNoche')->get();
    }
}
