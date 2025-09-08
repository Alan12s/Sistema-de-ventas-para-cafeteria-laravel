<?

namespace App\Exports;

use App\Models\Venta;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VentasExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Venta::with('mesa')
            ->get()
            ->map(function ($venta) {
                return [
                    'ID' => $venta->id,
                    'Mesa' => $venta->mesa->id,
                    'Total' => $venta->total,
                    'Fecha' => $venta->created_at->format('d/m/Y H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'Mesa', 'Total', 'Fecha'];
    }
}
