@extends('layouts.app')

@section('title', 'Gráfico de Usuarios')

@section('content')
<div class="chart-container">
    <h2>Usuarios Registrados por Mes</h2>
    <div class="chart-wrapper">
        <canvas id="usersChart" width="400" height="200"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('usersChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($userData['labels']),
            datasets: [{
                label: 'Usuarios Registrados',
                data: @json($userData['data']),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Registro de Usuarios Mensual'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Cantidad de Usuarios'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Meses'
                    }
                }
            }
        }
    });
});
</script>
@endsection