<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalle_venta';
    public $timestamps = true;
    
    protected $fillable = [
        'nro_venta',
        'cod_producto_variante',
        'cantidad',
        'precio'
    ];
    
    protected $casts = [
        'precio' => 'decimal:2'
    ];
    
    // Relación con Venta
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'nro_venta', 'nro_venta');
    }
    
    // Relación con Variante
    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'cod_producto_variante', 'id');
    }
}