<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industria extends Model
{
    protected $table = 'industria';
    protected $primaryKey = 'cod_industria';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre'
    ];
}