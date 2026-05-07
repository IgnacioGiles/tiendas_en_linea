<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\View;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Genero;
use App\Models\Talla;
use App\Models\Color;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    
    public function __construct()
    {
        // Compartir datos del filtro con todas las vistas que usen app.blade.php
        View::composer('layouts.app', function ($view) {
            $view->with([
                'categorias' => Categoria::all(),
                'marcas' => Marca::all(),
                'generos' => Genero::all(),
                'tallas' => Talla::all(),
                'colores' => Color::all(),
            ]);
        });
    }
}