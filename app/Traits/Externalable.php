<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Externalable
{
    public function scopeExternalable(Builder $builder, string $key = 'is_external')
    {
        return $builder->when(
            request()->has($key),
            fn($innerQuery) => $innerQuery->where($key, request($key))
        );
    }
}
