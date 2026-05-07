<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\ProductoVariante;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Genero;
use App\Models\Industria;
use App\Models\Talla;
use App\Models\Color;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with(['categoria', 'marca']);
        
        if ($request->filled('buscar')) {
            $query->where('nombre', 'LIKE', "%{$request->buscar}%");
        }
        
        if ($request->filled('categoria')) {
            $query->where('cod_categoria', $request->categoria);
        }
        
        $productos = $query->orderBy('cod_producto', 'desc')->paginate(15);
        $categorias = Categoria::all();
        
        return view('admin.productos.index', compact('productos', 'categorias'));
    }
    
    public function create()
    {
        $categorias = Categoria::all();
        $marcas = Marca::all();
        $generos = Genero::all();
        $industrias = Industria::all();
        $tallas = Talla::all();
        $colores = Color::all();
        
        return view('admin.productos.create', compact('categorias', 'marcas', 'generos', 'industrias', 'tallas', 'colores'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|string|max:255',
            'cod_categoria' => 'nullable|exists:categoria,cod_categoria',
            'cod_marca' => 'nullable|exists:marca,cod_marca',
            'cod_genero' => 'nullable|exists:genero,cod_genero',
            'stock' => 'nullable|integer|min:0',
            'sku' => 'nullable|string|max:100',
        ]);
        
        DB::beginTransaction();
        
        try {
            $producto = Producto::create([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'imagen' => $request->imagen,
                'precio' => $request->precio,
                'costo' => $request->costo ?? 0,
                'cod_categoria' => $request->cod_categoria,
                'cod_marca' => $request->cod_marca,
                'cod_industria' => $request->cod_industria,
                'cod_genero' => $request->cod_genero,
                'estado' => $request->has('estado')
            ]);
            
            ProductoVariante::create([
                'cod_producto' => $producto->cod_producto,
                'stock' => $request->stock ?? 10,
                'sku' => $request->sku ?? 'SKU-' . $producto->cod_producto,
                'precio_extra' => 0
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.productos.index')->with('success', 'Producto creado correctamente');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear producto: ' . $e->getMessage());
        }
    }
    
    public function show($id)
    {
        $producto = Producto::with(['categoria', 'marca', 'genero', 'industria', 'variantes.talla', 'variantes.color'])
            ->findOrFail($id);
        
        return view('admin.productos.show', compact('producto'));
    }
    
    public function edit($id)
    {
        $producto = Producto::with('variantes')->findOrFail($id);
        $categorias = Categoria::all();
        $marcas = Marca::all();
        $generos = Genero::all();
        $industrias = Industria::all();
        $tallas = Talla::all();
        $colores = Color::all();
        
        return view('admin.productos.edit', compact('producto', 'categorias', 'marcas', 'generos', 'industrias', 'tallas', 'colores'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|string|max:255',
            'cod_categoria' => 'nullable|exists:categoria,cod_categoria',
            'cod_marca' => 'nullable|exists:marca,cod_marca',
            'cod_genero' => 'nullable|exists:genero,cod_genero',
            'variantes' => 'nullable|array',
            'nuevas_variantes' => 'nullable|array'
        ]);
        
        $producto = Producto::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            // Actualizar producto
            $producto->update([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'imagen' => $request->imagen,
                'precio' => $request->precio,
                'costo' => $request->costo ?? 0,
                'cod_categoria' => $request->cod_categoria,
                'cod_marca' => $request->cod_marca,
                'cod_industria' => $request->cod_industria,
                'cod_genero' => $request->cod_genero,
                'estado' => $request->has('estado')
            ]);
            
            // Actualizar variantes existentes
            $idsActuales = [];
            
            if ($request->has('variantes')) {
                foreach ($request->variantes as $varianteData) {
                    if (isset($varianteData['id']) && !empty($varianteData['id'])) {
                        $variante = ProductoVariante::find($varianteData['id']);
                        if ($variante && $variante->cod_producto == $producto->cod_producto) {
                            $variante->update([
                                'sku' => $varianteData['sku'] ?? 'SKU-' . $producto->cod_producto,
                                'cod_talla' => $varianteData['cod_talla'] ?? null,
                                'cod_color' => $varianteData['cod_color'] ?? null,
                                'stock' => $varianteData['stock'] ?? 0,
                                'precio_extra' => $varianteData['precio_extra'] ?? 0
                            ]);
                            $idsActuales[] = $variante->id;
                        }
                    }
                }
            }
            
            // Crear nuevas variantes
            if ($request->has('nuevas_variantes')) {
                foreach ($request->nuevas_variantes as $nuevaVariante) {
                    if (!empty($nuevaVariante['sku'])) {
                        ProductoVariante::create([
                            'cod_producto' => $producto->cod_producto,
                            'sku' => $nuevaVariante['sku'],
                            'cod_talla' => $nuevaVariante['cod_talla'] ?? null,
                            'cod_color' => $nuevaVariante['cod_color'] ?? null,
                            'stock' => $nuevaVariante['stock'] ?? 0,
                            'precio_extra' => $nuevaVariante['precio_extra'] ?? 0
                        ]);
                    }
                }
            }
            
            // Eliminar variantes que ya no existen
            if (!empty($idsActuales)) {
                ProductoVariante::where('cod_producto', $producto->cod_producto)
                    ->whereNotIn('id', $idsActuales)
                    ->delete();
            }
            
            DB::commit();
            
            return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado correctamente');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al actualizar producto: ' . $e->getMessage());
        }
    }
    
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        
        $tieneVentas = DetalleVenta::whereHas('variante', function($q) use ($id) {
            $q->where('cod_producto', $id);
        })->exists();
        
        if ($tieneVentas) {
            return back()->with('error', 'No se puede eliminar el producto porque tiene ventas asociadas');
        }
        
        ProductoVariante::where('cod_producto', $id)->delete();
        $producto->delete();
        
        return redirect()->route('admin.productos.index')->with('success', 'Producto eliminado correctamente');
    }
}