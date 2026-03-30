<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsignacionDetalle extends Model
{
    protected $table = 'asignacion_detalle';

    protected $fillable = [
        'asignacion_id',
        'epp_id',
        'lote_id',
        'cantidad',
        'cantidad_devuelta',
        'observaciones',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'cantidad_devuelta' => 'integer',
    ];

    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(Asignacion::class);
    }

    public function epp(): BelongsTo
    {
        return $this->belongsTo(Epp::class);
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }

    public function getCantidadPendienteAttribute(): int
    {
        return $this->cantidad - $this->cantidad_devuelta;
    }
}
