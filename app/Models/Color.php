<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $table = 'color';
    protected $primaryKey = 'cod_color';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre',
        'codigo_hex'
    ];
}