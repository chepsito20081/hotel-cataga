<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    protected $table = 'habitacion';
    protected $primaryKey = 'idHabitacion';
    public $timestamps = false;
    protected $guarded = [];

    // Datos visuales (config/habitaciones.php)
    public function getInfoAttribute(): array
    {
        return config('habitaciones.cuartos.' . $this->numero) ?? config('habitaciones.defecto');
    }
    public function getNombreAttribute(): string { return $this->info['nombre']; }
    public function getFotosAttribute(): array
    {
        return array_map(fn ($f) => asset('img/habitaciones/' . $f . '.jpg'), $this->info['fotos']);
    }
    public function getFotoAttribute(): string { return $this->fotos[0]; }
    public function getAmenidadesAttribute(): array { return $this->info['amenidades']; }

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
