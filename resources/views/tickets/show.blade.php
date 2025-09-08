<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket Venta #{{ $venta->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .center { text-align: center; }
        .totales { margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="center">
        <h3>Cafetería</h3>
        <p>Ticket de Venta #{{ $venta->id }}</p>
        <p>Mesa: {{ $venta->mesa->id }}</p>
        <p>Fecha: {{ $venta->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <hr>

    <table width="100%">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>${{ number_format($detalle->precio, 2) }}</td>
                    <td>${{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="totales">Total: ${{ number_format($venta->total, 2) }}</p>
    <p class="center">¡Gracias por su compra!</p>
</body>
</html>
