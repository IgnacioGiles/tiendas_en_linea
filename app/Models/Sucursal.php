<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table = 'sucursal';
    protected $primaryKey = 'cod_sucursal';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre',
        'direccion'
    ];
    
    public function detalles()
    {
        return $this->hasMany(DetalleSucursal::class, 'cod_sucursal', 'cod_sucursal');
    }
}