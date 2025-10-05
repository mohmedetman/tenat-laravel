<?php

namespace Modules\Advertisement\Traits;
use App\Helpers\MediaHelper;
use Modules\Advertisement\Enums\AdvertisementEnum;

trait AdvertisementRelations
{
    public function image()
    {
        return MediaHelper::mediaRelationship($this,AdvertisementEnum::IMAGE);
    }
    public function advertisable()
    {
        return $this->morphTo();
    }
}
