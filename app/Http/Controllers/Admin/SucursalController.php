<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use App\Models\DetalleSucursal;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    // Listar sucursales
    public function index()
    {
        $sucursales = Sucursal::withCount('detalles')->paginate(15);
        return view('admin.sucursales.index', compact('sucursales'));
    }
    
    // Formulario crear
    public function create()
    {
        return view('admin.sucursales.create');
    }
    
    // Guardar sucursal
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'direccion' => 'required|string'
        ]);
        
        Sucursal::create($request->all());
        
        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal creada correctamente');
    }
    
    // Ver detalle
    public function show($id)
    {
        $sucursal = Sucursal::with(['detalles.variante.producto', 'detalles.variante.talla', 'detalles.variante.color'])
            ->findOrFail($id);
        
        $productos = ProductoVariante::with(['producto', 'talla', 'color'])->get();
        
        return view('admin.sucursales.show', compact('sucursal', 'productos'));
    }
    
    // Formulario editar
    public function edit($id)
    {
        $sucursal = Sucursal::findOrFail($id);
        return view('admin.sucursales.edit', compact('sucursal'));
    }
    
    // Actualizar sucursal
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'direccion' => 'required|string'
        ]);
        
        $sucursal = Sucursal::findOrFail($id);
        $sucursal->update($request->all());
        
        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente');
    }
    
    // Eliminar sucursal
    public function destroy($id)
    {
        $sucursal = Sucursal::findOrFail($id);
        
        // Verificar si tiene stock asociado
        if ($sucursal->detalles()->count() > 0) {
            return back()->with('error', 'No se puede eliminar la sucursal porque tiene stock asociado');
        }
        
        $sucursal->delete();
        
        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal eliminada correctamente');
    }
    
    // Agregar stock a sucursal
    public function agregarStock(Request $request, $id)
    {
        $request->validate([
            'cod_producto_variante' => 'required|exists:producto_variante,id',
            'stock' => 'required|integer|min:0'
        ]);
        
        $detalle = DetalleSucursal::updateOrCreate(
            [
                'cod_sucursal' => $id,
                'cod_producto_variante' => $request->cod_producto_variante
            ],
            [
                'stock' => $request->stock
            ]
        );
        
        return redirect()->route('admin.sucursales.show', $id)
            ->with('success', 'Stock actualizado correctamente');
    }
}