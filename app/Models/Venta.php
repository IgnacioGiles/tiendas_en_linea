<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'venta';
    protected $primaryKey = 'nro_venta';
    public $timestamps = true;
    
    protected $fillable = [
        'ci_cliente',
        'usuario_id',
        'total',
        'metodo_pago',
        'direccion_envio',
        'estado'
    ];
    
    protected $casts = [
        'total' => 'decimal:2'
    ];
    
    // Relación con Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'ci_cliente', 'ci');
    }
    
    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id');
    }
    
    // RELACIÓN CON DETALLES DE VENTA (IMPORTANTE)
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'nro_venta', 'nro_venta');
    }
}