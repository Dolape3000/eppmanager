<?php

namespace App\Models;

use App\Traits\BelongsToEmpresa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Asignacion extends Model
{
    use HasFactory, SoftDeletes, BelongsToEmpresa;

    protected $table = 'asignaciones';

    protected $fillable = [
        'empresa_id',
        'trabajador_id',
        'user_id',
        'codigo',
        'fecha_entrega',
        'observaciones',
        'firma_trabajador',
        'estado',
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
    ];

    public const ESTADO_ENTREGADA = 'entregada';
    public const ESTADO_DEVUELTA = 'devuelta';
    public const ESTADO_PARCIAL = 'parcial';
    public const ESTADO_ANULADA = 'anulada';

    public function trabajador(): BelongsTo
    {
        return $this->belongsTo(Trabajador::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(AsignacionDetalle::class);
    }

    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class);
    }

    public function scopeEntregadas(Builder $query): Builder
    {
        return $query->where('estado', self::ESTADO_ENTREGADA);
    }

    public function scopeAnuladas(Builder $query): Builder
    {
        return $query->where('estado', self::ESTADO_ANULADA);
    }

    public function getEstadoBadgeClassAttribute(): string
    {
        return match($this->estado) {
            self::ESTADO_ENTREGADA => 'bg-success',
            self::ESTADO_DEVUELTA => 'bg-info',
            self::ESTADO_PARCIAL => 'bg-warning',
            self::ESTADO_ANULADA => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function getEstadoLabelAttribute(): string
    {
        return match($this->estado) {
            self::ESTADO_ENTREGADA => 'Entregada',
            self::ESTADO_DEVUELTA => 'Devuelta',
            self::ESTADO_PARCIAL => 'Parcial',
            self::ESTADO_ANULADA => 'Anulada',
            default => ucfirst($this->estado),
        };
    }

    public static function generarCodigo(int $empresaId): string
    {
        $ultimo = static::withoutGlobalScopes()
            ->where('empresa_id', $empresaId)
            ->count();
        return 'ASG-' . str_pad($ultimo + 1, 6, '0', STR_PAD_LEFT);
    }
}
