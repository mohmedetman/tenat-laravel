<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Statusable
{
    public function scopeStatusable(Builder $builder, string $key = 'status')
    {
        return $builder->when(
            request()->has($key),
            fn($innerQuery) => $innerQuery->where($key, request($key))
        );
    }
}
