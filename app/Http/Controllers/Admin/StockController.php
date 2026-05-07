<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductoVariante;
use App\Models\Producto;
use App\Models\HistorialStock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductoVariante::with(['producto', 'producto.marca', 'talla', 'color']);
        
        if ($request->filled('buscar')) {
            $query->whereHas('producto', function($q) use ($request) {
                $q->where('nombre', 'LIKE', "%{$request->buscar}%");
            });
        }
        
        $variantes = $query->orderBy('id', 'desc')->paginate(20);
        
        // Datos para resúmenes
        $totalProductos = Producto::count();
        $totalUnidades = ProductoVariante::sum('stock');
        $stockBajo = ProductoVariante::where('stock', '<=', 5)->where('stock', '>', 0)->count();
        $agotados = ProductoVariante::where('stock', 0)->count();
        $productos = Producto::all();
        
        return view('admin.stock.index', compact('variantes', 'totalProductos', 'totalUnidades', 'stockBajo', 'agotados', 'productos'));
    }
    
    public function edit($id)
    {
        $variante = ProductoVariante::with(['producto', 'talla', 'color'])->findOrFail($id);
        return view('admin.stock.edit', compact('variante'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'motivo' => 'nullable|string|max:50'
        ]);
        
        $variante = ProductoVariante::findOrFail($id);
        $cambio = $request->stock - $variante->stock;
        
        $variante->update(['stock' => $request->stock]);
        
        // Registrar en historial
        HistorialStock::create([
            'cod_producto_variante' => $id,
            'cambio' => $cambio,
            'motivo' => $request->motivo ?? 'Ajuste manual'
        ]);
        
        return redirect()->route('admin.stock.index')->with('success', 'Stock actualizado correctamente');
    }
    
    // Stock bajo
    public function stockBajo()
    {
        $variantes = ProductoVariante::with(['producto', 'talla', 'color'])
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->paginate(20);
            
        return view('admin.stock.index', compact('variantes'));
    }
    
    // Exportar reporte
    public function exportar()
    {
        $variantes = ProductoVariante::with(['producto', 'talla', 'color'])->get();
        
        $filename = "stock_" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fputcsv($handle, ['ID', 'Producto', 'Talla', 'Color', 'SKU', 'Stock']);
        
        foreach ($variantes as $variante) {
            fputcsv($handle, [
                $variante->id,
                $variante->producto->nombre ?? '-',
                $variante->talla->nombre ?? '-',
                $variante->color->nombre ?? '-',
                $variante->sku,
                $variante->stock
            ]);
        }
        
        fclose($handle);
        exit;
    }
}