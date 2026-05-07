<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'cod_producto';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'precio',
        'costo',
        'cod_categoria',
        'cod_marca',
        'cod_industria',
        'cod_genero',
        'estado'
    ];
    
    protected $casts = [
        'precio' => 'decimal:2',
        'costo' => 'decimal:2',
        'estado' => 'boolean'
    ];
    
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'cod_categoria', 'cod_categoria');
    }
    
    public function marca()
    {
        return $this->belongsTo(Marca::class, 'cod_marca', 'cod_marca');
    }
    
    public function industria()
    {
        return $this->belongsTo(Industria::class, 'cod_industria', 'cod_industria');
    }
    
    public function genero()
    {
        return $this->belongsTo(Genero::class, 'cod_genero', 'cod_genero');
    }
    
    public function variantes()
    {
        return $this->hasMany(ProductoVariante::class, 'cod_producto', 'cod_producto');
    }
}