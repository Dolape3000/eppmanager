<?php

namespace App\Models;

use App\Traits\BelongsToEmpresa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoStock extends Model
{
    use BelongsToEmpresa;

    protected $table = 'movimientos_stock';

    protected $fillable = [
        'empresa_id',
        'epp_id',
        'lote_id',
        'user_id',
        'tipo',
        'cantidad',
        'stock_anterior',
        'stock_posterior',
        'descripcion',
        'referencia_tipo',
        'referencia_id',
    ];

    public const TIPO_INGRESO = 'ingreso';
    public const TIPO_ASIGNACION = 'asignacion';
    public const TIPO_DEVOLUCION = 'devolucion';
    public const TIPO_BAJA = 'baja';
    public const TIPO_AJUSTE = 'ajuste';

    protected $casts = [
        'cantidad' => 'integer',
        'stock_anterior' => 'integer',
        'stock_posterior' => 'integer',
    ];

    public function epp(): BelongsTo
    {
        return $this->belongsTo(Epp::class);
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getTipoLabelAttribute(): string
    {
        return match($this->tipo) {
            self::TIPO_INGRESO => 'Ingreso',
            self::TIPO_ASIGNACION => 'Asignacion',
            self::TIPO_DEVOLUCION => 'Devolucion',
            self::TIPO_BAJA => 'Baja',
            self::TIPO_AJUSTE => 'Ajuste',
            default => $this->tipo,
        };
    }

    public function getTipoBadgeClassAttribute(): string
    {
        return match($this->tipo) {
            self::TIPO_INGRESO => 'bg-success',
            self::TIPO_ASIGNACION => 'bg-primary',
            self::TIPO_DEVOLUCION => 'bg-info',
            self::TIPO_BAJA => 'bg-danger',
            self::TIPO_AJUSTE => 'bg-warning',
            default => 'bg-secondary',
        };
    }
}
