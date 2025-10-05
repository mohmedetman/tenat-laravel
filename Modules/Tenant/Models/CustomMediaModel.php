<?php

namespace Modules\Tenant\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Tenant\Traits\TenantSwitcher;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CustomMediaModel extends Media
{
    use HasFactory, TenantSwitcher;
}
