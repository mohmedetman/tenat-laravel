<?php

namespace Modules\PrivacyPolicy\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Tenant\Traits\TenantSwitcher;

class PrivacyPolicy extends Model
{
    use TenantSwitcher;

    protected $fillable = ['description'];
}
