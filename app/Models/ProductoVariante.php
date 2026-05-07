<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoVariante extends Model
{
    protected $table = 'producto_variante';
    public $timestamps = true;
    
    protected $fillable = [
        'cod_producto',
        'cod_talla',
        'cod_color',
        'stock',
        'sku',
        'precio_extra'
    ];
    
    protected $casts = [
        'precio_extra' => 'decimal:2'
    ];
    
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'cod_producto', 'cod_producto');
    }
    
    public function talla()
    {
        return $this->belongsTo(Talla::class, 'cod_talla', 'cod_talla');
    }
    
    public function color()
    {
        return $this->belongsTo(Color::class, 'cod_color', 'cod_color');
    }
}