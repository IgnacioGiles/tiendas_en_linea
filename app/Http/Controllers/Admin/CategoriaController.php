<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('nombre')->paginate(15);
        return view('admin.categoria.index', compact('categorias'));
    }
    
    public function create()
    {
        return view('admin.categoria.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:categoria,nombre',
            'descripcion' => 'nullable|string'
        ]);
        
        Categoria::create($request->all());
        
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada correctamente');
    }
    
    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('admin.categoria.edit', compact('categoria'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:categoria,nombre,' . $id . ',cod_categoria',
            'descripcion' => 'nullable|string'
        ]);
        
        $categoria = Categoria::findOrFail($id);
        $categoria->update($request->all());
        
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada correctamente');
    }
    
    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        
        if ($categoria->productos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar la categoría porque tiene productos asociados');
        }
        
        $categoria->delete();
        
        return redirect()->route('admin.categoria.index')->with('success', 'Categoría eliminada correctamente');
    }
}