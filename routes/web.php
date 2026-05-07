<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\VentaController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\MarcaController;
use App\Http\Controllers\Admin\TallaController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\SucursalController;

// ========== RUTAS PÚBLICAS ==========
Route::get('/', [ProductoController::class, 'index'])->name('inicio');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/buscar', [ProductoController::class, 'buscar'])->name('productos.buscar');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');

// ========== RUTAS DE AUTENTICACIÓN ==========
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
Route::post('/registro', [AuthController::class, 'registro']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== RUTAS PROTEGIDAS (requieren sesión) ==========
Route::middleware(['auth'])->group(function () {
    // Perfil
    Route::get('/perfil', [AuthController::class, 'perfil'])->name('perfil');
    Route::post('/perfil', [AuthController::class, 'actualizarPerfil'])->name('perfil.actualizar');
    
    // Carrito
   
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::post('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::get('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::get('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    
    // Ventas
  
Route::get('/pago', [VentaController::class, 'pago'])->name('pago');
Route::post('/pago/procesar', [VentaController::class, 'procesarPago'])->name('pago.procesar');
Route::get('/compra-exitosa/{nroVenta}', [VentaController::class, 'exito'])->name('venta.exito');
Route::get('/mis-compras', [VentaController::class, 'misCompras'])->name('mis-compras');
Route::get('/mis-compras/{id}', [VentaController::class, 'detalleCompra'])->name('venta.detalle');


});

// ========== RUTAS DE ADMINISTRACIÓN (CRUD completo) ==========
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // ========== PRODUCTOS (CRUD completo) ==========
    Route::resource('productos', AdminProductoController::class);
    
    // ========== CATÁLOGOS (CRUD completo) ==========
    Route::resource('categorias', CategoriaController::class);
    Route::resource('marcas', MarcaController::class);
    Route::resource('tallas', TallaController::class);
    Route::resource('colores', ColorController::class);
    Route::resource('sucursales', SucursalController::class);
    
    // ========== USUARIOS (CRUD completo) ==========
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->name('usuarios.show');
    Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    
    // Acciones adicionales para usuarios
    Route::post('/usuarios/{id}/cambiar-rol', [UsuarioController::class, 'cambiarRol'])->name('usuarios.cambiar-rol');
    Route::post('/usuarios/{id}/estado', [UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');
    Route::post('/usuarios/{id}/reset-password', [UsuarioController::class, 'resetearPassword'])->name('usuarios.reset-password');
    
    // ========== PEDIDOS ==========
    Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/{id}', [PedidoController::class, 'show'])->name('pedidos.show');
    Route::put('/pedidos/{id}/estado', [PedidoController::class, 'actualizarEstado'])->name('pedidos.estado');
    Route::post('/pedidos/{id}/cancelar', [PedidoController::class, 'cancelar'])->name('pedidos.cancelar');
    
    // ========== STOCK ==========
  // Stock
Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
Route::get('/stock/bajo', [StockController::class, 'stockBajo'])->name('stock.bajo');
Route::get('/stock/exportar', [StockController::class, 'exportar'])->name('stock.exportar');
Route::get('/stock/{id}/editar', [StockController::class, 'edit'])->name('stock.edit');
Route::put('/stock/{id}', [StockController::class, 'update'])->name('stock.update');
    // ========== REPORTES ==========
   // Reportes
Route::get('/reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
Route::get('/reportes/ventas/exportar', [ReporteController::class, 'exportarVentas'])->name('reportes.ventas.exportar');
Route::get('/reportes/ventas/comprobante/{nroVenta}', [ReporteController::class, 'descargarComprobante'])->name('reportes.comprobante');
Route::get('/reportes/ventas/pdf', [ReporteController::class, 'exportarPDF'])->name('reportes.ventas.pdf');
Route::get('/reportes/productos', [ReporteController::class, 'productos'])->name('reportes.productos');
Route::get('/reportes/top-clientes', [ReporteController::class, 'topClientes'])->name('reportes.top.clientes');
Route::get('/reportes/grafico-top', [ReporteController::class, 'graficoTopClientes'])->name('reportes.grafico.top');
// Sucursales
Route::get('/reportes/top-sucursales', [ReporteController::class, 'topSucursales'])->name('reportes.top.sucursales');
Route::get('/reportes/grafico-top-sucursales', [ReporteController::class, 'graficoTopsucursales'])->name('reportes.grafico.top.sucursales');

});