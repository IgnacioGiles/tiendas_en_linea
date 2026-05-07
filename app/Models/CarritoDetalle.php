<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarritoDetalle extends Model
{
    protected $table = 'carrito_detalle';
    public $timestamps = true;
    
    protected $fillable = [
        'carrito_id',
        'cod_producto_variante',
        'cantidad',
        'precio'
    ];
    
    protected $casts = [
        'precio' => 'decimal:2'
    ];
    
    public function carrito()
    {
        return $this->belongsTo(Carrito::class, 'carrito_id', 'id');
    }
    
    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'cod_producto_variante', 'id');
    }
}