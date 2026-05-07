<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Genero;
use App\Models\Talla;
use App\Models\Color;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with(['categoria', 'marca', 'genero', 'variantes'])
            ->where('estado', true);
        
        // Filtros aquí...
        
        $productos = $query->paginate(12);
        
        $categorias = Categoria::all();
        $marcas = Marca::all();
        $generos = Genero::all();
        $tallas = Talla::all();
        $colores = Color::all();
        
        return view('productos.index', compact('productos', 'categorias', 'marcas', 'generos', 'tallas', 'colores'));
    }
    
    public function show($id)
    {
        $producto = Producto::with(['categoria', 'marca', 'variantes.talla', 'variantes.color'])
            ->findOrFail($id);
        return view('productos.show', compact('producto'));
    }
    
    public function buscar(Request $request)
    {
        $productos = Producto::where('nombre', 'LIKE', "%{$request->q}%")
            ->where('estado', true)
            ->paginate(12);
        return view('productos.index', compact('productos'));
    }
}