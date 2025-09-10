@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Productos</h2>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">Nuevo Producto</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Filtros -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('productos.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="buscar" class="form-label">Buscar producto</label>
                <input type="text" name="buscar" class="form-control" placeholder="Nombre o código de barras" value="{{ request('buscar') }}">
            </div>
            <div class="col-md-3">
                <label for="estado" class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activos</option>
                    <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivos</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="stock" class="form-label">Stock</label>
                <select name="stock" class="form-select">
                    <option value="">Todos</option>
                    <option value="bajo" {{ request('stock') == 'bajo' ? 'selected' : '' }}>Stock bajo</option>
                    <option value="sin_stock" {{ request('stock') == 'sin_stock' ? 'selected' : '' }}>Sin stock</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-outline-primary me-2">Buscar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Código de Barras</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Stock Mínimo</th>
                <th>Estado Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
            <tr class="{{ !$producto->activo ? 'table-secondary' : '' }}">
                <td>{{ $producto->id }}</td>
                <td>
                    @if($producto->codigo_barras)
                        <code>{{ $producto->codigo_barras }}</code>
                    @else
                        <span class="text-muted">Sin código</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $producto->nombre }}</strong>
                    @if(!$producto->activo)
                        <span class="badge bg-secondary ms-1">Inactivo</span>
                    @endif
                </td>
                <td>
                    @if($producto->descripcion)
                        <span title="{{ $producto->descripcion }}">
                            {{ Str::limit($producto->descripcion, 50) }}
                        </span>
                    @else
                        <span class="text-muted">Sin descripción</span>
                    @endif
                </td>
                <td class="text-end">
                    <strong>${{ number_format($producto->precio, 2) }}</strong>
                </td>
                <td class="text-center">
                    <span class="badge {{ $producto->stock <= 0 ? 'bg-danger' : ($producto->stock <= $producto->stock_minimo ? 'bg-warning' : 'bg-success') }}">
                        {{ $producto->stock }}
                    </span>
                </td>
                <td class="text-center">{{ $producto->stock_minimo }}</td>
                <td class="text-center">
                    <span class="{{ $producto->clase_stock }}">
                        <i class="fas {{ $producto->stock <= 0 ? 'fa-times-circle' : ($producto->stock <= $producto->stock_minimo ? 'fa-exclamation-triangle' : 'fa-check-circle') }}"></i>
                        {{ $producto->estado_stock }}
                    </span>
                </td>
                <td class="text-center">
                    @if($producto->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-sm btn-info" title="Ver">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm btn-warning" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar" 
                                onclick="return confirm('¿Seguro que quieres eliminar {{ $producto->nombre }}?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center text-muted py-4">
                    <i class="fas fa-box-open fa-2x mb-2"></i>
                    <p>No se encontraron productos</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Resumen de productos con stock bajo -->
@if($productos->where('stock', '<=', $productos->pluck('stock_minimo'))->count() > 0)
<div class="alert alert-warning mt-3">
    <h6><i class="fas fa-exclamation-triangle"></i> Productos con stock bajo:</h6>
    <ul class="mb-0">
        @foreach($productos->where('stock', '<=', $productos->pluck('stock_minimo')) as $producto)
            <li>{{ $producto->nombre }} (Stock: {{ $producto->stock }}, Mínimo: {{ $producto->stock_minimo }})</li>
        @endforeach
    </ul>
</div>
@endif
@endsection