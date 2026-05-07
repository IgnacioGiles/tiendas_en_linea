<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Carrito;
use App\Models\CarritoDetalle;
use App\Models\ProductoVariante;
use App\Models\HistorialStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    // Mostrar página de pago
    public function pago()
    {
        $carrito = $this->getCarritoActivo();
        
        if (!$carrito) {
            return redirect()->route('carrito.index')->with('error', 'Carrito vacío');
        }
        
        $detalles = CarritoDetalle::where('carrito_id', $carrito->id)
            ->with('variante.producto', 'variante.talla', 'variante.color')
            ->get();
        
        if ($detalles->isEmpty()) {
            return redirect()->route('carrito.index')->with('error', 'Carrito vacío');
        }
        
        $total = 0;
        foreach ($detalles as $item) {
            $total += $item->cantidad * $item->precio;
        }
        
        $usuario = Auth::user();
        $cliente = $usuario->cliente;
        
        return view('venta.pago', compact('detalles', 'total', 'cliente'));
    }
    
    // Procesar pago
    public function procesarPago(Request $request)
    {
        $request->validate([
            'metodo_pago' => 'required|string|max:50',
            'direccion_envio' => 'required|string'
        ]);
        
        $carrito = $this->getCarritoActivo();
        
        if (!$carrito) {
            return redirect()->route('carrito.index')->with('error', 'Carrito vacío');
        }
        
        $detalles = CarritoDetalle::where('carrito_id', $carrito->id)
            ->with('variante.producto')
            ->get();
        
        if ($detalles->isEmpty()) {
            return redirect()->route('carrito.index')->with('error', 'Carrito vacío');
        }
        
        DB::beginTransaction();
        
        try {
            $total = 0;
            foreach ($detalles as $item) {
                $total += $item->cantidad * $item->precio;
                
                // Verificar stock
                if ($item->variante->stock < $item->cantidad) {
                    throw new \Exception('Stock insuficiente para ' . $item->variante->producto->nombre);
                }
            }
            
            // Crear venta
            $venta = Venta::create([
                'ci_cliente' => Auth::user()->cliente->ci ?? null,
                'usuario_id' => Auth::id(),
                'total' => $total,
                'metodo_pago' => $request->metodo_pago,
                'direccion_envio' => $request->direccion_envio,
                'estado' => 'completado'
            ]);
            
            // Crear detalles de venta y actualizar stock
            foreach ($detalles as $item) {
                DetalleVenta::create([
                    'nro_venta' => $venta->nro_venta,
                    'cod_producto_variante' => $item->cod_producto_variante,
                    'cantidad' => $item->cantidad,
                    'precio' => $item->precio
                ]);
                
                // Actualizar stock
                $variante = $item->variante;
                $variante->stock -= $item->cantidad;
                $variante->save();
                
                // Registrar en historial de stock
                HistorialStock::create([
                    'cod_producto_variante' => $variante->id,
                    'cambio' => -$item->cantidad,
                    'motivo' => 'Venta #' . $venta->nro_venta
                ]);
            }
            
            // Marcar carrito como completado
            $carrito->update(['estado' => 'completado']);
            
            DB::commit();
            
            return redirect()->route('venta.exito', $venta->nro_venta)->with('success', 'Compra realizada con éxito');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el pago: ' . $e->getMessage());
        }
    }
    
    // Página de éxito después de la compra
    public function exito($nroVenta)
    {
        $venta = Venta::with(['detalles.variante.producto', 'cliente'])
            ->findOrFail($nroVenta);
        
        return view('venta.exito', compact('venta'));
    }
    
    // Mis compras - listado de pedidos del usuario
    public function misCompras()
    {
        $ventas = Venta::where('usuario_id', Auth::id())
            ->with(['detalles.variante.producto'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('venta.mis-compras', compact('ventas'));
    }
    
    // Ver detalle de una compra específica
    public function detalleCompra($id)
    {
        $venta = Venta::with(['detalles.variante.producto', 'cliente'])
            ->where('usuario_id', Auth::id())
            ->findOrFail($id);
        
        return view('venta.detalle', compact('venta'));
    }
    
    // Obtener carrito activo del usuario autenticado
    private function getCarritoActivo()
    {
        return Carrito::where('usuario_id', Auth::id())
            ->where('estado', 'activo')
            ->first();
    }
}