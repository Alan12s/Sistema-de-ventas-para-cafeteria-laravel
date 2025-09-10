<?php
// ==============================================
// ACTUALIZAR app/Models/Venta.php
// ==============================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'ticket_id',        // AGREGAR esta línea (faltaba según migración)
        'numero_venta',
        'fecha_venta',
        'hora_venta',
        'subtotal',
        'propina',
        'total',
        'forma_pago',
        'pago_efectivo',
        'pago_tarjeta',
        'cambio',
        'mesa_id',          // AGREGAR esta línea (faltaba según migración)
        'tipo_venta',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'fecha_venta' => 'date',
        'hora_venta' => 'datetime:H:i:s',
        'subtotal' => 'decimal:2',
        'propina' => 'decimal:2',
        'total' => 'decimal:2',
        'pago_efectivo' => 'decimal:2',
        'pago_tarjeta' => 'decimal:2',
        'cambio' => 'decimal:2',
    ];

    // AGREGAR estas relaciones que faltaban
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    // Relación con detalles de venta (ya existía)
    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    // AGREGAR relación con movimientos de stock
    public function movimientosStock()
    {
        return $this->hasMany(MovimientoStock::class, 'referencia_id')
                    ->where('referencia_tipo', 'venta');
    }

    // Scope para ventas completadas (ya existía)
    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completada');
    }

    // AGREGAR scope para ventas anuladas
    public function scopeAnuladas($query)
    {
        return $query->where('estado', 'anulada');
    }

    // Scope para ventas de hoy (ya existía)
    public function scopeHoy($query)
    {
        return $query->whereDate('fecha_venta', Carbon::today());
    }

    // AGREGAR scope para rango de fechas
    public function scopeEntreFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_venta', [$fechaInicio, $fechaFin]);
    }

    // Accessor para mostrar el número de venta formateado (ya existía)
    public function getNumeroFormateadoAttribute()
    {
        return $this->numero_venta; // Simplificar, ya viene como string desde migración
    }

    // Accessor para mostrar la fecha y hora formateada (ya existía)
    public function getFechaHoraFormateadaAttribute()
    {
        return $this->fecha_venta->format('d/m/Y') . ' ' . Carbon::parse($this->hora_venta)->format('H:i');
    }

    // AGREGAR accessors individuales
    public function getFechaFormateadaAttribute()
    {
        return $this->fecha_venta->format('d/m/Y');
    }

    public function getHoraFormateadaAttribute()
    {
        return Carbon::parse($this->hora_venta)->format('H:i');
    }

    // Boot method para eventos del modelo (MODIFICAR)
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($venta) {
            if (empty($venta->fecha_venta)) {
                $venta->fecha_venta = Carbon::now()->toDateString();
            }
            if (empty($venta->hora_venta)) {
                $venta->hora_venta = Carbon::now()->toTimeString();
            }
            // Remover auto-generación de numero_venta, se maneja en controlador
        });
    }
}