@extends('layouts.admin')

@section('title', 'Nueva Talla')

@section('header', 'Nueva Talla')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.tallas.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: S, M, L, XL, 28, 30, 32" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('admin.tallas.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection