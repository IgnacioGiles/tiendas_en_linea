<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        $colores = Color::orderBy('nombre')->paginate(15);
        return view('admin.colores.index', compact('colores'));
    }
    
    public function create()
    {
        return view('admin.colores.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:color,nombre',
            'codigo_hex' => 'nullable|string|max:7'
        ]);
        
        Color::create($request->all());
        
        return redirect()->route('admin.colores.index')->with('success', 'Color creado correctamente');
    }
    
    public function edit($id)
    {
        $color = Color::findOrFail($id);
        return view('admin.colores.edit', compact('color'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:color,nombre,' . $id . ',cod_color',
            'codigo_hex' => 'nullable|string|max:7'
        ]);
        
        $color = Color::findOrFail($id);
        $color->update($request->all());
        
        return redirect()->route('admin.colores.index')->with('success', 'Color actualizado correctamente');
    }
    
    public function destroy($id)
    {
        $color = Color::findOrFail($id);
        
        if ($color->variantes()->count() > 0) {
            return back()->with('error', 'No se puede eliminar el color porque tiene productos asociados');
        }
        
        $color->delete();
        
        return redirect()->route('admin.colores.index')->with('success', 'Color eliminado correctamente');
    }
}