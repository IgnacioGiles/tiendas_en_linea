<h1>Productos</h1>

@foreach($productos as $p)
    <div>
        <h3>{{ $p->nombre }}</h3>
        <p>Precio: {{ $p->precio }}</p>
    </div>
@endforeach