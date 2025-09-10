// Validaciones adicionales para el formulario de ventas
// Agregar a resources/js/ventas.js

// Formatear números mientras se escribe
function formatearNumero(input) {
    let valor = input.value.replace(/[^\d]/g, '');
    input.value = new Intl.NumberFormat().format(valor);
}

// Validar stock en tiempo real
function validarStock(productoId, cantidad) {
    return new Promise((resolve, reject) => {
        $.get(`/producto/${productoId}/obtener`)
            .done(function(producto) {
                if (producto.stock >= cantidad) {
                    resolve(true);
                } else {
                    reject(`Stock insuficiente. Disponible: ${producto.stock}`);
                }
            })
            .fail(function() {
                reject('Error al verificar stock');
            });
    });
}

// Autocompletar búsqueda con Enter
$(document).on('keydown', '#buscarProducto', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const primerResultado = $('#resultadosBusqueda .list-group-item-action').first();
        if (primerResultado.length) {
            primerResultado.click();
        }
    }
});

// Navegación con teclado en resultados de búsqueda
let indiceSeleccionado = -1;

$(document).on('keydown', '#buscarProducto', function(e) {
    const resultados = $('#resultadosBusqueda .list-group-item-action');
    
    if (e.key === 'ArrowDown') {
        e.preventDefault();
        indiceSeleccionado = Math.min(indiceSeleccionado + 1, resultados.length - 1);
        actualizarSeleccion(resultados);
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        indiceSeleccionado = Math.max(indiceSeleccionado - 1, -1);
        actualizarSeleccion(resultados);
    } else if (e.key === 'Enter' && indiceSeleccionado >= 0) {
        e.preventDefault();
        $(resultados[indiceSeleccionado]).click();
    }
});

function actualizarSeleccion(resultados) {
    resultados.removeClass('active');
    if (indiceSeleccionado >= 0) {
        $(resultados[indiceSeleccionado]).addClass('active');
    }
}

// Atajos de teclado
$(document).on('keydown', function(e) {
    // Ctrl + N = Nueva venta
    if (e.ctrlKey && e.key === 'n') {
        e.preventDefault();
        if (window.location.pathname.includes('/ventas')) {
            window.location.href = '/ventas/create';
        }
    }
    
    // F2 = Enfocar búsqueda
    if (e.key === 'F2') {
        e.preventDefault();
        $('#buscarProducto').focus();
    }
    
    // F9 = Procesar venta
    if (e.key === 'F9') {
        e.preventDefault();
        if (!$('#btnProcesarVenta').prop('disabled')) {
            $('#btnProcesarVenta').click();
        }
    }
});

// Confirmación antes de salir si hay productos
window.addEventListener('beforeunload', function(e) {
    if (productosVenta && productosVenta.length > 0) {
        e.preventDefault();
        e.returnValue = '¿Está seguro de que desea salir? Se perderán los productos agregados.';
        return e.returnValue;
    }
});

// Sonidos de confirmación (opcional)
function reproducirSonido(tipo) {
    // Crear contexto de audio
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    
    let frecuencia;
    switch(tipo) {
        case 'exito':
            frecuencia = 800;
            break;
        case 'error':
            frecuencia = 300;
            break;
        case 'click':
            frecuencia = 600;
            break;
        default:
            frecuencia = 500;
    }
    
    const oscilador = audioContext.createOscillator();
    const ganancia = audioContext.createGain();
    
    oscilador.connect(ganancia);
    ganancia.connect(audioContext.destination);
    
    oscilador.frequency.value = frecuencia;
    ganancia.gain.setValueAtTime(0.1, audioContext.currentTime);
    ganancia.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
    
    oscilador.start(audioContext.currentTime);
    oscilador.stop(audioContext.currentTime + 0.2);
}

// Función para imprimir ticket rápido (sin vista previa)
function imprimirTicketRapido(ventaId) {
    $.get(`/ventas/${ventaId}/ticket-data`)
        .done(function(data) {
            const ticket = generarTicketHTML(data);
            imprimirDirecto(ticket);
        })
        .fail(function() {
            console.error('Error al obtener datos del ticket');
        });
}

function generarTicketHTML(venta) {
    return `
        <div style="font-family: monospace; font-size: 12px; width: 58mm;">
            <div style="text-align: center;">
                <h3>CAFETERÍA</h3>
                <p>Ticket de Venta</p>
                <hr>
            </div>
            <p><strong>Venta:</strong> #${venta.numero_formateado}</p>
            <p><strong>Fecha:</strong> ${venta.fecha}</p>
            <p><strong>Hora:</strong> ${venta.hora}</p>
            <hr>
            ${venta.detalles.map(detalle => `
                <div>
                    <strong>${detalle.producto.nombre}</strong><br>
                    ${detalle.cantidad} x $${detalle.precio_unitario} = $${detalle.subtotal}
                </div>
            `).join('')}
            <hr>
            <div style="text-align: right;">
                <p><strong>Subtotal: $${venta.subtotal}</strong></p>
                ${venta.propina > 0 ? `<p><strong>Propina: $${venta.propina}</strong></p>` : ''}
                <p><strong>TOTAL: $${venta.total}</strong></p>
            </div>
            <hr>
            <div style="text-align: center;">
                <p>¡Gracias por su compra!</p>
            </div>
        </div>
    `;
}

function imprimirDirecto(contenido) {
    const ventanaImpresion = window.open('', '_blank', 'width=300,height=400');
    ventanaImpresion.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Ticket</title>
            <style>
                body { margin: 0; padding: 10px; }
                @media print {
                    body { margin: 0; }
                }
            </style>
        </head>
        <body onload="window.print(); window.close();">
            ${contenido}
        </body>
        </html>
    `);
    ventanaImpresion.document.close();
}