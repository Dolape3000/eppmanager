<?php

namespace App\Traits;

use App\Models\Empresa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToEmpresa
{
    public static function bootBelongsToEmpresa(): void
    {
        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->empresa_id && !$model->empresa_id) {
                $model->empresa_id = auth()->user()->empresa_id;
            }
        });

        static::addGlobalScope('empresa', function (Builder $builder) {
            if (auth()->check() && auth()->user()->empresa_id) {
                $builder->where($builder->getModel()->getTable() . '.empresa_id', auth()->user()->empresa_id);
            }
        });
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }
}
