@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Editar Producto: {{ $producto->nombre }}</h4>
                <span class="badge {{ $producto->activo ? 'bg-success' : 'bg-secondary' }}">
                    {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-circle"></i> Errores encontrados:</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('productos.update', $producto->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Código de Barras -->
                        <div class="col-md-6 mb-3">
                            <label for="codigo_barras" class="form-label">
                                <i class="fas fa-barcode"></i> Código de Barras
                                <small class="text-muted">(Opcional)</small>
                            </label>
                            <input type="text" 
                                   name="codigo_barras" 
                                   id="codigo_barras"
                                   class="form-control @error('codigo_barras') is-invalid @enderror" 
                                   value="{{ old('codigo_barras', $producto->codigo_barras) }}"
                                   placeholder="Ej: 1234567890123">
                            @error('codigo_barras')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estado Activo -->
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="activo" 
                                       id="activo"
                                       {{ old('activo', $producto->activo) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">
                                    <i class="fas fa-toggle-on"></i> Producto activo
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">
                            <i class="fas fa-tag"></i> Nombre del Producto *
                        </label>
                        <input type="text" 
                               name="nombre" 
                               id="nombre"
                               class="form-control @error('nombre') is-invalid @enderror" 
                               value="{{ old('nombre', $producto->nombre) }}" 
                               required
                               placeholder="Ej: Café Americano">
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">
                            <i class="fas fa-align-left"></i> Descripción
                            <small class="text-muted">(Opcional)</small>
                        </label>
                        <textarea name="descripcion" 
                                  id="descripcion"
                                  class="form-control @error('descripcion') is-invalid @enderror" 
                                  rows="3"
                                  placeholder="Descripción detallada del producto...">{{ old('descripcion', $producto->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- Precio -->
                        <div class="col-md-4 mb-3">
                            <label for="precio" class="form-label">
                                <i class="fas fa-dollar-sign"></i> Precio *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" 
                                       step="0.01" 
                                       name="precio" 
                                       id="precio"
                                       class="form-control @error('precio') is-invalid @enderror" 
                                       value="{{ old('precio', $producto->precio) }}" 
                                       required
                                       min="0"
                                       placeholder="0.00">
                            </div>
                            @error('precio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label">
                                <i class="fas fa-boxes"></i> Stock Actual *
                                @if($producto->stock <= $producto->stock_minimo)
                                    <span class="badge bg-warning ms-1">Stock Bajo</span>
                                @endif
                            </label>
                            <input type="number" 
                                   name="stock" 
                                   id="stock"
                                   class="form-control @error('stock') is-invalid @enderror {{ $producto->stock <= $producto->stock_minimo ? 'border-warning' : '' }}" 
                                   value="{{ old('stock', $producto->stock) }}" 
                                   required
                                   min="0"
                                   placeholder="0">
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($producto->stock <= $producto->stock_minimo)
                                <div class="form-text text-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Stock por debajo del mínimo
                                </div>
                            @endif
                        </div>

                        <!-- Stock Mínimo -->
                        <div class="col-md-4 mb-3">
                            <label for="stock_minimo" class="form-label">
                                <i class="fas fa-exclamation-triangle"></i> Stock Mínimo *
                            </label>
                            <input type="number" 
                                   name="stock_minimo" 
                                   id="stock_minimo"
                                   class="form-control @error('stock_minimo') is-invalid @enderror" 
                                   value="{{ old('stock_minimo', $producto->stock_minimo) }}" 
                                   required
                                   min="1"
                                   placeholder="5">
                            @error('stock_minimo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Cantidad mínima antes de mostrar alerta</div>
                        </div>
                    </div>

                    <!-- Información adicional -->
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Información del Producto</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <small class="text-muted">ID:</small><br>
                                    <strong>{{ $producto->id }}</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Estado del Stock:</small><br>
                                    <span class="{{ $producto->clase_stock }}">
                                        <i class="fas {{ $producto->stock <= 0 ? 'fa-times-circle' : ($producto->stock <= $producto->stock_minimo ? 'fa-exclamation-triangle' : 'fa-check-circle') }}"></i>
                                        {{ $producto->estado_stock }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Creado:</small><br>
                                    <strong>{{ $producto->created_at->format('d/m/Y H:i') }}</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Actualizado:</small><br>
                                    <strong>{{ $producto->updated_at->format('d/m/Y H:i') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Listado
                            </a>
                            <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Ver Producto
                            </a>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Validación en tiempo real del stock mínimo
document.getElementById('stock_minimo').addEventListener('input', function() {
    const stockActual = parseInt(document.getElementById('stock').value) || 0;
    const stockMinimo = parseInt(this.value) || 0;
    
    const stockInput = document.getElementById('stock');
    
    if (stockActual > 0 && stockActual <= stockMinimo) {
        stockInput.classList.add('border-warning');
        stockInput.classList.remove('border-success');
    } else if (stockActual > stockMinimo) {
        stockInput.classList.add('border-success');
        stockInput.classList.remove('border-warning');
    } else {
        stockInput.classList.remove('border-warning', 'border-success');
    }
});

document.getElementById('stock').addEventListener('input', function() {
    const stockActual = parseInt(this.value) || 0;
    const stockMinimo = parseInt(document.getElementById('stock_minimo').value) || 0;
    
    if (stockActual > 0 && stockActual <= stockMinimo) {
        this.classList.add('border-warning');
        this.classList.remove('border-success');
    } else if (stockActual > stockMinimo) {
        this.classList.add('border-success');
        this.classList.remove('border-warning');
    } else {
        this.classList.remove('border-warning', 'border-success');
    }
});
</script>
@endsection