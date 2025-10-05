<?php

namespace Modules\AboutUs\Traits;

use App\Helpers\MediaHelper;
use Modules\AboutUs\Enums\AboutUsEnum;

trait AboutUsRelations
{
    public function video()
    {
        return MediaHelper::mediaRelationship($this, AboutUsEnum::VIDEO);
    }
}
