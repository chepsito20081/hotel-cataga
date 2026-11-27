<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pago';
    protected $primaryKey = 'idPago';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = [
        'fechaGeneracion' => 'datetime',
        'fechaExpiracion' => 'datetime',
        'fechaReembolso'  => 'datetime',
        'notificadoBot'   => 'boolean',
    ];

    public function reserva()       { return $this->belongsTo(Reserva::class, 'idReserva', 'idReserva'); }
    public function recepcionista() { return $this->belongsTo(Recepcionista::class, 'idRecepcionista', 'idRecepcionista'); }

    public function getCodigoReembolsoAttribute(): string
    {
        return '#REE-' . str_pad($this->idPago, 4, '0', STR_PAD_LEFT);
    }
}
