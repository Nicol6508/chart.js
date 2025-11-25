@extends('layouts.app')

@section('title', 'Gráfico de Pokémon')

@section('content')
<div class="chart-container">
    <h2>Pokémon por Tipo (Datos desde PokeAPI)</h2>
    <div class="chart-wrapper">
        <canvas id="pokemonChart" width="400" height="200"></canvas>
    </div>
    <button id="refreshBtn" class="btn">Actualizar Datos</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('pokemonChart').getContext('2d');
    let pokemonChart;

    function loadPokemonData() {
        // Mostrar loading
        document.getElementById('refreshBtn').textContent = 'Cargando...';
        document.getElementById('refreshBtn').disabled = true;

        axios.get('{{ route("api.pokemon.data") }}')
            .then(function(response) {
                if (response.data.success) {
                    updateChart(response.data.labels, response.data.data);
                } else {
                    alert('Error al cargar datos: ' + response.data.error);
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
                alert('Error al cargar datos de Pokémon');
            })
            .finally(function() {
                document.getElementById('refreshBtn').textContent = 'Actualizar Datos';
                document.getElementById('refreshBtn').disabled = false;
            });
    }

    function updateChart(labels, data) {
        if (pokemonChart) {
            pokemonChart.destroy();
        }

        // Generar colores aleatorios
        const backgroundColors = labels.map(() => 
            `rgba(${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, 0.7)`
        );

        pokemonChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cantidad de Pokémon',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(color => color.replace('0.7', '1')),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Distribución de Pokémon por Tipo'
                    },
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Cantidad de Pokémon'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Tipos de Pokémon'
                        }
                    }
                }
            }
        });
    }

    // Cargar datos iniciales
    loadPokemonData();

    // Event listener para el botón de actualizar
    document.getElementById('refreshBtn').addEventListener('click', loadPokemonData);
});
</script>
@endsection