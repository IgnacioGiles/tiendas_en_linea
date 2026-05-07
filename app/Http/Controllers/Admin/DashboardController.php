<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\ProductoVariante;
use App\Models\Venta;
use App\Models\Usuario;
use App\Models\Carrito;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();
        $totalVentas = Venta::count();
        $totalUsuarios = Usuario::count();
        $totalCarritosActivos = Carrito::where('estado', 'activo')->count();
        
        $ventasRecientes = Venta::with('usuario')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $ventasPorMes = Venta::selectRaw('DATE_TRUNC(\'month\', created_at) as mes, SUM(total) as total')
            ->groupBy('mes')
            ->orderBy('mes', 'desc')
            ->limit(6)
            ->get();
        
        $productosBajoStock = ProductoVariante::with('producto')
            ->where('stock', '<=', 5)
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalProductos', 
            'totalVentas', 
            'totalUsuarios',
            'totalCarritosActivos',
            'ventasRecientes',
            'ventasPorMes',
            'productosBajoStock'
        ));
    }
}