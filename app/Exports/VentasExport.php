<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VentasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $ventas;
    protected $periodo;

    public function __construct($ventas, $periodo)
    {
        $this->ventas = $ventas;
        $this->periodo = $periodo;
    }

    public function collection()
    {
        return $this->ventas;
    }

    public function headings(): array
    {
        return [
            'Número de Venta',
            'Fecha',
            'Hora',
            'Mesa',
            'Tipo Venta',
            'Subtotal',
            'Propina',
            'Total',
            'Forma de Pago',
            'Pago Efectivo',
            'Pago Tarjeta',
            'Cambio',
            'Estado',
            'Productos'
        ];
    }

    public function map($venta): array
    {
        $productos = $venta->detalles->map(function ($detalle) {
            return $detalle->producto->nombre . ' (x' . $detalle->cantidad . ')';
        })->implode(', ');

        return [
            $venta->numero_venta,
            $venta->fecha_venta,
            $venta->hora_venta,
            $venta->mesa ? 'Mesa ' . $venta->mesa->numero : 'Para llevar',
            $venta->tipo_venta,
            '$' . number_format($venta->subtotal, 2),
            '$' . number_format($venta->propina, 2),
            '$' . number_format($venta->total, 2),
            ucfirst($venta->forma_pago),
            '$' . number_format($venta->pago_efectivo, 2),
            '$' . number_format($venta->pago_tarjeta, 2),
            '$' . number_format($venta->cambio, 2),
            ucfirst($venta->estado),
            $productos
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Ventas ' . $this->periodo;
    }
}