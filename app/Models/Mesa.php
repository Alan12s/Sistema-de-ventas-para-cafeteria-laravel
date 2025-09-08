<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    use HasFactory;
    
    protected $table = 'mesas';
    
    protected $fillable = ['nombre', 'activa'];

    protected $casts = [
        'activa' => 'boolean'
    ];

    // Relación con ventas (existente)
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    // Relación con tickets
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // Relación con tickets activos
    public function ticketsActivos()
    {
        return $this->hasMany(Ticket::class)->where('estado', 'activo');
    }

    // Verificar si la mesa tiene tickets activos
    public function tieneTicketActivo()
    {
        return $this->ticketsActivos()->exists();
    }

    // Obtener el ticket activo de la mesa
    public function ticketActivo()
    {
        return $this->ticketsActivos()->first();
    }
}