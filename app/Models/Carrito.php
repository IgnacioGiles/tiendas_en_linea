<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $table = 'carrito';
    public $timestamps = true;
    
    protected $fillable = [
        'usuario_id',
        'session_id',
        'estado'
    ];
    
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id');
    }
    
    public function detalles()
    {
        return $this->hasMany(CarritoDetalle::class, 'carrito_id', 'id');
    }
}