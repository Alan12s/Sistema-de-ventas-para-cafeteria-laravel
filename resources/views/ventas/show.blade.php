@extends('layouts.app')

@section('title', 'Detalle Venta #'.$venta->id)

@section('content')
<h2>Venta #{{ $venta->id }}</h2>
<p>Mesa: {{ $venta->mesa->nombre }}</p>
<p>Fecha: {{ $venta->created_at->format('d/m/Y H:i') }}</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio Unitario</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($venta->detalles as $detalle)
        <tr>
            <td>{{ $detalle->producto->nombre }}</td>
            <td>{{ $detalle->cantidad }}</td>
            <td>${{ number_format($detalle->precio_unitario, 2) }}</td>
            <td>${{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3" class="text-end">Total:</th>
            <th>${{ number_format($venta->total, 2) }}</th>
        </tr>
    </tfoot>
</table>

<a href="{{ route('ventas.index') }}" class="btn btn-secondary">Volver</a>
<a href="{{ route('ventas.show', $venta->id) }}?pdf=true" class="btn btn-primary">Generar PDF</a>
@endsection
