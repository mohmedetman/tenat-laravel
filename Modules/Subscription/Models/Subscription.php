<?php

namespace Modules\Subscription\Models;

use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use App\Traits\Statusable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Subscription\Models\Builders\SubscriptionBuilder;
use Modules\Subscription\Traits\SubscriptionRelations;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Subscription extends Model
{
    use HasFactory, Searchable, Statusable, PaginationTrait, SubscriptionRelations, UsesTenantConnection;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'package_subscriptions';
    protected $fillable = [
        'package_name',
        'package_duration',
        'package_price',
        'status',
    ];

    protected $casts = [
        'package_price' => 'integer',
    ];


    public function newEloquentBuilder($query)
    {
        return new SubscriptionBuilder($query);
    }
}
