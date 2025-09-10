<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Ticket;
use App\Models\Producto;
use App\Models\DetalleTicket;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::with(['tickets' => function($query) {
            $query->where('estado', 'abierto')->latest();
        }])->orderBy('numero')->get();
        
        return view('mesas.index', compact('mesas'));
    }

    public function create()
    {
        return view('mesas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|integer|unique:mesas,numero',
            'capacidad' => 'required|integer|min:1',
            'activa' => 'boolean'
        ]);

        Mesa::create([
            'numero' => $request->numero,
            'capacidad' => $request->capacidad,
            'activa' => $request->boolean('activa', true),
            'estado' => 'libre'
        ]);

        return redirect()->route('mesas.index')->with('success', 'Mesa creada exitosamente');
    }

    public function show(Mesa $mesa)
    {
        $ticketAbierto = $mesa->tickets()->where('estado', 'abierto')->first();
        $productos = Producto::where('activo', true)->get();
        
        return view('mesas.show', compact('mesa', 'ticketAbierto', 'productos'));
    }

    public function edit(Mesa $mesa)
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $request->validate([
            'numero' => 'required|integer|unique:mesas,numero,' . $mesa->id,
            'capacidad' => 'required|integer|min:1',
            'activa' => 'boolean'
        ]);

        $mesa->update([
            'numero' => $request->numero,
            'capacidad' => $request->capacidad,
            'activa' => $request->boolean('activa', $mesa->activa)
        ]);

        return redirect()->route('mesas.index')->with('success', 'Mesa actualizada exitosamente');
    }

    public function destroy(Mesa $mesa)
    {
        if ($mesa->tickets()->where('estado', 'abierto')->exists()) {
            return back()->with('error', 'No se puede eliminar una mesa con tickets abiertos');
        }

        $mesa->delete();
        return redirect()->route('mesas.index')->with('success', 'Mesa eliminada exitosamente');
    }

    public function abrirTicket(Request $request, Mesa $mesa)
    {
        if ($mesa->tickets()->where('estado', 'abierto')->exists()) {
            return back()->with('error', 'La mesa ya tiene un ticket abierto');
        }

        $numeroTicket = 'T' . str_pad($mesa->numero, 3, '0', STR_PAD_LEFT) . '-' . Carbon::now()->format('YmdHis');

        $ticket = Ticket::create([
            'numero_ticket' => $numeroTicket,
            'mesa_id' => $mesa->id,
            'tipo_venta' => 'mesa',
            'estado' => 'abierto'
        ]);

        $mesa->update(['estado' => 'ocupada']);

        return redirect()->route('mesas.show', $mesa)->with('success', 'Ticket abierto exitosamente');
    }

    public function agregarProducto(Request $request, Mesa $mesa)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'nullable|numeric|min:0'
        ]);

        $ticketAbierto = $mesa->tickets()->where('estado', 'abierto')->first();
        
        if (!$ticketAbierto) {
            return back()->with('error', 'No hay ticket abierto para esta mesa');
        }

        $producto = Producto::find($request->producto_id);
        $precioUnitario = $request->precio_unitario ?? $producto->precio;
        $cantidad = $request->cantidad;
        $subtotal = $precioUnitario * $cantidad;

        // Verificar si ya existe el producto en el ticket
        $detalleExistente = DetalleTicket::where('ticket_id', $ticketAbierto->id)
            ->where('producto_id', $producto->id)
            ->where('precio_unitario', $precioUnitario)
            ->first();

        if ($detalleExistente) {
            $detalleExistente->update([
                'cantidad' => $detalleExistente->cantidad + $cantidad,
                'subtotal' => ($detalleExistente->cantidad + $cantidad) * $precioUnitario
            ]);
        } else {
            DetalleTicket::create([
                'ticket_id' => $ticketAbierto->id,
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'subtotal' => $subtotal,
                'estado' => 'pendiente'
            ]);
        }

        // Actualizar totales del ticket
        $this->actualizarTotalesTicket($ticketAbierto);

        return back()->with('success', 'Producto agregado al ticket');
    }

    public function actualizarProducto(Request $request, Mesa $mesa, DetalleTicket $detalle)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0'
        ]);

        $detalle->update([
            'cantidad' => $request->cantidad,
            'precio_unitario' => $request->precio_unitario,
            'subtotal' => $request->cantidad * $request->precio_unitario
        ]);

        $this->actualizarTotalesTicket($detalle->ticket);

        return back()->with('success', 'Producto actualizado');
    }

    public function eliminarProducto(Mesa $mesa, DetalleTicket $detalle)
    {
        $ticket = $detalle->ticket;
        $detalle->delete();
        
        $this->actualizarTotalesTicket($ticket);

        return back()->with('success', 'Producto eliminado del ticket');
    }

    public function cerrarMesa(Request $request, Mesa $mesa)
    {
        $ticketAbierto = $mesa->tickets()->where('estado', 'abierto')->first();
        
        if (!$ticketAbierto) {
            return back()->with('error', 'No hay ticket abierto para cerrar');
        }

        $totalTicket = $ticketAbierto->total;

        // Si el total es 0, mostrar confirmación
        if ($totalTicket == 0) {
            if (!$request->has('confirmar_cero')) {
                return back()->with('warning', 'El total es $0. ¿Desea continuar?')
                           ->with('mostrar_confirmacion', true);
            }
        }

        return DB::transaction(function () use ($ticketAbierto, $mesa, $request, $totalTicket) {
            // Crear venta
            $numeroVenta = 'V-' . Carbon::now()->format('YmdHis');
            
            $venta = Venta::create([
                'ticket_id' => $ticketAbierto->id,
                'numero_venta' => $numeroVenta,
                'fecha_venta' => Carbon::now()->toDateString(),
                'hora_venta' => Carbon::now()->toTimeString(),
                'subtotal' => $ticketAbierto->subtotal,
                'propina' => $request->propina ?? 0,
                'total' => $totalTicket + ($request->propina ?? 0),
                'forma_pago' => $request->forma_pago ?? 'efectivo',
                'pago_efectivo' => $request->pago_efectivo ?? $totalTicket,
                'pago_tarjeta' => $request->pago_tarjeta ?? 0,
                'cambio' => $request->cambio ?? 0,
                'mesa_id' => $mesa->id,
                'tipo_venta' => 'mesa',
                'estado' => 'completada'
            ]);

            // Crear detalles de venta
            foreach ($ticketAbierto->detalles as $detalle) {
                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $detalle->producto_id,
                    'cantidad' => $detalle->cantidad,
                    'precio_unitario' => $detalle->precio_unitario,
                    'subtotal' => $detalle->subtotal
                ]);

                // Actualizar stock si es necesario
                $producto = $detalle->producto;
                if ($producto->stock > 0) {
                    $producto->decrement('stock', $detalle->cantidad);
                }
            }

            // Cerrar ticket y liberar mesa
            $ticketAbierto->update(['estado' => 'cerrado']);
            $mesa->update(['estado' => 'libre']);

            return redirect()->route('mesas.index')->with('success', 'Mesa cerrada y venta registrada exitosamente');
        });
    }

    private function actualizarTotalesTicket(Ticket $ticket)
    {
        $subtotal = $ticket->detalles()->sum('subtotal');
        $ticket->update([
            'subtotal' => $subtotal,
            'total' => $subtotal + $ticket->propina
        ]);
    }
}