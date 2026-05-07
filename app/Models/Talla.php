<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Talla extends Model
{
    protected $table = 'talla';
    protected $primaryKey = 'cod_talla';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre'
    ];
}