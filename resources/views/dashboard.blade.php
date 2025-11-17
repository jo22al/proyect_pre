@extends('layouts.dashboard')

@section('title', 'Dashboard - La Suerte')

@section('content')
    <!-- Estadísticas principales -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Clientes</h3>
            <div class="number">{{ $totalClientes }}</div>
        </div>
        <div class="stat-card" style="border-left-color:var(--accent)">
            <h3>Sorteos Activos</h3>
            <div class="number" style="color:var(--accent)">{{ $totalSorteos }}</div>
        </div>
        <div class="stat-card" style="border-left-color:#10b981">
            <h3>Apuestas de Hoy</h3>
            <div class="number" style="color:#10b981">Q {{ number_format($totalApostadasHoy, 2) }}</div>
        </div>
        <div class="stat-card" style="border-left-color:#f59e0b">
            <h3>Ventas de Hoy</h3>
            <div class="number" style="color:#f59e0b">Q {{ number_format($totalVentas, 2) }}</div>
        </div>
    </div>

    <!-- Gráficos -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <!-- Gráfico Apuestas por día -->
        <div class="chart-container">
            <h3>Apuestas por Día</h3>
            <canvas id="chartApostasPorDia"></canvas>
        </div>

        <!-- Gráfico Ventas por Sorteo -->
        <div class="chart-container">
            <h3>Ventas por Sorteo</h3>
            <canvas id="chartVentasPorSorteo"></canvas>
        </div>
    </div>

    <script>
        // Gráfico de línea - Apuestas por día
        const ctxLinea = document.getElementById('chartApostasPorDia').getContext('2d');
        new Chart(ctxLinea, {
            type: 'line',
            data: {
                labels: @json($diasSemana),
                datasets: [{
                    label: 'Apuestas (Q)',
                    data: @json($apostasPorDia),
                    borderColor: '#06b6d4',
                    backgroundColor: 'rgba(6, 182, 212, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#06b6d4',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                        },
                        ticks: {
                            color: '#9aa8b2'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            color: '#9aa8b2'
                        }
                    }
                }
            }
        });

        // Gráfico de barras - Ventas por sorteo
        const ctxBarras = document.getElementById('chartVentasPorSorteo').getContext('2d');
        new Chart(ctxBarras, {
            type: 'bar',
            data: {
                labels: @json($sorteoNames),
                datasets: [{
                    label: 'Ventas (Q)',
                    data: @json($sorteosData),
                    backgroundColor: '#06b6d4',
                    borderColor: '#0ea5a4',
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                        },
                        ticks: {
                            color: '#9aa8b2'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            color: '#9aa8b2'
                        }
                    }
                }
            }
        });
    </script>
@endsection
