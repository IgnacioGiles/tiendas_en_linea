<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    // Listar pedidos
    public function index(Request $request)
    {
        $query = Venta::with(['usuario', 'cliente', 'detalles']);
        
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        
        if ($request->filled('buscar')) {
            $query->where('nro_venta', $request->buscar)
                ->orWhere('ci_cliente', 'LIKE', "%{$request->buscar}%");
        }
        
        $ventas = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.pedidos.index', compact('ventas'));
    }
    
    // Ver detalle del pedido
    public function show($id)
    {
        $venta = Venta::with(['usuario', 'cliente', 'detalles.variante.producto'])
            ->findOrFail($id);
        
        return view('admin.pedidos.show', compact('venta'));
    }
    
    // Actualizar estado del pedido
    public function actualizarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,completado,cancelado,enviado'
        ]);
        
        $venta = Venta::findOrFail($id);
        $venta->update(['estado' => $request->estado]);
        
        return redirect()->route('admin.pedidos.show', $venta->nro_venta)
            ->with('success', 'Estado del pedido actualizado correctamente');
    }
    
    // Cancelar pedido
    public function cancelar($id)
    {
        $venta = Venta::findOrFail($id);
        
        if ($venta->estado === 'completado') {
            return back()->with('error', 'No se puede cancelar un pedido ya completado');
        }
        
        $venta->update(['estado' => 'cancelado']);
        
        return back()->with('success', 'Pedido cancelado correctamente');
    }
}