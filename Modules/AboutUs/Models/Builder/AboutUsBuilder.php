<?php

namespace Modules\AboutUs\Models\Builder;

use Illuminate\Database\Eloquent\Builder;
use Modules\AboutUs\Enums\AboutUsEnum;

class AboutUsBuilder extends Builder
{
    public function withAdminDetails()
    {
        return $this->select([
            'id',
            'title',
            'description',
            'link',
            'updated_at',
        ])->with([AboutUsEnum::VIDEO]);
    }
}
