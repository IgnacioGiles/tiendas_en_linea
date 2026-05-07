<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $table = 'marca';
    protected $primaryKey = 'cod_marca';
    public $timestamps = true;
    
    protected $fillable = ['nombre'];
    
    public function productos()
    {
        return $this->hasMany(Producto::class, 'cod_marca', 'cod_marca');
    }
}