<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;
    
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    public $timestamps = true;
    
    protected $fillable = [
        'email',
        'password',
        'rol',
        'estado'
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected $casts = [
        'estado' => 'boolean',
    ];
    
    // ========== RELACIONES ==========
    
    // Relación con Cliente (un usuario tiene un cliente)
    public function cliente()
    {
        return $this->hasOne(Cliente::class, 'usuario_id', 'id');
    }
    
    // Relación con Carritos
    public function carritos()
    {
        return $this->hasMany(Carrito::class, 'usuario_id', 'id');
    }
    
    // Relación con Ventas
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'usuario_id', 'id');
    }
}