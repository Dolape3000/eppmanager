<?php

namespace App\Models;

use App\Traits\BelongsToEmpresa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ArchivoAdjunto extends Model
{
    use BelongsToEmpresa;

    protected $table = 'archivos_adjuntos';

    protected $fillable = [
        'empresa_id',
        'adjuntable_type',
        'adjuntable_id',
        'nombre_original',
        'nombre_archivo',
        'ruta',
        'mime_type',
        'tamano',
        'user_id',
    ];

    protected $casts = [
        'tamano' => 'integer',
    ];

    public function adjuntable(): MorphTo
    {
        return $this->morphTo();
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
