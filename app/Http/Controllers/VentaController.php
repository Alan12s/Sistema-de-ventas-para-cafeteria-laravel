<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\VentaDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VentasExport;

class VentaController extends Controller
{
    /**
     * Mostrar todas las ventas.
     */
    public function index()
    {
        $ventas = Venta::with('detalles.producto')
                      ->orderBy('created_at', 'desc')
                      ->paginate(20);
        
        // Estadísticas del día
        $ventasHoy = Venta::hoy()->completadas()->sum('total');
        $cantidadVentasHoy = Venta::hoy()->completadas()->count();

        return view('ventas.index', compact('ventas', 'ventasHoy', 'cantidadVentasHoy'));
    }

    /**
     * Mostrar formulario de creación de venta.
     */
    public function create()
    {
        $productos = Producto::activos()->orderBy('nombre')->get();
        return view('ventas.create', compact('productos'));
    }

    /**
     * Guardar nueva venta.
     */
    public function store(Request $request)
    {
        $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'forma_pago' => 'required|in:efectivo,tarjeta,mixto',
            'pago_efectivo' => 'required_if:forma_pago,efectivo,mixto|numeric|min:0',
            'pago_tarjeta' => 'required_if:forma_pago,tarjeta,mixto|numeric|min:0',
            'propina' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();

        try {
            // Crear la venta
            $venta = new Venta();
            $venta->tipo_venta = 'para_llevar';
            $venta->forma_pago = $request->forma_pago;
            $venta->pago_efectivo = $request->pago_efectivo ?? 0;
            $venta->pago_tarjeta = $request->pago_tarjeta ?? 0;
            $venta->propina = $request->propina ?? 0;
            $venta->observaciones = $request->observaciones;
            $venta->estado = 'completada';

            $subtotal = 0;

            // Validar stock y calcular subtotal
            foreach ($request->productos as $productoData) {
                $producto = Producto::find($productoData['id']);
                
                if ($producto->stock < $productoData['cantidad']) {
                    throw new \Exception("Stock insuficiente para el producto: {$producto->nombre}. Stock disponible: {$producto->stock}");
                }

                $subtotal += $producto->precio * $productoData['cantidad'];
            }

            $venta->subtotal = $subtotal;
            $venta->total = $subtotal + ($request->propina ?? 0);

            // Calcular cambio si es pago en efectivo
            if ($request->forma_pago === 'efectivo') {
                $venta->cambio = $request->pago_efectivo - $venta->total;
                if ($venta->cambio < 0) {
                    throw new \Exception('El monto en efectivo es insuficiente.');
                }
            } elseif ($request->forma_pago === 'mixto') {
                $totalPagado = $request->pago_efectivo + $request->pago_tarjeta;
                if ($totalPagado < $venta->total) {
                    throw new \Exception('El monto total pagado es insuficiente.');
                }
                $venta->cambio = max(0, $request->pago_efectivo - ($venta->total - $request->pago_tarjeta));
            }

            $venta->save();

            // Crear los detalles de venta y actualizar stock
            foreach ($request->productos as $productoData) {
                $producto = Producto::find($productoData['id']);

                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $productoData['cantidad'],
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $producto->precio * $productoData['cantidad']
                ]);

                // Actualizar stock
                $producto->decrement('stock', $productoData['cantidad']);
            }

            DB::commit();

            return redirect()->route('ventas.show', $venta)
                           ->with('success', 'Venta registrada exitosamente. Venta #' . $venta->numero_formateado);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Mostrar detalle de venta.
     */
    public function show(Venta $venta)
    {
        $venta->load('detalles.producto');
        return view('ventas.show', compact('venta'));
    }

    /**
     * Anular una venta.
     */
    public function anular(Venta $venta)
    {
        if ($venta->estado === 'anulada') {
            return back()->with('error', 'La venta ya está anulada.');
        }

        DB::beginTransaction();

        try {
            // Restaurar stock
            foreach ($venta->detalles as $detalle) {
                $detalle->producto->increment('stock', $detalle->cantidad);
            }

            // Marcar venta como anulada
            $venta->update(['estado' => 'anulada']);

            DB::commit();

            return back()->with('success', 'Venta anulada exitosamente. Stock restaurado.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al anular la venta: ' . $e->getMessage());
        }
    }

    /**
     * Buscar productos por nombre o código (AJAX).
     */
    public function buscarProductos(Request $request)
    {
        $termino = $request->get('q', '');
        
        $productos = Producto::activos()
            ->where(function($query) use ($termino) {
                $query->where('nombre', 'LIKE', "%{$termino}%")
                      ->orWhere('codigo_barras', 'LIKE', "%{$termino}%");
            })
            ->select('id', 'nombre', 'precio', 'stock', 'codigo_barras')
            ->limit(10)
            ->get();

        return response()->json($productos);
    }

    /**
     * Obtener producto individual (AJAX).
     */
    public function obtenerProducto(Producto $producto)
    {
        return response()->json([
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => $producto->precio,
            'stock' => $producto->stock,
            'codigo_barras' => $producto->codigo_barras
        ]);
    }

    public function reportes(Request $request)
{
    $fechaHoy = Carbon::now()->toDateString();
    $fechaInicio = Carbon::now()->startOfMonth()->toDateString();
    $fechaFin = Carbon::now()->endOfMonth()->toDateString();

    // Ventas del día
    $ventasHoy = Venta::with(['detalles.producto', 'mesa'])
        ->whereDate('fecha_venta', $fechaHoy)
        ->where('estado', 'completada')
        ->latest()
        ->get();

    // Ventas del mes
    $ventasMes = Venta::with(['detalles.producto', 'mesa'])
        ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
        ->where('estado', 'completada')
        ->latest()
        ->get();

    // Estadísticas del día
    $totalVentasHoy = $ventasHoy->sum('total');
    $cantidadVentasHoy = $ventasHoy->count();
    $propinaHoy = $ventasHoy->sum('propina');

    // Estadísticas del mes
    $totalVentasMes = $ventasMes->sum('total');
    $cantidadVentasMes = $ventasMes->count();
    $propinaMes = $ventasMes->sum('propina');

    // Productos más vendidos del día
    $productosMasVendidosHoy = VentaDetalle::join('ventas', 'venta_detalles.venta_id', '=', 'ventas.id')
        ->join('productos', 'venta_detalles.producto_id', '=', 'productos.id')
        ->whereDate('ventas.fecha_venta', $fechaHoy)
        ->where('ventas.estado', 'completada')
        ->select('productos.nombre', DB::raw('SUM(venta_detalles.cantidad) as total_vendido'))
        ->groupBy('productos.id', 'productos.nombre')
        ->orderByDesc('total_vendido')
        ->limit(5)
        ->get();

    return view('ventas.reportes', compact(
        'ventasHoy', 'ventasMes', 'totalVentasHoy', 'cantidadVentasHoy', 'propinaHoy',
        'totalVentasMes', 'cantidadVentasMes', 'propinaMes', 'productosMasVendidosHoy',
        'fechaHoy'
    ));
}

public function ventasPorFecha(Request $request)
{
    $request->validate([
        'fecha' => 'required|date'
    ]);

    $fecha = $request->fecha;
    
    $ventas = Venta::with(['detalles.producto', 'mesa'])
        ->whereDate('fecha_venta', $fecha)
        ->where('estado', 'completada')
        ->latest()
        ->get();

    $totalVentas = $ventas->sum('total');
    $cantidadVentas = $ventas->count();
    $propina = $ventas->sum('propina');

    return view('ventas.por-fecha', compact('ventas', 'fecha', 'totalVentas', 'cantidadVentas', 'propina'));
}

public function exportarExcelDia($fecha = null)
{
    $fecha = $fecha ?? Carbon::now()->toDateString();
    
    $ventas = Venta::with(['detalles.producto', 'mesa'])
        ->whereDate('fecha_venta', $fecha)
        ->where('estado', 'completada')
        ->latest()
        ->get();

    $fileName = 'ventas_' . Carbon::parse($fecha)->format('Y_m_d') . '.xlsx';
    
    return Excel::download(new VentasExport($ventas, $fecha), $fileName);
}

public function exportarExcelMes($mes = null, $año = null)
{
    $año = $año ?? Carbon::now()->year;
    $mes = $mes ?? Carbon::now()->month;
    
    $fechaInicio = Carbon::createFromDate($año, $mes, 1)->startOfMonth();
    $fechaFin = Carbon::createFromDate($año, $mes, 1)->endOfMonth();
    
    $ventas = Venta::with(['detalles.producto', 'mesa'])
        ->whereBetween('fecha_venta', [$fechaInicio->toDateString(), $fechaFin->toDateString()])
        ->where('estado', 'completada')
        ->latest()
        ->get();

    $fileName = 'ventas_' . $fechaInicio->format('Y_m') . '.xlsx';
    
    return Excel::download(new VentasExport($ventas, $fechaInicio->format('Y-m')), $fileName);
}

}