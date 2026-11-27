<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $table = 'cargo';
    protected $primaryKey = 'idCargo';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = [
        'fechaRegistro' => 'datetime',
        'fechaPago'     => 'datetime',
        'monto'         => 'decimal:2',
    ];

    public function reserva()       { return $this->belongsTo(Reserva::class, 'idReserva', 'idReserva'); }
    public function recepcionista() { return $this->belongsTo(Recepcionista::class, 'idRecepcionista', 'idRecepcionista'); }

    public function getCodigoAttribute(): string
    {
        return '#CAR-' . str_pad($this->idCargo, 4, '0', STR_PAD_LEFT);
    }
}
