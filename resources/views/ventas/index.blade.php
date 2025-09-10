@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="container-fluid">
    <!-- Header con estadísticas -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0">Gestión de Ventas</h2>
                <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nueva Venta
                </a>
            </div>
            
            <!-- Tarjetas de estadísticas -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Ventas Hoy</h6>
                                    <h4>${{ number_format($ventasHoy, 0) }}</h4>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Cant. Ventas Hoy</h6>
                                    <h4>{{ $cantidadVentasHoy }}</h4>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-shopping-cart fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Total Ventas</h6>
                                    <h4>{{ $ventas->total() }}</h4>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-bar fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Promedio</h6>
                                    <h4>${{ $cantidadVentasHoy > 0 ? number_format($ventasHoy / $cantidadVentasHoy, 0) : '0' }}</h4>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calculator fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla de ventas -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Lista de Ventas</h5>
        </div>
        <div class="card-body">
            @if($ventas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>N° Venta</th>
                                <th>Fecha/Hora</th>
                                <th>Productos</th>
                                <th>Subtotal</th>
                                <th>Propina</th>
                                <th>Total</th>
                                <th>Forma Pago</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ventas as $venta)
                            <tr>
                                <td>
                                    <strong>#{{ $venta->numero_formateado }}</strong>
                                </td>
                                <td>
                                    <small>{{ $venta->fecha_hora_formateada }}</small>
                                </td>
                                <td>
                                    <small>
                                        @foreach($venta->detalles->take(2) as $detalle)
                                            {{ $detalle->producto->nombre }} ({{ $detalle->cantidad }})<br>
                                        @endforeach
                                        @if($venta->detalles->count() > 2)
                                            <em>+{{ $venta->detalles->count() - 2 }} más...</em>
                                        @endif
                                    </small>
                                </td>
                                <td>${{ number_format($venta->subtotal, 0) }}</td>
                                <td>${{ number_format($venta->propina, 0) }}</td>
                                <td>
                                    <strong>${{ number_format($venta->total, 0) }}</strong>
                                </td>
                                <td>
                                    @switch($venta->forma_pago)
                                        @case('efectivo')
                                            <span class="badge bg-success">Efectivo</span>
                                            @break
                                        @case('tarjeta')
                                            <span class="badge bg-primary">Tarjeta</span>
                                            @break
                                        @case('mixto')
                                            <span class="badge bg-warning text-dark">Mixto</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($venta->estado === 'completada')
                                        <span class="badge bg-success">Completada</span>
                                    @else
                                        <span class="badge bg-danger">Anulada</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('ventas.show', $venta) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Ver detalle">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($venta->estado === 'completada')
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Anular venta"
                                                    onclick="anularVenta({{ $venta->id }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $ventas->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No hay ventas registradas</h5>
                    <p class="text-muted">Comienza registrando tu primera venta</p>
                    <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Venta
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de confirmación para anular venta -->
<div class="modal fade" id="anularVentaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Anulación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de que desea anular esta venta?</p>
                <p><small class="text-muted">Esta acción restaurará el stock de los productos vendidos.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="anularVentaForm" method="POST" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">Anular Venta</button>
                </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function anularVenta(ventaId) {
    document.getElementById('anularVentaForm').action = `/ventas/${ventaId}/anular`;
    new bootstrap.Modal(document.getElementById('anularVentaModal')).show();
}
</script>
@endsection

@endsection