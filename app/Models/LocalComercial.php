<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocalComercial extends Model
{
    protected $table = 'local_comercial';
    protected $primaryKey = 'id_local';
    public $timestamps = false;

    protected $fillable = [
        'id_plaza',
        'id_productor',
        'codigo',
        'nombre',
        'descripcion',
        'pos_x',
        'pos_y',
        'estado',
    ];
}
