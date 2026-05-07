<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::orderBy('nombre')->paginate(15);
        return view('admin.marcas.index', compact('marcas'));
    }
    
    public function create()
    {
        return view('admin.marcas.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:marca,nombre'
        ]);
        
        Marca::create($request->all());
        
        return redirect()->route('admin.marcas.index')
            ->with('success', 'Marca creada correctamente');
    }
    
    public function edit($id)
    {
        $marca = Marca::findOrFail($id);
        return view('admin.marcas.edit', compact('marca'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:marca,nombre,' . $id . ',cod_marca'
        ]);
        
        $marca = Marca::findOrFail($id);
        $marca->update($request->all());
        
        return redirect()->route('admin.marcas.index')
            ->with('success', 'Marca actualizada correctamente');
    }
    
    public function destroy($id)
    {
        $marca = Marca::findOrFail($id);
        
        if ($marca->productos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar la marca porque tiene productos asociados');
        }
        
        $marca->delete();
        
        return redirect()->route('admin.marcas.index')
            ->with('success', 'Marca eliminada correctamente');
    }
}