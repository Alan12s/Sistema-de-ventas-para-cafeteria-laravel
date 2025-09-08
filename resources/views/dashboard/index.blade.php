@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header con animación -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="welcome-header text-center animate__animated animate__fadeInDown">
                <h1 class="display-4 fw-bold text-gradient mb-2">
                    <i class="bi bi-speedometer2 me-3"></i>Dashboard Principal
                </h1>
                <p class="lead text-muted">Gestiona tu negocio de manera eficiente</p>
            </div>
        </div>
    </div>

    <!-- Tarjetas principales con animación escalonada -->
    <div class="row mb-5 g-4">
        <!-- TARJETA: Productos -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card shadow-hover border-0 rounded-4 bg-gradient-primary text-white animate__animated animate__fadeInUp" 
                 style="animation-delay: 0.1s;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <!-- Decoración de fondo -->
                    <div class="card-decoration"></div>
                    
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="feature-icon">
                            <i class="bi bi-box-seam fs-1"></i>
                        </div>
                        <div class="stats-number">
                            <span class="badge bg-light text-primary rounded-pill">
                                {{ $totalProductos ?? '150' }} <!-- EJEMPLO: Total de productos -->
                            </span>
                        </div>
                    </div>
                    
                    <h5 class="card-title fw-bold mb-2">Productos</h5>
                    <p class="card-text opacity-90 mb-3">Administrar inventario</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('productos.index') }}" 
                           class="btn btn-light btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-arrow-right me-1"></i>Gestionar
                        </a>
                        <small class="opacity-75">+12% este mes</small> <!-- EJEMPLO: Crecimiento -->
                    </div>
                </div>
            </div>
        </div>

        <!-- TARJETA: Ventas -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card shadow-hover border-0 rounded-4 bg-gradient-success text-white animate__animated animate__fadeInUp" 
                 style="animation-delay: 0.2s;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="card-decoration"></div>
                    
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="feature-icon">
                            <i class="bi bi-cash-stack fs-1"></i>
                        </div>
                        <div class="stats-number">
                            <span class="badge bg-light text-success rounded-pill">
                                ${{ number_format($ventasHoy ?? 2500, 0) }} <!-- EJEMPLO: Ventas del día -->
                            </span>
                        </div>
                    </div>
                    
                    <h5 class="card-title fw-bold mb-2">Ventas</h5>
                    <p class="card-text opacity-90 mb-3">Registrar transacciones</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('ventas.index') }}" 
                           class="btn btn-light btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-arrow-right me-1"></i>Vender
                        </a>
                        <small class="opacity-75">+8% hoy</small> <!-- EJEMPLO: Crecimiento diario -->
                    </div>
                </div>
            </div>
        </div>

        <!-- TARJETA: Mesas -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card shadow-hover border-0 rounded-4 bg-gradient-warning text-white animate__animated animate__fadeInUp" 
                 style="animation-delay: 0.3s;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="card-decoration"></div>
                    
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="feature-icon">
                            <i class="bi bi-grid-3x3-gap-fill fs-1"></i>
                        </div>
                        <div class="stats-number">
                            <span class="badge bg-light text-warning rounded-pill">
                                {{ $mesasOcupadas ?? '8' }}/{{ $totalMesas ?? '15' }} <!-- EJEMPLO: Ocupación -->
                            </span>
                        </div>
                    </div>
                    
                    <h5 class="card-title fw-bold mb-2">Mesas</h5>
                    <p class="card-text opacity-90 mb-3">Control de ocupación</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('mesas.index') }}" 
                           class="btn btn-light btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-arrow-right me-1"></i>Administrar
                        </a>
                        <small class="opacity-75">53% ocupadas</small> <!-- EJEMPLO: Porcentaje -->
                    </div>
                </div>
            </div>
        </div>

        <!-- TARJETA: Tickets -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card shadow-hover border-0 rounded-4 bg-gradient-info text-white animate__animated animate__fadeInUp" 
                 style="animation-delay: 0.4s;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="card-decoration"></div>
                    
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="feature-icon">
                            <i class="bi bi-ticket-perforated-fill fs-1"></i>
                        </div>
                        <div class="stats-number">
                            <span class="badge bg-light text-info rounded-pill">
                                {{ $ticketsHoy ?? '45' }} <!-- EJEMPLO: Tickets generados hoy -->
                            </span>
                        </div>
                    </div>
                    
                    <h5 class="card-title fw-bold mb-2">Tickets</h5>
                    <p class="card-text opacity-90 mb-3">Historial de órdenes</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('tickets.index') }}" 
                           class="btn btn-light btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-arrow-right me-1"></i>Ver historial
                        </a>
                        <small class="opacity-75">Hoy</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de gráficos -->
    <div class="row g-4">
        <!-- GRÁFICO: Estadísticas de ventas -->
        <div class="col-lg-8">
            <div class="card chart-card shadow-sm border-0 rounded-4 animate__animated animate__fadeInLeft">
                <div class="card-header bg-transparent border-0 p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title mb-1 fw-bold">
                                <i class="bi bi-bar-chart-fill text-primary me-2"></i>
                                Estadísticas de Ventas
                            </h5>
                            <p class="text-muted mb-0 small">Rendimiento mensual</p>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                Este año
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Este mes</a></li>
                                <li><a class="dropdown-item" href="#">Últimos 6 meses</a></li>
                                <li><a class="dropdown-item" href="#">Este año</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <canvas id="ventasChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- GRÁFICO: Distribución de productos -->
        <div class="col-lg-4">
            <div class="card chart-card shadow-sm border-0 rounded-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-transparent border-0 p-4">
                    <h5 class="card-title mb-1 fw-bold">
                        <i class="bi bi-pie-chart-fill text-success me-2"></i>
                        Productos Populares
                    </h5>
                    <p class="text-muted mb-0 small">Distribución por categoría</p>
                </div>
                <div class="card-body p-4">
                    <canvas id="productosChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== PRINCIPIOS SOLID: Single Responsibility - Estilos separados por funcionalidad ===== */

/* Gradientes reutilizables */
.bg-gradient-primary { background: linear-gradient(135deg, #007bff, #0056b3) !important; }
.bg-gradient-success { background: linear-gradient(135deg, #28a745, #1e7e34) !important; }
.bg-gradient-warning { background: linear-gradient(135deg, #ffc107, #e0a800) !important; }
.bg-gradient-info { background: linear-gradient(135deg, #17a2b8, #117a8b) !important; }

/* Animaciones y efectos hover */
.dashboard-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
}

.shadow-hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

/* Decoraciones de tarjetas */
.card-decoration {
    position: absolute;
    top: -20px;
    right: -20px;
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    z-index: 1;
}

/* Iconos de características */
.feature-icon {
    opacity: 0.9;
    transition: transform 0.3s ease;
}

.dashboard-card:hover .feature-icon {
    transform: scale(1.1);
}

/* Header de bienvenida */
.welcome-header .text-gradient {
    background: linear-gradient(135deg, #007bff, #28a745);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Tarjetas de gráficos */
.chart-card {
    transition: transform 0.3s ease;
}

.chart-card:hover {
    transform: translateY(-2px);
}

/* Responsive improvements */
@media (max-width: 768px) {
    .dashboard-card {
        margin-bottom: 1rem;
    }
    
    .welcome-header h1 {
        font-size: 2rem;
    }
}
</style>
@endsection

@push('scripts')
<!-- Animate.css para animaciones -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ===== PRINCIPIOS SOLID: Single Responsibility - Configuración de gráficos separada =====
    
    // CONFIGURACIÓN: Datos de ejemplo - Cambiar por datos reales de la base de datos
    const DATOS_VENTAS = {
        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'], // CAMBIAR: Por meses dinámicos
        ventas: [1200, 1900, 3000, 2500, 2200, 3200], // CAMBIAR: Por $ventasPorMes desde controller
        ventasAnteriores: [1000, 1500, 2200, 2000, 1800, 2500] // CAMBIAR: Por $ventasAnoAnterior
    };

    const DATOS_PRODUCTOS = {
        labels: ['Bebidas', 'Platos Principales', 'Postres', 'Aperitivos'], // CAMBIAR: Por $categorias
        cantidades: [35, 45, 15, 25], // CAMBIAR: Por $productosPorCategoria
        colores: ['#007bff', '#28a745', '#ffc107', '#17a2b8']
    };

    // GRÁFICO DE VENTAS: Configuración responsiva con gradientes
    const ctxVentas = document.getElementById('ventasChart').getContext('2d');
    new Chart(ctxVentas, {
        type: 'line',
        data: {
            labels: DATOS_VENTAS.labels,
            datasets: [{
                label: 'Ventas 2024', // CAMBIAR: Por año dinámico
                data: DATOS_VENTAS.ventas,
                backgroundColor: 'rgba(0,123,255,0.1)',
                borderColor: '#007bff',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#007bff',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6
            }, {
                label: 'Ventas 2023', // CAMBIAR: Por año anterior dinámico
                data: DATOS_VENTAS.ventasAnteriores,
                backgroundColor: 'rgba(108,117,125,0.1)',
                borderColor: '#6c757d',
                borderWidth: 2,
                fill: false,
                tension: 0.4,
                borderDash: [5, 5]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { usePointStyle: true }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.1)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // GRÁFICO DE PRODUCTOS: Dona con hover effects
    const ctxProductos = document.getElementById('productosChart').getContext('2d');
    new Chart(ctxProductos, {
        type: 'doughnut',
        data: {
            labels: DATOS_PRODUCTOS.labels,
            datasets: [{
                data: DATOS_PRODUCTOS.cantidades,
                backgroundColor: DATOS_PRODUCTOS.colores,
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });

    // ANIMACIONES: Inicialización escalonada de tarjetas
    document.addEventListener('DOMContentLoaded', function() {
        // Efecto de aparición suave para elementos
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observar tarjetas para animación de scroll
        document.querySelectorAll('.chart-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    });
</script>

@include('layouts.footer')
@extends('layouts.header')
@endpush