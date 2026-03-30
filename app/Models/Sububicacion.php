<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sububicacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sububicaciones';

    protected $fillable = [
        'bodega_id',
        'nombre',
        'tipo',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function bodega(): BelongsTo
    {
        return $this->belongsTo(Bodega::class);
    }

    public function epps(): HasMany
    {
        return $this->hasMany(Epp::class);
    }

    public function tieneEppsAsociados(): bool
    {
        return $this->epps()->exists();
    }
}
