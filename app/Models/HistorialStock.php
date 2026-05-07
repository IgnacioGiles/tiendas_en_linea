<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialStock extends Model
{
    protected $table = 'historial_stock';
    public $timestamps = true;
    
    protected $fillable = [
        'cod_producto_variante',
        'cambio',
        'motivo'
    ];
}