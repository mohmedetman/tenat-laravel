<?php

namespace Modules\AboutUs\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\AboutUs\Enums\AboutUsEnum;
use Modules\AboutUs\Models\Builder\AboutUsBuilder;
use Modules\AboutUs\Traits\AboutUsRelations;
use Modules\Tenant\Traits\TenantSwitcher;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AboutUs extends Model implements HasMedia
{
    use InteractsWithMedia , AboutUsRelations, TenantSwitcher;

    protected $fillable = [
        'title',
        'description',
        'link',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(AboutUsEnum::VIDEO)->singleFile();
    }

    public function newEloquentBuilder($query)
    {
        return new AboutUsBuilder($query);
    }
}
