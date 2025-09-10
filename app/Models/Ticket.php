<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_ticket',
        'mesa_id',
        'tipo_venta',
        'subtotal',
        'propina',
        'total',
        'pago_efectivo',
        'pago_tarjeta',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'propina' => 'decimal:2',
        'total' => 'decimal:2',
        'pago_efectivo' => 'decimal:2',
        'pago_tarjeta' => 'decimal:2'
    ];

    // Relaciones (ya existían)
    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleTicket::class);
    }

    public function venta()
    {
        return $this->hasOne(Venta::class);
    }

    // AGREGAR scopes
    public function scopeAbiertos($query)
    {
        return $query->where('estado', 'abierto');
    }

    public function scopeCerrados($query)
    {
        return $query->where('estado', 'cerrado');
    }

    public function scopeAnulados($query)
    {
        return $query->where('estado', 'anulado');
    }

    // AGREGAR accessors
    public function getEstadoColorAttribute()
    {
        switch ($this->estado) {
            case 'abierto':
                return 'primary';
            case 'cerrado':
                return 'success';
            case 'anulado':
                return 'danger';
            default:
                return 'secondary';
        }
    }

    public function getTieneProductosPendientesAttribute()
    {
        return $this->detalles()
                   ->where('estado', 'pendiente')
                   ->exists();
    }
}