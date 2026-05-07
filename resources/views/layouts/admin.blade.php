<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin PISADA URBANA - @yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    @stack('styles')
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="bg-dark text-white vh-100 p-3" style="width: 280px;">
        <div class="text-center mb-4">
            <i class="bi bi-shoe-print fs-1"></i>
            <h4>PISADA URBANA</h4>
            <small class="text-muted">Panel Administrativo</small>
        </div>
        
        <!-- BOTÓN VOLVER AL INICIO -->
        <a href="{{ url('/') }}" class="btn btn-outline-light w-100 mb-3">
            <i class="bi bi-house-door"></i> Volver al Inicio
        </a>
        
        <hr>
        <nav class="nav flex-column">
            <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link text-white" href="{{ route('admin.productos.index') }}">
                <i class="bi bi-box-seam"></i> Productos
            </a>
            <a class="nav-link text-white" href="{{ route('admin.usuarios.index') }}">
                <i class="bi bi-people"></i> Usuarios
            </a>
            <a class="nav-link text-white" href="{{ route('admin.pedidos.index') }}">
                <i class="bi bi-truck"></i> Pedidos
            </a>
            <hr>
            <a class="nav-link text-white" href="{{ route('admin.categorias.index') }}">
                <i class="bi bi-tags"></i> Categorías
            </a>
            <a class="nav-link text-white" href="{{ route('admin.marcas.index') }}">
                <i class="bi bi-building"></i> Marcas
            </a>
            <a class="nav-link text-white" href="{{ route('admin.tallas.index') }}">
                <i class="bi bi-rulers"></i> Tallas
            </a>
            <a class="nav-link text-white" href="{{ route('admin.colores.index') }}">
                <i class="bi bi-palette"></i> Colores
            </a>
            <hr>
            <a class="nav-link text-white" href="{{ route('admin.stock.index') }}">
                <i class="bi bi-clipboard-data"></i> Stock
            </a>
            <a class="nav-link text-white" href="{{ route('admin.reportes.ventas') }}">
                <i class="bi bi-graph-up"></i> Reportes
            </a>
        </nav>
        <hr>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger w-100" type="submit">
                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
            </button>
        </form>
    </div>
    
    <!-- CONTENIDO -->
    <div class="flex-grow-1">
        <nav class="navbar navbar-light bg-light border-bottom px-4">
            <div>
                <h5 class="mb-0">@yield('header', 'Panel de Control')</h5>
            </div>
            <div>
                <span class="badge bg-primary">{{ Auth::user()->email ?? 'Admin' }}</span>
            </div>
        </nav>
        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>