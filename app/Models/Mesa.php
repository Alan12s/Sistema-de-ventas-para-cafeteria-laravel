<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    use HasFactory;
    
    protected $table = 'mesas';
    
    protected $fillable = [
        'numero',      // CAMBIAR de 'nombre' a 'numero' según migración
        'capacidad',   // AGREGAR según migración
        'activa',
        'estado'       // AGREGAR según migración
    ];

    protected $casts = [
        'numero' => 'integer',
        'capacidad' => 'integer',
        'activa' => 'boolean'
    ];

    // Relación con ventas (ya existía)
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    // Relación con tickets (ya existía)
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // MODIFICAR relación con tickets activos
    public function ticketsAbiertos()
    {
        return $this->hasMany(Ticket::class)->where('estado', 'abierto');
    }

    // AGREGAR relación con ticket abierto (singular)
    public function ticketAbierto()
    {
        return $this->hasOne(Ticket::class)->where('estado', 'abierto');
    }

    // MODIFICAR método para verificar tickets activos
    public function tieneTicketAbierto()
    {
        return $this->ticketsAbiertos()->exists();
    }

    // MODIFICAR método para obtener ticket activo
    public function ticketAbiertoActual()
    {
        return $this->ticketsAbiertos()->first();
    }

    // AGREGAR scopes
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    public function scopeLibres($query)
    {
        return $query->where('estado', 'libre')->where('activa', true);
    }

    public function scopeOcupadas($query)
    {
        return $query->where('estado', 'ocupada');
    }

    // AGREGAR accessors
    public function getEstadoColorAttribute()
    {
        switch ($this->estado) {
            case 'libre':
                return 'success';
            case 'ocupada':
                return 'danger';
            case 'reservada':
                return 'warning';
            default:
                return 'secondary';
        }
    }

    public function getTieneTicketAbiertoAttribute()
    {
        return $this->tickets()->where('estado', 'abierto')->exists();
    }
}