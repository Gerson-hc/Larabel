<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;

    protected $fillable = [
        'id_local',
        'id_categoria',
        'nombre',
        'descripcion',
        'unidad_medida',
        'precio',
        'activo',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function local()
    {
        return $this->belongsTo(LocalComercial::class, 'id_local', 'id_local');
    }

    public function inventario()
    {
        return $this->hasOne(Inventario::class, 'id_producto', 'id_producto');
    }
}
