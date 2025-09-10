<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_barras',
        'nombre',
        'descripcion',
        'categoria_id',  // AGREGAR según migración actualizada
        'precio',
        'stock',
        'stock_minimo',
        'activo',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
        'stock_minimo' => 'integer',
        'activo' => 'boolean',
    ];

    // AGREGAR relaciones que faltaban
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function ventaDetalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    public function detalleTickets()
    {
        return $this->hasMany(DetalleTicket::class);
    }

    public function movimientosStock()
    {
        return $this->hasMany(MovimientoStock::class);
    }

    // Scope para productos activos (ya existía)
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Scope para productos con stock bajo (ya existía)
    public function scopeStockBajo($query)
    {
        return $query->whereRaw('stock <= stock_minimo');
    }

    // AGREGAR scope para sin stock
    public function scopeSinStock($query)
    {
        return $query->where('stock', 0);
    }

    // Accessor para mostrar el estado del stock (ya existía, MEJORAR)
    public function getEstadoStockAttribute()
    {
        if ($this->stock <= 0) {
            return 'Sin stock';
        } elseif ($this->stock <= $this->stock_minimo) {
            return 'Stock bajo';
        }
        return 'Stock normal';
    }

    // AGREGAR accessor para status simplificado
    public function getStockStatusAttribute()
    {
        if ($this->stock == 0) {
            return 'sin_stock';
        } elseif ($this->stock <= $this->stock_minimo) {
            return 'stock_bajo';
        }
        return 'stock_normal';
    }

    // Accessor para clase CSS del estado del stock (ya existía, MEJORAR)
    public function getClaseStockAttribute()
    {
        if ($this->stock <= 0) {
            return 'text-danger';
        } elseif ($this->stock <= $this->stock_minimo) {
            return 'text-warning';
        }
        return 'text-success';
    }

    // AGREGAR accessor para color de estado
    public function getStockStatusColorAttribute()
    {
        switch ($this->stock_status) {
            case 'sin_stock':
                return 'danger';
            case 'stock_bajo':
                return 'warning';
            default:
                return 'success';
        }
    }
}