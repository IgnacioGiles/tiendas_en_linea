<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'ci';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;
    
    protected $fillable = [
        'ci',
        'usuario_id',
        'nombres',
        'ap_paterno',
        'ap_materno',
        'correo',
        'nro_telefono',
        'nro_celular'
    ];
    
    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id');
    }
    
    // Relación con Ventas
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'ci_cliente', 'ci');
    }
}