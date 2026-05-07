<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\CarritoDetalle;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = $this->getCarrito();
        
        if (!$carrito) {
            $detalles = collect([]);
            $total = 0;
        } else {
            $detalles = CarritoDetalle::where('carrito_id', $carrito->id)
                ->with('variante.producto', 'variante.talla', 'variante.color')
                ->get();
            
            $total = 0;
            foreach ($detalles as $item) {
                $total += $item->cantidad * $item->precio;
            }
            
            Session::put('carrito_count', $detalles->sum('cantidad'));
        }
        
        return view('carrito.index', compact('detalles', 'total'));
    }
    
    public function agregar(Request $request)
    {
        $request->validate([
            'variante_id' => 'required|exists:producto_variante,id',
            'cantidad' => 'required|integer|min:1'
        ]);
        
        $variante = ProductoVariante::with('producto')->findOrFail($request->variante_id);
        
        if ($variante->stock < $request->cantidad) {
            return redirect()->back()->with('error', 'No hay suficiente stock disponible');
        }
        
        $carrito = $this->getCarrito();
        $precio = $variante->producto->precio + ($variante->precio_extra ?? 0);
        
        $detalle = CarritoDetalle::where('carrito_id', $carrito->id)
            ->where('cod_producto_variante', $request->variante_id)
            ->first();
        
        if ($detalle) {
            $detalle->cantidad += $request->cantidad;
            $detalle->save();
        } else {
            CarritoDetalle::create([
                'carrito_id' => $carrito->id,
                'cod_producto_variante' => $request->variante_id,
                'cantidad' => $request->cantidad,
                'precio' => $precio
            ]);
        }
        
        $totalItems = CarritoDetalle::where('carrito_id', $carrito->id)->sum('cantidad');
        Session::put('carrito_count', $totalItems);
        
        return redirect()->route('carrito.index')->with('success', 'Producto agregado al carrito');
    }
    
    public function eliminar($id)
    {
        $detalle = CarritoDetalle::findOrFail($id);
        $detalle->delete();
        
        $carrito = $this->getCarrito();
        $totalItems = CarritoDetalle::where('carrito_id', $carrito->id)->sum('cantidad');
        Session::put('carrito_count', $totalItems);
        
        return redirect()->route('carrito.index')->with('success', 'Producto eliminado');
    }
    
    public function vaciar()
    {
        $carrito = $this->getCarrito();
        CarritoDetalle::where('carrito_id', $carrito->id)->delete();
        Session::put('carrito_count', 0);
        
        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado');
    }
    
    private function getCarrito()
    {
        if (Auth::check()) {
            return Carrito::firstOrCreate([
                'usuario_id' => Auth::id(),
                'estado' => 'activo'
            ]);
        } else {
            return Carrito::firstOrCreate([
                'session_id' => Session::getId(),
                'estado' => 'activo'
            ]);
        }
    }
}