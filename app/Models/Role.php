<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
    ];

    public const SUPER_ADMIN = 'super-admin';
    public const ADMIN_EMPRESA = 'admin-empresa';
    public const ENCARGADO_BODEGA = 'encargado-bodega';
    public const TRABAJADOR = 'trabajador';

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'rol_id');
    }

    public static function getBySlug(string $slug): self
    {
        return static::where('slug', $slug)->firstOrFail();
    }
}
