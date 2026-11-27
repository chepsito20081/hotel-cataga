<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recepcionista extends Model
{
    protected $table = 'recepcionista';
    protected $primaryKey = 'idRecepcionista';
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['clave'];
    protected $casts = ['activo' => 'boolean'];
}
