<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PISADA URBANA - @yield('title', 'Calzado Urbano')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    @stack('styles')
</head>
<body>

<!-- HEADER SUPERIOR -->
<header class="bg-dark text-white py-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-shoe-print fs-1 me-2"></i>
                    <h1 class="h3 mb-0">PISADA URBANA</h1>
                </div>
            </div>
            <div class="col-md-6">
                <form action="{{ route('productos.buscar') }}" method="GET" class="d-flex">
                    <input type="search" name="q" class="form-control" placeholder="Buscar productos..." value="{{ request('q') }}">
                    <button type="submit" class="btn btn-outline-light ms-2">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
            <div class="col-md-3">
                <div class="d-flex justify-content-end gap-2">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->email }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('perfil') }}">
                                    <i class="bi bi-person"></i> Mi Perfil
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('mis-compras') }}">
                                    <i class="bi bi-bag"></i> Mis Compras
                                </a></li>
                                @if(Auth::user()->rol === 'admin')
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2"></i> Panel Admin
                                    </a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light">
                            <i class="bi bi-box-arrow-in-right"></i> Ingresar
                        </a>
                        <a href="{{ route('registro') }}" class="btn btn-primary">
                            <i class="bi bi-person-plus"></i> Registrarse
                        </a>
                    @endauth
                    
                    <a href="{{ route('carrito.index') }}" class="btn btn-outline-light position-relative">
                        <i class="bi bi-cart fs-5"></i>
                        @if(session('carrito_count', 0) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ session('carrito_count') }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- MENÚ NAVEGACIÓN -->
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('inicio') }}">
                        <i class="bi bi-house"></i> INICIO
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('productos.index') }}">
                        <i class="bi bi-grid"></i> PRODUCTOS
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('carrito.index') }}">
                        <i class="bi bi-cart"></i> CARRITO
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('pago') }}">
                        <i class="bi bi-credit-card"></i> PAGAR
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CONTENIDO PRINCIPAL CON FILTRO LATERAL -->
<div class="container-fluid mt-3">
    <div class="row">
 <!-- FILTRO LATERAL IZQUIERDO -->
<aside class="col-md-3 col-lg-2 mb-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtrar</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('productos.index') }}" method="GET" id="filtroForm">
                <!-- Categoría -->
                <div class="mb-3">
                    <label class="fw-bold"><i class="bi bi-tags"></i> Categoría</label>
                    <select name="categoria" class="form-select form-select-sm">
                        <option value="">Todas</option>
                        @foreach($categorias ?? [] as $cat)
                            <option value="{{ $cat->cod_categoria }}" {{ request('categoria') == $cat->cod_categoria ? 'selected' : '' }}>
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Marca -->
                <div class="mb-3">
                    <label class="fw-bold"><i class="bi bi-building"></i> Marca</label>
                    @foreach($marcas ?? [] as $marca)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="marcas[]" value="{{ $marca->cod_marca }}" 
                                id="marca{{ $marca->cod_marca }}" 
                                {{ in_array($marca->cod_marca, request('marcas', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="marca{{ $marca->cod_marca }}">
                                {{ $marca->nombre }}
                            </label>
                        </div>
                    @endforeach
                </div>
                
                <!-- Género -->
                <div class="mb-3">
                    <label class="fw-bold"><i class="bi bi-gender-ambiguous"></i> Género</label>
                    @foreach($generos ?? [] as $genero)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genero" value="{{ $genero->cod_genero }}"
                                id="genero{{ $genero->cod_genero }}" 
                                {{ request('genero') == $genero->cod_genero ? 'checked' : '' }}>
                            <label class="form-check-label" for="genero{{ $genero->cod_genero }}">
                                {{ $genero->nombre }}
                            </label>
                        </div>
                    @endforeach
                </div>
                
                <!-- Precio -->
                <div class="mb-3">
                    <label class="fw-bold"><i class="bi bi-currency-dollar"></i> Precio</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="precio_min" class="form-control form-control-sm" 
                                placeholder="Min" value="{{ request('precio_min') }}">
                        </div>
                        <div class="col-6">
                            <input type="number" name="precio_max" class="form-control form-control-sm" 
                                placeholder="Max" value="{{ request('precio_max') }}">
                        </div>
                    </div>
                </div>
                
                <!-- Botones -->
                <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">
                    <i class="bi bi-search"></i> Filtrar
                </button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-sm w-100">
                    <i class="bi bi-eraser"></i> Limpiar
                </a>
            </form>
        </div>
    </div>
</aside>
        
        <!-- CONTENIDO PRINCIPAL -->
        <main class="col-md-9 col-lg-10">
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
        </main>
    </div>
</div>

<!-- PIE DE PÁGINA -->
<footer class="bg-dark text-white text-center py-4 mt-5">
    <div class="container">
        <p class="mb-2">&copy; {{ date('Y') }} PISADA URBANA - Calzado urbano de calidad</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
            <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
            <a href="#" class="text-white"><i class="bi bi-whatsapp fs-5"></i></a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>