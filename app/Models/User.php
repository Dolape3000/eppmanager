<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'empresa_id',
        'rol_id',
        'nombre',
        'apellido',
        'email',
        'password',
        'telefono',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'rol_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }

    public function esSuperAdmin(): bool
    {
        return $this->rol && $this->rol->slug === Role::SUPER_ADMIN;
    }

    public function esAdminEmpresa(): bool
    {
        return $this->rol && $this->rol->slug === Role::ADMIN_EMPRESA;
    }

    public function esEncargadoBodega(): bool
    {
        return $this->rol && $this->rol->slug === Role::ENCARGADO_BODEGA;
    }

    public function esTrabajador(): bool
    {
        return $this->rol && $this->rol->slug === Role::TRABAJADOR;
    }

    public function tieneRol(string $slug): bool
    {
        return $this->rol && $this->rol->slug === $slug;
    }

    public function puedeGestionar(): bool
    {
        return $this->esSuperAdmin() || $this->esAdminEmpresa() || $this->esEncargadoBodega();
    }
}
