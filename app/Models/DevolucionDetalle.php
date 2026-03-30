<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DevolucionDetalle extends Model
{
    protected $table = 'devolucion_detalle';

    protected $fillable = [
        'devolucion_id',
        'asignacion_detalle_id',
        'epp_id',
        'cantidad_devuelta',
        'estado_epp',
        'observaciones',
    ];

    protected $casts = [
        'cantidad_devuelta' => 'integer',
    ];

    public function devolucion(): BelongsTo
    {
        return $this->belongsTo(Devolucion::class);
    }

    public function asignacionDetalle(): BelongsTo
    {
        return $this->belongsTo(AsignacionDetalle::class);
    }

    public function epp(): BelongsTo
    {
        return $this->belongsTo(Epp::class);
    }
}
