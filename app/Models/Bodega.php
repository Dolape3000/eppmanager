<?php

namespace App\Models;

use App\Traits\BelongsToEmpresa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bodega extends Model
{
    use HasFactory, SoftDeletes, BelongsToEmpresa;

    protected $fillable = [
        'empresa_id',
        'nombre',
        'direccion',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function sububicaciones(): HasMany
    {
        return $this->hasMany(Sububicacion::class);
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
