@extends('layouts.admin')

@section('title', 'Nueva Marca')

@section('header', 'Nueva Marca')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.marcas.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('admin.marcas.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection