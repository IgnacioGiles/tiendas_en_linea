@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8">👤 Mi Perfil</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Datos personales -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Datos personales</h2>
            
            <form action="{{ route('perfil.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Nombres</label>
                        <input type="text" name="nombres" value="{{ $usuario->cliente->nombres }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Ap. Paterno</label>
                        <input type="text" name="apPaterno" value="{{ $usuario->cliente->apPaterno }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Ap. Materno</label>
                    <input type="text" name="apMaterno" value="{{ $usuario->cliente->apMaterno }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Cédula de Identidad</label>
                    <input type="text" value="{{ $usuario->cliente->ci }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Correo electrónico</label>
                    <input type="email" value="{{ $usuario->email }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Teléfono</label>
                        <input type="text" name="nroTelefono" value="{{ $usuario->cliente->nroTelefono }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Celular</label>
                        <input type="text" name="nroCelular" value="{{ $usuario->cliente->nroCelular }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    </div>
                </div>
                
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition-smooth">
                    Actualizar datos
                </button>
            </form>
        </div>
        
        <!-- Cambiar contraseña -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Cambiar contraseña</h2>
            
            <form action="{{ route('perfil.password') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Contraseña actual</label>
                    <input type="password" name="current_password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nueva contraseña</label>
                    <input type="password" name="password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Confirmar nueva contraseña</label>
                    <input type="password" name="password_confirmation" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>
                
                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition-smooth">
                    Cambiar contraseña
                </button>
            </form>
        </div>
    </div>
</div>
@endsection