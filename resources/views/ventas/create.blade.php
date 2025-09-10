@extends('layouts.app')

@section('title', 'Nueva Venta')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Nueva Venta</h4>
                        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form id="ventaForm" action="{{ route('ventas.store') }}" method="POST">
                        @csrf
                        
                        <!-- Sección de productos -->
                        <div class="row">
                            <div class="col-lg-8">
                                <h5 class="mb-3">
                                    <i class="fas fa-shopping-cart"></i> Productos
                                </h5>
                                
                                <!-- Buscador de productos -->
                                <div class="mb-3">
                                    <label class="form-label">Buscar producto</label>
                                    <div class="input-group">
                                        <input type="text" 
                                               id="buscarProducto" 
                                               class="form-control" 
                                               placeholder="Nombre o código del producto..."
                                               autocomplete="off">
                                        <button type="button" class="btn btn-outline-primary" id="btnBuscar">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                    <div id="resultadosBusqueda" class="list-group mt-2" style="display: none;"></div>
                                </div>

                                <!-- Tabla de productos seleccionados -->
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="tablaProductos">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Producto</th>
                                                <th>Precio</th>
                                                <th>Cantidad</th>
                                                <th>Subtotal</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="productosSeleccionados">
                                            <tr id="filaVacia">
                                                <td colspan="5" class="text-center text-muted">
                                                    <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                                    No hay productos agregados
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Observaciones -->
                                <div class="mb-3">
                                    <label for="observaciones" class="form-label">Observaciones</label>
                                    <textarea name="observaciones" 
                                              id="observaciones" 
                                              class="form-control" 
                                              rows="2" 
                                              placeholder="Observaciones adicionales (opcional)">{{ old('observaciones') }}</textarea>
                                </div>
                            </div>

                            <!-- Panel de pago -->
                            <div class="col-lg-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-cash-register"></i> Resumen de Pago
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Totales -->
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Subtotal:</span>
                                                <span id="subtotalDisplay">$0</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Propina:</span>
                                                <span id="propinaDisplay">$0</span>
                                            </div>
                                            <hr>
                                            <div class="d-flex justify-content-between">
                                                <strong>Total:</strong>
                                                <strong id="totalDisplay">$0</strong>
                                            </div>
                                        </div>

                                        <!-- Propina -->
                                        <div class="mb-3">
                                            <label for="propina" class="form-label">Propina</label>
                                            <input type="number" 
                                                   name="propina" 
                                                   id="propina" 
                                                   class="form-control" 
                                                   min="0" 
                                                   step="100" 
                                                   value="{{ old('propina', 0) }}"
                                                   placeholder="0">
                                        </div>

                                        <!-- Forma de pago -->
                                        <div class="mb-3">
                                            <label class="form-label">Forma de Pago</label>
                                            <div class="btn-group w-100" role="group">
                                                <input type="radio" 
                                                       class="btn-check" 
                                                       name="forma_pago" 
                                                       id="efectivo" 
                                                       value="efectivo" 
                                                       {{ old('forma_pago', 'efectivo') == 'efectivo' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-success" for="efectivo">Efectivo</label>

                                                <input type="radio" 
                                                       class="btn-check" 
                                                       name="forma_pago" 
                                                       id="tarjeta" 
                                                       value="tarjeta" 
                                                       {{ old('forma_pago') == 'tarjeta' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-primary" for="tarjeta">Tarjeta</label>

                                                <input type="radio" 
                                                       class="btn-check" 
                                                       name="forma_pago" 
                                                       id="mixto" 
                                                       value="mixto" 
                                                       {{ old('forma_pago') == 'mixto' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-warning" for="mixto">Mixto</label>
                                            </div>
                                        </div>

                                        <!-- Campos de pago -->
                                        <div id="camposEfectivo" class="mb-3">
                                            <label for="pago_efectivo" class="form-label">Pago en Efectivo</label>
                                            <input type="number" 
                                                   name="pago_efectivo" 
                                                   id="pago_efectivo" 
                                                   class="form-control" 
                                                   min="0" 
                                                   step="100" 
                                                   value="{{ old('pago_efectivo', 0) }}"
                                                   placeholder="0">
                                            <div id="cambioInfo" class="form-text text-success" style="display: none;">
                                                Cambio: $<span id="cambioMonto">0</span>
                                            </div>
                                        </div>

                                        <div id="camposTarjeta" class="mb-3" style="display: none;">
                                            <label for="pago_tarjeta" class="form-label">Pago con Tarjeta</label>
                                            <input type="number" 
                                                   name="pago_tarjeta" 
                                                   id="pago_tarjeta" 
                                                   class="form-control" 
                                                   min="0" 
                                                   step="100" 
                                                   value="{{ old('pago_tarjeta', 0) }}"
                                                   placeholder="0">
                                        </div>

                                        <!-- Botones de acción -->
                                        <div class="d-grid gap-2">
                                            <button type="submit" 
                                                    id="btnProcesarVenta" 
                                                    class="btn btn-success btn-lg" 
                                                    disabled>
                                                <i class="fas fa-cash-register"></i> Procesar Venta
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    onclick="limpiarVenta()">
                                                <i class="fas fa-trash"></i> Limpiar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
let productosVenta = [];
let subtotal = 0;

$(document).ready(function() {
    // Eventos
    $('#buscarProducto').on('input', buscarProductos);
    $('#btnBuscar').on('click', function() {
        buscarProductos();
    });
    $('#propina').on('input', calcularTotales);
    $('input[name="forma_pago"]').on('change', cambiarFormaPago);
    $('#pago_efectivo, #pago_tarjeta').on('input', calcularCambio);
    
    // Establecer forma de pago inicial
    cambiarFormaPago();
    
    // Enter en el buscador
    $('#buscarProducto').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            buscarProductos();
        }
    });
});

// Buscar productos
function buscarProductos() {
    const termino = $('#buscarProducto').val().trim();
    
    if (termino.length < 2) {
        $('#resultadosBusqueda').hide();
        return;
    }
    
    // Mostrar indicador de carga
    $('#resultadosBusqueda').html('<div class="list-group-item">Buscando...</div>').show();
    
    $.ajax({
        url: "{{ route('ventas.buscar-productos') }}",
        method: 'GET',
        data: { q: termino },
        success: function(productos) {
            mostrarResultados(productos);
        },
        error: function(xhr, status, error) {
            console.error('Error al buscar productos:', error);
            $('#resultadosBusqueda').html('<div class="list-group-item text-danger">Error al buscar productos</div>');
        }
    });
}

// Mostrar resultados de búsqueda
function mostrarResultados(productos) {
    const contenedor = $('#resultadosBusqueda');
    contenedor.empty();
    
    if (productos.length === 0) {
        contenedor.append(`
            <div class="list-group-item text-muted">
                No se encontraron productos
            </div>
        `);
    } else {
        productos.forEach(function(producto) {
            const stockText = producto.stock > 0 ? `Stock: ${producto.stock}` : 'Sin stock';
            const stockClass = producto.stock > 0 ? 'text-success' : 'text-danger';
            const disabled = producto.stock <= 0 ? 'disabled' : '';
            
            contenedor.append(`
                <a href="#" class="list-group-item list-group-item-action ${disabled}" 
                   onclick="agregarProducto(${producto.id}, '${producto.nombre.replace(/'/g, "\\'")}', ${producto.precio}, ${producto.stock}); return false;">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>${producto.nombre}</strong><br>
                            <small class="${stockClass}">${stockText}</small>
                        </div>
                        <div class="text-end">
                            <strong>$${formatearNumero(producto.precio)}</strong>
                        </div>
                    </div>
                </a>
            `);
        });
    }
    
    contenedor.show();
}

// Agregar producto a la venta
function agregarProducto(id, nombre, precio, stock) {
    // Verificar si el producto ya está en la lista
    const productoExistente = productosVenta.find(p => p.id === id);
    
    if (productoExistente) {
        if (productoExistente.cantidad < stock) {
            productoExistente.cantidad++;
            actualizarFilaProducto(id);
        } else {
            alert('No hay suficiente stock disponible');
            return;
        }
    } else {
        if (stock > 0) {
            productosVenta.push({
                id: id,
                nombre: nombre,
                precio: precio,
                stock: stock,
                cantidad: 1
            });
            agregarFilaProducto(id, nombre, precio, stock, 1);
        } else {
            alert('Producto sin stock');
            return;
        }
    }
    
    // Limpiar búsqueda
    $('#buscarProducto').val('');
    $('#resultadosBusqueda').hide();
    
    calcularTotales();
    actualizarEstadoBoton();
}

// Agregar fila de producto a la tabla
function agregarFilaProducto(id, nombre, precio, stock, cantidad) {
    $('#filaVacia').hide();
    
    const subtotalProducto = precio * cantidad;
    const index = productosVenta.length - 1;
    
    $('#productosSeleccionados').append(`
        <tr id="fila_${id}">
            <td>
                <strong>${nombre}</strong><br>
                <small class="text-muted">Stock: ${stock}</small>
                <input type="hidden" name="productos[${index}][id]" value="${id}">
            </td>
            <td>$${formatearNumero(precio)}</td>
            <td>
                <div class="input-group input-group-sm" style="width: 120px;">
                    <button type="button" class="btn btn-outline-secondary" onclick="cambiarCantidad(${id}, -1)">-</button>
                    <input type="number" 
                           class="form-control text-center" 
                           id="cantidad_${id}" 
                           name="productos[${index}][cantidad]"
                           value="${cantidad}" 
                           min="1" 
                           max="${stock}"
                           onchange="actualizarCantidad(${id}, this.value)">
                    <button type="button" class="btn btn-outline-secondary" onclick="cambiarCantidad(${id}, 1)">+</button>
                </div>
            </td>
            <td id="subtotal_${id}">$${formatearNumero(subtotalProducto)}</td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarProducto(${id})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `);
}

// Actualizar fila de producto existente
function actualizarFilaProducto(id) {
    const producto = productosVenta.find(p => p.id === id);
    const subtotalProducto = producto.precio * producto.cantidad;
    
    $(`#cantidad_${id}`).val(producto.cantidad);
    $(`#subtotal_${id}`).text(`$${formatearNumero(subtotalProducto)}`);
    
    // Actualizar el input hidden
    const index = productosVenta.findIndex(p => p.id === id);
    $(`input[name="productos[${index}][cantidad]"]`).val(producto.cantidad);
}

// Cambiar cantidad de producto
function cambiarCantidad(id, cambio) {
    const producto = productosVenta.find(p => p.id === id);
    const nuevaCantidad = producto.cantidad + cambio;
    
    if (nuevaCantidad > 0 && nuevaCantidad <= producto.stock) {
        producto.cantidad = nuevaCantidad;
        actualizarFilaProducto(id);
        calcularTotales();
    } else if (nuevaCantidad <= 0) {
        eliminarProducto(id);
    } else {
        alert('No hay suficiente stock disponible');
    }
}

// Actualizar cantidad directamente
function actualizarCantidad(id, nuevaCantidad) {
    const producto = productosVenta.find(p => p.id === id);
    nuevaCantidad = parseInt(nuevaCantidad);
    
    if (isNaN(nuevaCantidad) || nuevaCantidad <= 0) {
        eliminarProducto(id);
        return;
    }
    
    if (nuevaCantidad <= producto.stock) {
        producto.cantidad = nuevaCantidad;
        actualizarFilaProducto(id);
        calcularTotales();
    } else {
        alert('Cantidad no válida. Stock disponible: ' + producto.stock);
        $(`#cantidad_${id}`).val(producto.cantidad);
    }
}

// Eliminar producto
function eliminarProducto(id) {
    if (confirm('¿Está seguro de eliminar este producto?')) {
        productosVenta = productosVenta.filter(p => p.id !== id);
        $(`#fila_${id}`).remove();
        
        if (productosVenta.length === 0) {
            $('#filaVacia').show();
        }
        
        // Reindexar inputs
        reindexarInputs();
        calcularTotales();
        actualizarEstadoBoton();
    }
}

// Reindexar inputs después de eliminar productos
function reindexarInputs() {
    $('#productosSeleccionados tr:not(#filaVacia)').each(function(index) {
        $(this).find('input[type="hidden"]').attr('name', `productos[${index}][id]`);
        $(this).find('input[type="number"]').attr('name', `productos[${index}][cantidad]`);
    });
}

// Calcular totales
function calcularTotales() {
    subtotal = productosVenta.reduce((total, producto) => {
        return total + (producto.precio * producto.cantidad);
    }, 0);
    
    const propina = parseFloat($('#propina').val()) || 0;
    const total = subtotal + propina;
    
    $('#subtotalDisplay').text(`$${formatearNumero(subtotal)}`);
    $('#propinaDisplay').text(`$${formatearNumero(propina)}`);
    $('#totalDisplay').text(`$${formatearNumero(total)}`);
    
    calcularCambio();
}

// Cambiar forma de pago
function cambiarFormaPago() {
    const formaPago = $('input[name="forma_pago"]:checked').val();
    
    $('#camposEfectivo').toggle(formaPago === 'efectivo' || formaPago === 'mixto');
    $('#camposTarjeta').toggle(formaPago === 'tarjeta' || formaPago === 'mixto');
    
    if (formaPago === 'efectivo') {
        $('#pago_tarjeta').val(0);
        const propina = parseFloat($('#propina').val()) || 0;
        const total = subtotal + propina;
        $('#pago_efectivo').val(total);
    } else if (formaPago === 'tarjeta') {
        $('#pago_efectivo').val(0);
        const propina = parseFloat($('#propina').val()) || 0;
        const total = subtotal + propina;
        $('#pago_tarjeta').val(total);
    }
    
    calcularCambio();
}

// Calcular cambio
function calcularCambio() {
    const formaPago = $('input[name="forma_pago"]:checked').val();
    const propina = parseFloat($('#propina').val()) || 0;
    const total = subtotal + propina;
    const pagoEfectivo = parseFloat($('#pago_efectivo').val()) || 0;
    const pagoTarjeta = parseFloat($('#pago_tarjeta').val()) || 0;
    
    let cambio = 0;
    let suficiente = false;
    
    if (formaPago === 'efectivo') {
        cambio = pagoEfectivo - total;
        suficiente = pagoEfectivo >= total;
    } else if (formaPago === 'tarjeta') {
        suficiente = pagoTarjeta >= total;
    } else if (formaPago === 'mixto') {
        const totalPagado = pagoEfectivo + pagoTarjeta;
        cambio = Math.max(0, pagoEfectivo - Math.max(0, total - pagoTarjeta));
        suficiente = totalPagado >= total;
    }
    
    // Mostrar cambio
    if (cambio > 0 && (formaPago === 'efectivo' || formaPago === 'mixto')) {
        $('#cambioMonto').text(formatearNumero(cambio));
        $('#cambioInfo').show();
    } else {
        $('#cambioInfo').hide();
    }
    
    // Validar monto suficiente
    $('#pago_efectivo').toggleClass('is-invalid', formaPago !== 'tarjeta' && !suficiente && pagoEfectivo > 0);
    $('#pago_tarjeta').toggleClass('is-invalid', formaPago !== 'efectivo' && !suficiente && pagoTarjeta > 0);
}

// Actualizar estado del botón
function actualizarEstadoBoton() {
    $('#btnProcesarVenta').prop('disabled', productosVenta.length === 0);
}

// Limpiar venta
function limpiarVenta() {
    if (confirm('¿Está seguro de que desea limpiar toda la venta?')) {
        productosVenta = [];
        $('#productosSeleccionados').empty();
        $('#productosSeleccionados').append(`
            <tr id="filaVacia">
                <td colspan="5" class="text-center text-muted">
                    <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                    No hay productos agregados
                </td>
            </tr>
        `);
        $('#propina').val(0);
        $('#pago_efectivo').val(0);
        $('#pago_tarjeta').val(0);
        $('#observaciones').val('');
        calcularTotales();
        actualizarEstadoBoton();
    }
}

// Formatear números
function formatearNumero(numero) {
    return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(numero);
}

// Cerrar resultados al hacer clic fuera
$(document).on('click', function(e) {
    if (!$(e.target).closest('#buscarProducto, #resultadosBusqueda').length) {
        $('#resultadosBusqueda').hide();
    }
});

// Validación del formulario antes de enviar
$('#ventaForm').on('submit', function(e) {
    if (productosVenta.length === 0) {
        e.preventDefault();
        alert('Debe agregar al menos un producto a la venta');
        return false;
    }
    
    const formaPago = $('input[name="forma_pago"]:checked').val();
    const propina = parseFloat($('#propina').val()) || 0;
    const total = subtotal + propina;
    const pagoEfectivo = parseFloat($('#pago_efectivo').val()) || 0;
    const pagoTarjeta = parseFloat($('#pago_tarjeta').val()) || 0;
    
    if (formaPago === 'efectivo' && pagoEfectivo < total) {
        e.preventDefault();
        alert('El monto en efectivo es insuficiente');
        return false;
    }
    
    if (formaPago === 'tarjeta' && pagoTarjeta < total) {
        e.preventDefault();
        alert('El monto con tarjeta es insuficiente');
        return false;
    }
    
    if (formaPago === 'mixto' && (pagoEfectivo + pagoTarjeta) < total) {
        e.preventDefault();
        alert('El monto total pagado es insuficiente');
        return false;
    }
    
    return true;
});
</script>
@endsection