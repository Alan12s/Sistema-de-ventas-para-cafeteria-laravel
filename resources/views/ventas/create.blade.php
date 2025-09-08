@extends('layouts.app')

@section('title', 'Vender Productos')

@section('content')
<h2>Registrar Venta</h2>

<form action="{{ route('ventas.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="mesa_id" class="form-label">Seleccionar Mesa</label>
        <select name="mesa_id" class="form-control" required>
            @foreach($mesas as $mesa)
            <option value="{{ $mesa->id }}">{{ $mesa->nombre }} @if($mesa->activa) (Abierta) @endif</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="productos" class="form-label">Productos</label>
        <select name="productos[]" class="form-control" multiple required>
            @foreach($productos as $producto)
            <option value="{{ $producto->id }}">{{ $producto->nombre }} - ${{ $producto->precio }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="cantidades" class="form-label">Cantidad por producto</label>
        <input type="text" name="cantidades[]" class="form-control" placeholder="Separar cantidades por comas" required>
    </div>

    <button type="submit" class="btn btn-primary">Finalizar Venta</button>
</form>
@endsection
