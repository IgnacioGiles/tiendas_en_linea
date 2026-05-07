<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Talla;
use Illuminate\Http\Request;

class TallaController extends Controller
{
    public function index()
    {
        $tallas = Talla::orderBy('nombre')->paginate(15);
        return view('admin.tallas.index', compact('tallas'));
    }
    
    public function create()
    {
        return view('admin.tallas.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:talla,nombre'
        ]);
        
        Talla::create($request->all());
        
        return redirect()->route('admin.tallas.index')
            ->with('success', 'Talla creada correctamente');
    }
    
    public function edit($id)
    {
        $talla = Talla::findOrFail($id);
        return view('admin.tallas.edit', compact('talla'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:talla,nombre,' . $id . ',cod_talla'
        ]);
        
        $talla = Talla::findOrFail($id);
        $talla->update($request->all());
        
        return redirect()->route('admin.tallas.index')
            ->with('success', 'Talla actualizada correctamente');
    }
    
    public function destroy($id)
    {
        $talla = Talla::findOrFail($id);
        
        if ($talla->variantes()->count() > 0) {
            return back()->with('error', 'No se puede eliminar la talla porque tiene productos asociados');
        }
        
        $talla->delete();
        
        return redirect()->route('admin.tallas.index')
            ->with('success', 'Talla eliminada correctamente');
    }
}