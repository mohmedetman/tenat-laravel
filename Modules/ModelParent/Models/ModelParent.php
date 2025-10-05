<?php

namespace Modules\ModelParent\Models;

use App\Traits\Externalable;
use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Auth\Enums\AuthEnum;
use Modules\Map\Traits\MapTrait;
use Modules\ModelParent\Database\Factories\ModelParentFactory;
use Modules\ModelParent\Models\Builders\ParentBuilder;
use Modules\ModelParent\Traits\ParentRelations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class ModelParent extends Model implements HasMedia // parent profile
{
    use HasFactory,
        InteractsWithMedia,
        ParentRelations,
        Searchable,
        Externalable,
        PaginationTrait,
        MapTrait,
        UsesLandlordConnection;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id', 'id_number', 'is_external', 'location', 'location_title'];

    protected $spatialFields = ['location', 'current_location'];


    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(AuthEnum::AVATAR_IDENTITY_CARD)->singleFile();
    }

    public function newEloquentBuilder($query)
    {
        return new ParentBuilder($query);
    }
    protected static function newFactory()
    {
        return ModelParentFactory::new();
    }
}
