@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Ventas Registradas</h2>
    <div>
        <a href="{{ route('ventas.export.excel') }}" class="btn btn-success me-2">
            Exportar a Excel
        </a>
        <a href="{{ route('ventas.create') }}" class="btn btn-primary">
            Nueva Venta
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Mesa</th>
            <th>Total</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ventas as $venta)
        <tr>
            <td>{{ $venta->id }}</td>
            <td>{{ $venta->mesa->nombre }}</td>
            <td>${{ number_format($venta->total, 2) }}</td>
            <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
            <td>
                <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-sm btn-info">Ver</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
