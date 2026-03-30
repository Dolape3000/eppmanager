<?php

namespace App\Models;

use App\Traits\BelongsToEmpresa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trabajador extends Model
{
    use HasFactory, SoftDeletes, BelongsToEmpresa;

    protected $table = 'trabajadores';

    protected $fillable = [
        'empresa_id',
        'rut',
        'nombre',
        'apellido',
        'cargo',
        'area',
        'email',
        'telefono',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class);
    }

    public function asignacionesActivas(): HasMany
    {
        return $this->hasMany(Asignacion::class)->where('estado', 'entregada');
    }

    public function tieneAsignacionesActivas(): bool
    {
        return $this->asignacionesActivas()->exists();
    }
}
