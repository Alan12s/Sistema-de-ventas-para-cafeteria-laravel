<?
namespace App\Http\Controllers;

use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class TicketController extends Controller
{
    /**
     * Generar PDF del ticket de una venta.
     */
    public function generarPDF(Venta $venta): Response
    {
        $venta->load('detalles.producto', 'mesa');

        $pdf = Pdf::loadView('tickets.show', compact('venta'))
            ->setPaper('a6', 'portrait'); // formato pequeño tipo ticket

        return $pdf->download('ticket_venta_' . $venta->id . '.pdf');
    }
}
