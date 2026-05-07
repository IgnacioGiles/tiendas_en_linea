<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    // Reporte de ventas con filtros
    public function ventas(Request $request)
    {
        $query = Venta::with(['usuario', 'cliente', 'detalles.variante.producto']);
        
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }
        
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        
        $ventas = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $totales = [
            'cantidad' => $query->count(),
            'total' => $query->sum('total'),
            'promedio' => $query->avg('total') ?? 0
        ];
        
        return view('admin.reportes.ventas', compact('ventas', 'totales'));
    }
    
    // Descargar comprobante PDF de una venta individual
    public function descargarComprobante($nroVenta)
    {
        $venta = Venta::with([
            'usuario', 
            'cliente', 
            'detalles.variante.producto', 
            'detalles.variante.talla', 
            'detalles.variante.color'
        ])->findOrFail($nroVenta);
        
        $pdf = Pdf::loadView('admin.reportes.comprobante', compact('venta'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('comprobante_venta_' . $nroVenta . '.pdf');
    }
    
    // Exportar reporte de ventas a CSV
    public function exportarVentas(Request $request)
    {
        $query = Venta::with(['usuario', 'cliente']);
        
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }
        
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        
        $ventas = $query->orderBy('created_at', 'desc')->get();
        
        $filename = "reporte_ventas_" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fputcsv($handle, ['N° Venta', 'Cliente', 'Total', 'Método Pago', 'Estado', 'Fecha']);
        
        foreach ($ventas as $venta) {
            fputcsv($handle, [
                $venta->nro_venta,
                $venta->cliente->nombres ?? $venta->usuario->email ?? 'N/A',
                $venta->total,
                $venta->metodo_pago ?? 'N/A',
                $venta->estado,
                $venta->created_at->format('d/m/Y H:i')
            ]);
        }
        
        fclose($handle);
        exit;
    }
    
    // Exportar reporte de ventas a PDF
    public function exportarPDF(Request $request)
    {
        $query = Venta::with(['usuario', 'cliente']);
        
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }
        
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        
        $ventas = $query->orderBy('created_at', 'desc')->get();
        
        if ($ventas->isEmpty()) {
            return back()->with('error', 'No hay ventas para exportar');
        }
        
        $totales = [
            'cantidad' => $ventas->count(),
            'total' => $ventas->sum('total'),
            'promedio' => $ventas->avg('total') ?? 0
        ];
        
        $filtros = [
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'estado' => $request->estado
        ];
        
        $pdf = Pdf::loadView('admin.reportes.ventas_pdf', compact('ventas', 'totales', 'filtros'));
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOptions(['defaultFont' => 'sans-serif', 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
        
        return $pdf->download('reporte_ventas_' . date('Y-m-d') . '.pdf');
    }
    
    // Reporte de productos más vendidos
    public function productos(Request $request)
    {
        $query = DB::table('detalle_venta')
            ->join('producto_variante', 'detalle_venta.cod_producto_variante', '=', 'producto_variante.id')
            ->join('producto', 'producto_variante.cod_producto', '=', 'producto.cod_producto')
            ->select(
                'producto.cod_producto',
                'producto.nombre as producto_nombre',
                DB::raw('SUM(detalle_venta.cantidad) as total_vendido'),
                DB::raw('SUM(detalle_venta.cantidad * detalle_venta.precio) as total_recaudado')
            )
            ->groupBy('producto.cod_producto', 'producto.nombre')
            ->orderBy('total_vendido', 'desc');
        
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('detalle_venta.created_at', '>=', $request->fecha_inicio);
        }
        
        if ($request->filled('fecha_fin')) {
            $query->whereDate('detalle_venta.created_at', '<=', $request->fecha_fin);
        }
        
        $productos = $query->paginate(20);
        
        return view('admin.reportes.productos', compact('productos'));
    }
    
    // Clientes que más productos han comprado
    public function topClientes()
    {
        $topClientes = DB::table('venta')
            ->join('cliente', 'venta.ci_cliente', '=', 'cliente.ci')
            ->join('detalle_venta', 'venta.nro_venta', '=', 'detalle_venta.nro_venta')
            ->select(
                'cliente.nombres',
                'cliente.ap_paterno',
                'cliente.ci',
                DB::raw('SUM(detalle_venta.cantidad) as total_productos')
            )
            ->where('venta.estado', 'completado')
            ->groupBy('cliente.ci', 'cliente.nombres', 'cliente.ap_paterno')
            ->orderBy('total_productos', 'desc')
            ->limit(3)
            ->get();
        
        return view('admin.reportes.top_clientes', compact('topClientes'));
    }
    
    // Datos para el gráfico (API)
    public function graficoTopClientes()
    {
        $data = DB::table('venta')
            ->join('cliente', 'venta.ci_cliente', '=', 'cliente.ci')
            ->join('detalle_venta', 'venta.nro_venta', '=', 'detalle_venta.nro_venta')
            ->select(
                DB::raw("CONCAT(cliente.nombres, ' ', COALESCE(cliente.ap_paterno, '')) as nombre_completo"),
                DB::raw('SUM(detalle_venta.cantidad) as total_productos')
            )
            ->where('venta.estado', 'completado')
            ->groupBy('cliente.ci', 'cliente.nombres', 'cliente.ap_paterno')
            ->orderBy('total_productos', 'desc')
            ->limit(3)
            ->get();
        
        return response()->json($data);
    }
    // Top Sucursales con más ventas
public function topSucursales()
{
    $topSucursales = DB::table('detalle_sucursal')
        ->join('sucursal', 'detalle_sucursal.cod_sucursal', '=', 'sucursal.cod_sucursal')
        ->join('producto_variante', 'detalle_sucursal.cod_producto_variante', '=', 'producto_variante.id')
        ->join('detalle_venta', 'producto_variante.id', '=', 'detalle_venta.cod_producto_variante')
        ->select(
            'sucursal.cod_sucursal',
            'sucursal.nombre as sucursal_nombre',
            'sucursal.direccion',
            DB::raw('SUM(detalle_venta.cantidad) as total_productos_vendidos'),
            DB::raw('COUNT(DISTINCT detalle_venta.nro_venta) as total_ventas')
        )
        ->where('detalle_venta.created_at', '>=', DB::raw("NOW() - INTERVAL '30 days'"))
        ->groupBy('sucursal.cod_sucursal', 'sucursal.nombre', 'sucursal.direccion')
        ->orderBy('total_productos_vendidos', 'desc')
        ->limit(3)
        ->get();
    
    // Si no hay datos en los últimos 30 días, traer todos
    if($topSucursales->isEmpty()) {
        $topSucursales = DB::table('detalle_sucursal')
            ->join('sucursal', 'detalle_sucursal.cod_sucursal', '=', 'sucursal.cod_sucursal')
            ->join('producto_variante', 'detalle_sucursal.cod_producto_variante', '=', 'producto_variante.id')
            ->join('detalle_venta', 'producto_variante.id', '=', 'detalle_venta.cod_producto_variante')
            ->select(
                'sucursal.cod_sucursal',
                'sucursal.nombre as sucursal_nombre',
                'sucursal.direccion',
                DB::raw('SUM(detalle_venta.cantidad) as total_productos_vendidos'),
                DB::raw('COUNT(DISTINCT detalle_venta.nro_venta) as total_ventas')
            )
            ->groupBy('sucursal.cod_sucursal', 'sucursal.nombre', 'sucursal.direccion')
            ->orderBy('total_productos_vendidos', 'desc')
            ->limit(3)
            ->get();
    }
    
    return view('admin.reportes.top_sucursales', compact('topSucursales'));
}

// Datos para el gráfico de sucursales
public function graficoTopsucursales()
{
    $data = DB::table('detalle_sucursal')
        ->join('sucursal', 'detalle_sucursal.cod_sucursal', '=', 'sucursal.cod_sucursal')
        ->join('producto_variante', 'detalle_sucursal.cod_producto_variante', '=', 'producto_variante.id')
        ->join('detalle_venta', 'producto_variante.id', '=', 'detalle_venta.cod_producto_variante')
        ->select(
            'sucursal.nombre as sucursal_nombre',
            DB::raw('SUM(detalle_venta.cantidad) as total_productos_vendidos')
        )
        ->groupBy('sucursal.cod_sucursal', 'sucursal.nombre')
        ->orderBy('total_productos_vendidos', 'desc')
        ->limit(3)
        ->get();
    
    return response()->json($data);
}
}