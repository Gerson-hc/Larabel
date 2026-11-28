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
        'id_usuario',
        'nombre',
        'numero_puesto',
        'descripcion',
        'activo',
    ];

    public function vendedor()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
}