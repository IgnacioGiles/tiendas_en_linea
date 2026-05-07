<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    protected $table = 'genero';
    protected $primaryKey = 'cod_genero';
    public $timestamps = true;
    
    protected $fillable = ['nombre'];
    
    public function productos()
    {
        return $this->hasMany(Producto::class, 'cod_genero', 'cod_genero');
    }
}