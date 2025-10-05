<?php

namespace Modules\Term\Models;

use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Modules\Tenant\Traits\TenantSwitcher;
use Modules\Term\Models\Builder\TermBuilder;
use Modules\Term\Traits\TermRelations;

class Term extends Model
{
    use PaginationTrait, Searchable, TermRelations, TenantSwitcher;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['description','type'];

    public function newEloquentBuilder($query)
    {
        return new TermBuilder($query);
    }

}
