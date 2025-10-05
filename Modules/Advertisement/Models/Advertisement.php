<?php

namespace Modules\Advertisement\Models;

use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use App\Traits\Statusable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Advertisement\Enums\AdvertisementEnum;
use Modules\Advertisement\Models\Builders\AdvertisementBuilder;
use Modules\Advertisement\Traits\AdvertisementRelations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class Advertisement extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, Searchable, Statusable, PaginationTrait, AdvertisementRelations, UsesLandlordConnection;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'duration',
        'link',
        'is_external',
        'tenant_id',
        'reason',
        'advertisable_id',
        'advertisable_type',
    ];

    protected $casts = [
        'start'=> 'datetime',
        'end' => 'datetime',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(AdvertisementEnum::IMAGE)->singleFile();
    }

    public function newEloquentBuilder($query)
    {
        return new AdvertisementBuilder($query);
    }
}
