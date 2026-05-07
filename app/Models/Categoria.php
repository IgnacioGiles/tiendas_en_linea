<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categoria';
    protected $primaryKey = 'cod_categoria';
    public $timestamps = true;
    
    protected $fillable = ['nombre', 'descripcion'];
    
    public function productos()
    {
        return $this->hasMany(Producto::class, 'cod_categoria', 'cod_categoria');
    }
}