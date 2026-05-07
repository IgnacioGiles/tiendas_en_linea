@extends('layouts.admin')

@section('title', 'Top Clientes')

@section('header', 'Top 3 Clientes - Más Productos Comprados')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Ranking de Clientes</h5>
            </div>
            <div class="card-body">
                <!-- Tabla de ranking -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 10%;">Posición</th>
                                <th style="width: 20%;">CI</th>
                                <th style="width: 50%;">Nombre Completo</th>
                                <th style="width: 20%;">Total Productos Comprados</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topClientes as $index => $cliente)
                            <tr @if($index == 0) class="table-warning" @endif>
                                <td class="text-center">
                                    @if($index == 0)
                                        <span class="fw-bold fs-4">🥇 1°</span>
                                    @elseif($index == 1)
                                        <span class="fw-bold fs-4">🥈 2°</span>
                                    @else
                                        <span class="fw-bold fs-4">🥉 3°</span>
                                    @endif
                                </div>
                                <td class="text-center"><strong>{{ $cliente->ci }}</strong></div>
                                <td>
                                    <strong>{{ $cliente->nombres }}</strong> {{ $cliente->ap_paterno ?? '' }}
                                </div>
                                <td class="text-center">
                                    <span class="badge bg-primary fs-6 px-3 py-2">{{ $cliente->total_productos }}</span> unidades
                                </div>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Gráfico de barras -->
                <div class="mt-5">
                    <h5 class="text-center mb-3">📊 Gráfico de Productos Comprados por Cliente</h5>
                    <canvas id="topClientesChart" style="width: 100%; height: 400px;"></canvas>
                </div>
                
                <!-- Botón volver -->
                <div class="mt-4 text-center">
                    <a href="{{ route('admin.reportes.ventas') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Reportes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('{{ route("admin.reportes.grafico.top") }}')
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('topClientesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(item => item.nombre_completo),
                        datasets: [{
                            label: 'Cantidad de Productos Comprados',
                            data: data.map(item => item.total_productos),
                            backgroundColor: ['#ffc107', '#c0c0c0', '#cd7f32'],
                            borderColor: '#1e3c72',
                            borderWidth: 2,
                            borderRadius: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Top 3 Clientes con más productos comprados',
                                font: {
                                    size: 18,
                                    weight: 'bold'
                                }
                            },
                            legend: {
                                position: 'top',
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Cantidad de Productos',
                                    font: {
                                        weight: 'bold',
                                        size: 14
                                    }
                                },
                                grid: {
                                    color: '#e9ecef'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Clientes',
                                    font: {
                                        weight: 'bold',
                                        size: 14
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('topClientesChart').innerHTML = '<div class="alert alert-danger">Error al cargar el gráfico</div>';
            });
    });
</script>
@endsection