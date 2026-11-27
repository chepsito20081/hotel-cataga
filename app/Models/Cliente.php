<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'idCliente';
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['clave'];
    protected $casts = ['activo' => 'boolean'];

    public function reservas() { return $this->hasMany(Reserva::class, 'idCliente', 'idCliente'); }
}
