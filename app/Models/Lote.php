<?php

namespace App\Models;

use App\Traits\BelongsToEmpresa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Builder;

class Lote extends Model
{
    use HasFactory, SoftDeletes, BelongsToEmpresa;

    protected $fillable = [
        'empresa_id',
        'epp_id',
        'codigo_lote',
        'cantidad_inicial',
        'cantidad_actual',
        'fecha_ingreso',
        'fecha_vencimiento',
        'proveedor',
        'numero_factura',
        'observaciones',
        'estado',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_vencimiento' => 'date',
        'cantidad_inicial' => 'integer',
        'cantidad_actual' => 'integer',
    ];

    public function epp(): BelongsTo
    {
        return $this->belongsTo(Epp::class);
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoStock::class);
    }

    public function archivosAdjuntos(): MorphMany
    {
        return $this->morphMany(ArchivoAdjunto::class, 'adjuntable');
    }

    // Scopes
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('estado', 'activo')
                     ->where('cantidad_actual', '>', 0);
    }

    public function scopeNoVencidos(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('fecha_vencimiento')
              ->orWhere('fecha_vencimiento', '>', now());
        });
    }

    public function scopeVencidos(Builder $query): Builder
    {
        return $query->whereNotNull('fecha_vencimiento')
                     ->where('fecha_vencimiento', '<=', now());
    }

    public function scopeFefo(Builder $query): Builder
    {
        return $query->activos()
                     ->noVencidos()
                     ->orderByRaw('fecha_vencimiento IS NULL, fecha_vencimiento ASC');
    }

    public function estaVencido(): bool
    {
        return $this->fecha_vencimiento && $this->fecha_vencimiento->isPast();
    }

    public function proximoAVencer(int $dias = 30): bool
    {
        return $this->fecha_vencimiento
            && !$this->estaVencido()
            && $this->fecha_vencimiento->diffInDays(now()) <= $dias;
    }
}
