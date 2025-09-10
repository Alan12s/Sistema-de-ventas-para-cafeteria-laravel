<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;




Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('productos', ProductoController::class);
// Ventas
Route::resource('ventas', VentaController::class);
Route::get('ventas/export/excel', [VentaController::class, 'exportExcel'])->name('ventas.export.excel');
// Rutas adicionales para ventas
Route::patch('ventas/{venta}/anular', [VentaController::class, 'anular'])->name('ventas.anular');
Route::get('ventas-buscar-productos', [VentaController::class, 'buscarProductos'])->name('ventas.buscar-productos');
Route::get('producto/{producto}/obtener', [VentaController::class, 'obtenerProducto'])->name('ventas.obtener-producto');
// Rutas para reportes de ventas
Route::get('ventas/reportes', [VentaController::class, 'reportes'])->name('ventas.reportes');
Route::get('ventas/por-fecha', [VentaController::class, 'ventasPorFecha'])->name('ventas.por-fecha');
Route::get('ventas/export/dia/{fecha?}', [VentaController::class, 'exportarExcelDia'])->name('ventas.export.dia');
Route::get('ventas/export/mes/{mes?}/{año?}', [VentaController::class, 'exportarExcelMes'])->name('ventas.export.mes');
// Tickets PDF
Route::get('ventas/{venta}/ticket', [TicketController::class, 'generarPDF'])->name('ventas.ticket.pdf');

// Rutas adicionales para mesas
Route::post('mesas/{mesa}/abrir-ticket', [MesaController::class, 'abrirTicket'])->name('mesas.abrir-ticket');
Route::post('mesas/{mesa}/agregar-producto', [MesaController::class, 'agregarProducto'])->name('mesas.agregar-producto');
Route::put('mesas/{mesa}/detalle/{detalle}', [MesaController::class, 'actualizarProducto'])->name('mesas.actualizar-producto');
Route::delete('mesas/{mesa}/detalle/{detalle}', [MesaController::class, 'eliminarProducto'])->name('mesas.eliminar-producto');
Route::post('mesas/{mesa}/cerrar', [MesaController::class, 'cerrarMesa'])->name('mesas.cerrar');

Route::resource('tickets', TicketController::class);
Route::resource('users', UserController::class);
