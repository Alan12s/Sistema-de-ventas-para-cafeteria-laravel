<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Mesa;
use App\Models\Producto;
use App\Models\VentaDetalle;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\VentasExport;
use Maatwebsite\Excel\Facades\Excel;

class VentaController extends Controller
{
    /**
     * Mostrar todas las ventas.
     */
    public function index()
    {
        // Obtener ventas con mesa y total calculado
        $ventas = Venta::with('mesa', 'detalles.producto')->orderBy('id', 'desc')->get();
        return view('ventas.index', compact('ventas'));
    }

    /**
     * Mostrar una venta específica.
     */
    public function show(Venta $venta)
    {
        $venta->load('mesa', 'detalles.producto'); // Cargar relaciones
        return view('ventas.show', compact('venta'));
    }

    /**
     * Formulario de creación de venta.
     */
    public function create()
    {
        $mesas = Mesa::where('activa', true)->get();
        $productos = Producto::all();
        return view('ventas.create', compact('mesas', 'productos'));
    }

    /**
     * Guardar venta y detalles.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mesa_id' => 'required|exists:mesas,id',
            'productos' => 'required|array',
            'cantidades' => 'required|array'
        ]);

        $venta = Venta::create([
            'mesa_id' => $request->mesa_id,
            'total' => 0 // Se calculará después
        ]);

        $total = 0;

        foreach ($request->productos as $index => $producto_id) {
            $producto = Producto::findOrFail($producto_id);
            $cantidad = $request->cantidades[$index];

            $venta->detalles()->create([
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio
            ]);

            $total += $producto->precio * $cantidad;

            // Descontar stock
            $producto->decrement('stock', $cantidad);
        }

        $venta->update(['total' => $total]);

        return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente.');
    }
    public function pdf(Venta $venta)
{
    $venta->load('mesa', 'detalles.producto'); // Cargar relaciones
    $pdf = Pdf::loadView('ventas.ticket', compact('venta'));
    return $pdf->download('ticket_venta_'.$venta->id.'.pdf');
}
public function exportExcel()
{
    return Excel::download(new VentasExport, 'ventas.xlsx');
}
    
}
