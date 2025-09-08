<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use App\Models\Mesa;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Mostrar la vista principal del dashboard.
     */
    public function index()
    {
        $data = $this->getDashboardData();
        
        return view('dashboard.index', $data);
    }

    /**
     * Obtener todos los datos necesarios para el dashboard
     */
    private function getDashboardData(): array
    {
        return [
            // Estadísticas principales
            'totalProductos' => $this->getTotalProductos(),
            'productosStock' => $this->getProductosEnStock(),
            'ventasHoy' => $this->getVentasHoy(),
            'cantidadVentasHoy' => $this->getCantidadVentasHoy(),
            'mesasActivas' => $this->getMesasActivas(),
            'totalMesas' => $this->getTotalMesas(),
            'totalTickets' => $this->getTotalTickets(),
            
            // Datos para gráficos
            'ventasSemana' => $this->getVentasSemana(),
            'productosVendidos' => $this->getProductosMasVendidos(),
            'estadoMesas' => $this->getEstadoMesas(),
            
            // Actividad reciente
            'actividadReciente' => $this->getActividadReciente()
        ];
    }

    /**
     * Obtener total de productos
     */
    private function getTotalProductos(): int
    {
        return Producto::count();
    }

    /**
     * Obtener productos en stock
     */
    private function getProductosEnStock(): int
    {
        return Producto::where('stock', '>', 0)->sum('stock');
    }

    /**
     * Obtener ventas de hoy
     */
    private function getVentasHoy(): float
    {
        // Nota: Necesitarás agregar campos 'total' y 'fecha' a tu tabla ventas
        // Por ahora retornamos 0, actualiza según tu estructura de BD
        return 0; // Venta::whereDate('created_at', Carbon::today())->sum('total') ?? 0;
    }

    /**
     * Obtener cantidad de ventas de hoy
     */
    private function getCantidadVentasHoy(): int
    {
        return Venta::whereDate('created_at', Carbon::today())->count();
    }

    /**
     * Obtener mesas activas
     */
    private function getMesasActivas(): int
    {
        return Mesa::where('activa', true)->count();
    }

    /**
     * Obtener total de mesas
     */
    private function getTotalMesas(): int
    {
        return Mesa::count();
    }

    /**
     * Obtener total de tickets
     */
    private function getTotalTickets(): int
    {
        return Ticket::whereMonth('created_at', Carbon::now()->month)->count();
    }

    /**
     * Obtener ventas de la última semana
     */
    private function getVentasSemana(): array
    {
        $ventas = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::now()->subDays($i);
            
            // Nota: Actualiza según tu estructura de BD
            $ventasDia = 0; // Venta::whereDate('created_at', $fecha)->sum('total') ?? 0;
            $ventas[] = $ventasDia;
        }
        
        return $ventas;
    }

    /**
     * Obtener productos más vendidos
     */
    private function getProductosMasVendidos(): array
    {
        // Nota: Esta consulta depende de tu tabla venta_detalles
        // Por ahora retornamos datos de ejemplo
        $productos = Producto::limit(5)->pluck('nombre', 'id')->toArray();
        
        // En una implementación real, harías algo como:
        /*
        $productos = VentaDetalle::select('producto_id', DB::raw('SUM(cantidad) as total_vendido'))
            ->join('productos', 'venta_detalles.producto_id', '=', 'productos.id')
            ->groupBy('producto_id')
            ->orderBy('total_vendido', 'desc')
            ->limit(5)
            ->pluck('total_vendido', 'productos.nombre')
            ->toArray();
        */
        
        return array_slice($productos, 0, 5);
    }

    /**
     * Obtener estado de las mesas
     */
    private function getEstadoMesas(): array
    {
        $activas = Mesa::where('activa', true)->count();
        $inactivas = Mesa::where('activa', false)->count();
        
        return [
            'Activas' => $activas,
            'Inactivas' => $inactivas
        ];
    }

    /**
     * Obtener actividad reciente
     */
    private function getActividadReciente(): array
    {
        $actividades = [];
        
        // Productos creados recientemente
        $productosRecientes = Producto::latest()->limit(3)->get();
        foreach ($productosRecientes as $producto) {
            $actividades[] = [
                'icono' => 'bi-box-seam',
                'color' => 'primary',
                'titulo' => 'Nuevo producto agregado',
                'descripcion' => $producto->nombre,
                'tiempo' => $producto->created_at->diffForHumans()
            ];
        }
        
        // Ventas recientes
        $ventasRecientes = Venta::latest()->limit(3)->get();
        foreach ($ventasRecientes as $venta) {
            $actividades[] = [
                'icono' => 'bi-cart-check',
                'color' => 'success',
                'titulo' => 'Nueva venta registrada',
                'descripcion' => 'Venta #' . $venta->id,
                'tiempo' => $venta->created_at->diffForHumans()
            ];
        }
        
        // Mesas activadas/desactivadas
        $mesasRecientes = Mesa::latest()->limit(2)->get();
        foreach ($mesasRecientes as $mesa) {
            $actividades[] = [
                'icono' => 'bi-table',
                'color' => $mesa->activa ? 'warning' : 'secondary',
                'titulo' => $mesa->activa ? 'Mesa activada' : 'Mesa desactivada',
                'descripcion' => 'Mesa #' . $mesa->id,
                'tiempo' => $mesa->updated_at->diffForHumans()
            ];
        }
        
        // Ordenar por fecha más reciente
        usort($actividades, function ($a, $b) {
            return strcmp($b['tiempo'], $a['tiempo']);
        });
        
        return array_slice($actividades, 0, 8);
    }
}