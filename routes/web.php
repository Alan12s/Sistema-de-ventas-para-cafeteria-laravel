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

// Tickets PDF
Route::get('ventas/{venta}/ticket', [TicketController::class, 'generarPDF'])->name('ventas.ticket.pdf');

Route::resource('mesas', MesaController::class);
Route::resource('tickets', TicketController::class);
Route::resource('users', UserController::class);
