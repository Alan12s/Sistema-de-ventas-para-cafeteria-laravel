<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cafetería')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --bg-light: #f8f9fa;
            --text-light: #212529;
            --card-bg-light: #ffffff;
            --border-light: #dee2e6;
            --header-bg-light: #ffffff;
        }
        
        [data-bs-theme="dark"] {
            --primary-color: #1a252f;
            --secondary-color: #2c3e50;
            --accent-color: #5dade2;
            --bg-light: #1a1a1a;
            --text-light: #ffffff;
            --card-bg-light: #2d2d2d;
            --border-light: #404040;
            --header-bg-light: #2d2d2d;
        }
        
        body {
            background-color: var(--bg-light);
            color: var(--text-light);
            transition: all 0.3s ease;
        }
        
        #sidebar-wrapper {
            min-height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 2px 0 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transform: translateX(0);
        }
        
        #sidebar-wrapper.collapsed {
            transform: translateX(-100%);
        }
        
        .sidebar-heading {
            background: rgba(0,0,0,0.3);
            color: white;
            padding: 1.5rem 1rem;
            font-size: 1.4rem;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .nav-item {
            margin: 0.3rem 1rem;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            padding: 1rem 1.2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 500;
            border: 2px solid transparent;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white !important;
            transform: translateX(8px);
            border-color: rgba(255,255,255,0.2);
        }
        
        .nav-link.active {
            background: var(--accent-color);
            color: white !important;
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
            border-color: rgba(255,255,255,0.3);
        }
        
        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }
        
        #page-content-wrapper {
            background: var(--bg-light);
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        
        #page-content-wrapper.expanded {
            margin-left: 0;
        }
        
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            background: var(--card-bg-light);
            border: 1px solid var(--border-light);
        }
        
        [data-bs-theme="dark"] .stats-card {
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }
        
        [data-bs-theme="dark"] .stats-card:hover {
            box-shadow: 0 12px 35px rgba(0,0,0,0.4);
        }
        
        .chart-container {
            background: var(--card-bg-light);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: 1px solid var(--border-light);
        }
        
        [data-bs-theme="dark"] .chart-container {
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .header-custom {
            background: var(--header-bg-light) !important;
            border-bottom: 2px solid var(--border-light);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        [data-bs-theme="dark"] .header-custom {
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .theme-toggle {
            background: var(--accent-color);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .theme-toggle:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        
        .menu-toggle {
            background: var(--accent-color);
            border: none;
            color: white;
            padding: 0.6rem 1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        
        .menu-toggle:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            #sidebar-wrapper {
                transform: translateX(-100%);
                width: 280px;
            }
            
            #sidebar-wrapper.show {
                transform: translateX(0);
            }
            
            #page-content-wrapper {
                margin-left: 0;
            }
            
            .sidebar-heading {
                font-size: 1.2rem;
                padding: 1rem;
            }
            
            .nav-link {
                padding: 0.8rem 1rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 576px) {
            .container-fluid {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .stats-card {
                margin-bottom: 1rem;
            }
            
            .chart-container {
                padding: 1rem;
            }
        }
        
        /* Separador estilizado */
        .nav-separator {
            border-color: rgba(255,255,255,0.2) !important;
            margin: 1.5rem 1rem !important;
            border-width: 2px !important;
        }
        
        /* Animaciones adicionales */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .nav-item {
            animation: slideIn 0.3s ease forwards;
        }
        
        .nav-item:nth-child(1) { animation-delay: 0.1s; }
        .nav-item:nth-child(2) { animation-delay: 0.2s; }
        .nav-item:nth-child(3) { animation-delay: 0.3s; }
        .nav-item:nth-child(4) { animation-delay: 0.4s; }
        .nav-item:nth-child(5) { animation-delay: 0.5s; }
        .nav-item:nth-child(6) { animation-delay: 0.6s; }
        .nav-item:nth-child(7) { animation-delay: 0.7s; }
    </style>
</head>
<body data-bs-theme="light">
    <!-- Overlay para móvil -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    
    <div class="d-flex" id="wrapper">
        <!-- Menú lateral -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading text-center">
                <i class="bi bi-cup-hot-fill"></i>
                <span>Cafetería</span>
            </div>
            <nav class="navbar-nav">
                <div class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('productos.index') }}" class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Productos</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('ventas.index') }}" class="nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                        <i class="bi bi-cart-check"></i>
                        <span>Ventas</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('mesas.index') }}" class="nav-link {{ request()->routeIs('mesas.*') ? 'active' : '' }}">
                        <i class="bi bi-table"></i>
                        <span>Mesas</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('tickets.index') }}" class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i>
                        <span>Tickets</span>
                    </a>
                </div>
                
                <!-- Separador -->
                <hr class="nav-separator">
                
                <!-- Sección de configuración -->
                <div class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Usuarios</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Contenido principal -->
        <div id="page-content-wrapper" class="flex-grow-1">
            <!-- Header -->
            <header class="header-custom shadow-sm">
                <div class="container-fluid">
                    <div class="row align-items-center py-3">
                        <div class="col-auto">
                            <button class="menu-toggle" id="menu-toggle">
                                <i class="bi bi-list"></i>
                            </button>
                        </div>
                        <div class="col">
                            <h4 class="mb-0" style="color: var(--text-light);">@yield('page-title', 'Dashboard')</h4>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex align-items-center gap-3">
                                <span class="text-muted d-none d-md-inline">
                                    <i class="bi bi-calendar3"></i>
                                    {{ now()->format('d/m/Y') }}
                                </span>
                                <span class="text-muted d-none d-md-inline">
                                    <i class="bi bi-clock"></i>
                                    <span id="current-time"></span>
                                </span>
                                <button class="theme-toggle" id="theme-toggle">
                                    <i class="bi bi-sun-fill" id="theme-icon"></i>
                                    <span class="d-none d-sm-inline" id="theme-text">Claro</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <div class="container-fluid py-4">
                @yield('content')
            </div>
            
            @include('layouts.footer')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts globales -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Scripts principales -->
    <script>
        // Reloj en tiempo real
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-ES', { 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit'
            });
            const timeElement = document.getElementById('current-time');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }
        
        setInterval(updateTime, 1000);
        updateTime();
        
        // Toggle de menú lateral
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menu-toggle');
            const sidebar = document.getElementById('sidebar-wrapper');
            const pageContent = document.getElementById('page-content-wrapper');
            const overlay = document.getElementById('sidebar-overlay');
            
            function toggleSidebar() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                } else {
                    sidebar.classList.toggle('collapsed');
                    pageContent.classList.toggle('expanded');
                }
            }
            
            menuToggle.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);
            
            // Cerrar menú al cambiar tamaño de pantalla
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                }
            });
        });
        
        // Toggle de tema oscuro/claro
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('theme-toggle');
            const themeIcon = document.getElementById('theme-icon');
            const themeText = document.getElementById('theme-text');
            const body = document.body;
            
            // Cargar tema guardado
            const savedTheme = localStorage.getItem('theme') || 'light';
            body.setAttribute('data-bs-theme', savedTheme);
            updateThemeIcon(savedTheme);
            
            themeToggle.addEventListener('click', function() {
                const currentTheme = body.getAttribute('data-bs-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                
                body.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeIcon(newTheme);
            });
            
            function updateThemeIcon(theme) {
                if (theme === 'dark') {
                    themeIcon.className = 'bi bi-moon-fill';
                    themeText.textContent = 'Oscuro';
                } else {
                    themeIcon.className = 'bi bi-sun-fill';
                    themeText.textContent = 'Claro';
                }
            }
        });
    </script>
    
    @yield('scripts')
    @stack('scripts')
</body>
</html>