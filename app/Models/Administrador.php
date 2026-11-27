<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'administrador';
    protected $primaryKey = 'idAdministrador';
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['clave'];
}
