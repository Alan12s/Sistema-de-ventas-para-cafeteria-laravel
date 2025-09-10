@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">{{ $producto->nombre }}</h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $producto->activo ? 'bg-success' : 'bg-secondary' }} fs-6">
                        {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                    <span class="badge {{ $producto->stock <= 0 ? 'bg-danger' : ($producto->stock <= $producto->stock_minimo ? 'bg-warning' : 'bg-success') }} fs-6">
                        {{ $producto->estado_stock }}
                    </span>
                    @if($producto->codigo_barras)
                        <span class="badge bg-info fs-6">Con Código de Barras</span>
                    @endif
                </div>
            </div>
            <div class="btn-group">
                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                    <i class="fas fa-list"></i> Volver al Listado
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Información Principal -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información del Producto</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">ID del Producto:</label>
                                <p class="fs-5 fw-bold mb-0">#{{ $producto->id }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Código de Barras:</label>
                                @if($producto->codigo_barras)
                                    <p class="fs-5 fw-bold mb-0">
                                        <code style="font-size: 1.1em;">{{ $producto->codigo_barras }}</code>
                                        <button class="btn btn-sm btn-outline-secondary ms-2" onclick="copyToClipboard('{{ $producto->codigo_barras }}')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </p>
                                @else
                                    <p class="fs-6 text-muted mb-0">Sin código de barras asignado</p>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">Nombre:</label>
                            <p class="fs-4 fw-bold text-primary mb-0">{{ $producto->nombre }}</p>
                        </div>

                        @if($producto->descripcion)
                        <div class="mb-3">
                            <label class="form-label text-muted">Descripción:</label>
                            <p class="fs-6 mb-0" style="white-space: pre-line;">{{ $producto->descripcion }}</p>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted">Precio:</label>
                                <p class="fs-3 fw-bold text-success mb-0">
                                    ${{ number_format($producto->precio, 2) }}
                                </p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted">Stock Actual:</label>
                                <p class="fs-4 fw-bold mb-0 {{ $producto->clase_stock }}">
                                    <i class="fas {{ $producto->stock <= 0 ? 'fa-times-circle' : ($producto->stock <= $producto->stock_minimo ? 'fa-exclamation-triangle' : 'fa-check-circle') }}"></i>
                                    {{ $producto->stock }} unidades
                                </p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted">Stock Mínimo:</label>
                                <p class="fs-5 fw-bold mb-0">{{ $producto->stock_minimo }} unidades</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alertas de Stock -->
                @if($producto->stock <= 0)
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-circle"></i> Sin Stock</h6>
                        <p class="mb-0">Este producto no tiene stock disponible. Es necesario reponerlo.</p>
                    </div>
                @elseif($producto->stock <= $producto->stock_minimo)
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Stock Bajo</h6>
                        <p class="mb-0">El stock actual ({{ $producto->stock }}) está por debajo del mínimo requerido ({{ $producto->stock_minimo }}). Se recomienda reponer.</p>
                    </div>
                @endif

                @if(!$producto->activo)
                    <div class="alert alert-secondary">
                        <h6><i class="fas fa-pause-circle"></i> Producto Inactivo</h6>
                        <p class="mb-0">Este producto está marcado como inactivo y no aparecerá en las ventas.</p>
                    </div>
                @endif
            </div>

            <!-- Panel Lateral -->
            <div class="col-md-4">
                <!-- Estadísticas Rápidas -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-chart-line"></i> Estadísticas</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Valor Total en Stock:</span>
                            <strong class="text-success">${{ number_format($producto->stock * $producto->precio, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Valor Mínimo:</span>
                            <strong>${{ number_format($producto->stock_minimo * $producto->precio, 2) }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Estado:</span>
                            <span class="{{ $producto->activo ? 'text-success' : 'text-muted' }}">
                                <i class="fas {{ $producto->activo ? 'fa-check-circle' : 'fa-pause-circle' }}"></i>
                                {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Información de Fechas -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-calendar-alt"></i> Información Temporal</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted">Creado:</small><br>
                            <strong>{{ $producto->created_at->format('d/m/Y') }}</strong><br>
                            <small class="text-muted">{{ $producto->created_at->format('H:i:s') }}</small>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Última actualización:</small><br>
                            <strong>{{ $producto->updated_at->format('d/m/Y') }}</strong><br>
                            <small class="text-muted">{{ $producto->updated_at->format('H:i:s') }}</small>
                        </div>
                        <div>
                            <small class="text-muted">Tiempo transcurrido:</small><br>
                            <strong>{{ $producto->created_at->diffForHumans() }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Acciones Rápidas -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-cogs"></i> Acciones</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar Producto
                            </a>
                            @if($producto->activo)
                                <button class="btn btn-outline-secondary" onclick="toggleStatus({{ $producto->id }}, false)">
                                    <i class="fas fa-pause"></i> Desactivar
                                </button>
                            @else
                                <button class="btn btn-outline-success" onclick="toggleStatus({{ $producto->id }}, true)">
                                    <i class="fas fa-play"></i> Activar
                                </button>
                            @endif
                            <button class="btn btn-outline-info" onclick="printProduct()">
                                <i class="fas fa-print"></i> Imprimir
                            </button>
                            <hr>
                            <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar {{ $producto->nombre }}? Esta acción no se puede deshacer.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-trash"></i> Eliminar Producto
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Mostrar notificación de éxito
        const alert = document.createElement('div');
        alert.className = 'alert alert-success alert-dismissible fade show position-fixed';
        alert.style.top = '20px';
        alert.style.right = '20px';
        alert.style.zIndex = '9999';
        alert.innerHTML = `
            <i class="fas fa-check"></i> Código copiado al portapapeles
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alert);
        
        setTimeout(() => {
            if (alert.parentNode) {
                alert.parentNode.removeChild(alert);
            }
        }, 3000);
    });
}

function toggleStatus(productId, status) {
    if (confirm('¿Estás seguro de ' + (status ? 'activar' : 'desactivar') + ' este producto?')) {
        // Aquí podrías hacer una petición AJAX para cambiar el estado
        // Por ahora, redirigimos a la página de edición
        window.location.href = `/productos/${productId}/edit`;
    }
}

function printProduct() {
    window.print();
}

// Estilo para impresión
const style = document.createElement('style');
style.textContent = `
    @media print {
        .btn, .card-header, nav, footer, .d-print-none {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        body {
            font-size: 12pt;
        }
        .fs-3, .fs-4, .fs-5 {
            font-size: 14pt !important;
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection