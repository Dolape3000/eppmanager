<?php

namespace App\Models;

use App\Traits\BelongsToEmpresa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Epp extends Model
{
    use HasFactory, SoftDeletes, BelongsToEmpresa;

    protected $table = 'epp';

    protected $fillable = [
        'empresa_id',
        'categoria_id',
        'bodega_id',
        'sububicacion_id',
        'nombre',
        'codigo_interno',
        'marca',
        'modelo',
        'descripcion',
        'imagen',
        'stock_actual',
        'stock_minimo',
        'estado',
    ];

    protected $casts = [
        'stock_actual' => 'integer',
        'stock_minimo' => 'integer',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function bodega(): BelongsTo
    {
        return $this->belongsTo(Bodega::class);
    }

    public function sububicacion(): BelongsTo
    {
        return $this->belongsTo(Sububicacion::class);
    }

    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class);
    }

    public function lotesActivos(): HasMany
    {
        return $this->hasMany(Lote::class)
            ->where('estado', 'activo')
            ->where('cantidad_actual', '>', 0)
            ->where(function ($q) {
                $q->whereNull('fecha_vencimiento')
                  ->orWhere('fecha_vencimiento', '>', now());
            })
            ->orderBy('fecha_vencimiento', 'asc');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoStock::class);
    }

    public function asignacionDetalles(): HasMany
    {
        return $this->hasMany(AsignacionDetalle::class);
    }

    // Scopes
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('estado', 'activo');
    }

    public function scopeStockBajo(Builder $query): Builder
    {
        return $query->whereColumn('stock_actual', '<', 'stock_minimo')
                     ->where('stock_actual', '>', 0);
    }

    public function scopeAgotados(Builder $query): Builder
    {
        return $query->where('stock_actual', '<=', 0);
    }

    public function scopeConLotesVencidos(Builder $query): Builder
    {
        return $query->whereHas('lotes', function ($q) {
            $q->where('estado', 'activo')
              ->where('cantidad_actual', '>', 0)
              ->where('fecha_vencimiento', '<=', now());
        });
    }

    public function recalcularStock(): void
    {
        $this->stock_actual = $this->lotes()
            ->where('estado', 'activo')
            ->where(function ($q) {
                $q->whereNull('fecha_vencimiento')
                  ->orWhere('fecha_vencimiento', '>', now());
            })
            ->sum('cantidad_actual');
        $this->save();
    }
}
