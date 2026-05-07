<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleSucursal extends Model
{
    protected $table = 'detalle_sucursal';
    public $timestamps = true;
    
    protected $fillable = [
        'cod_sucursal',
        'cod_producto_variante',
        'stock'
    ];
    
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'cod_sucursal', 'cod_sucursal');
    }
    
    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'cod_producto_variante', 'id');
    }
}