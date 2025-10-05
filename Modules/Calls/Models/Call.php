<?php

namespace Modules\Calls\Models;

use App\Traits\PaginationTrait;
use Illuminate\Database\Eloquent\Model;
use Modules\Calls\Models\Builder\CallBuilder;
use Modules\Calls\Traits\CallRelations;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Call extends Model
{
    use UsesTenantConnection, PaginationTrait, CallRelations;

    protected $fillable = [
        'student_id',
        'parent_id',
        'supervisor_id',
        'status'
    ];

    public function newEloquentBuilder($query)
    {
        return new CallBuilder($query);
    }
}
