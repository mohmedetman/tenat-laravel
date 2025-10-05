<?php

namespace Modules\Footer\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Tenant\Traits\TenantSwitcher;

class Footer extends Model
{
    use TenantSwitcher;

    protected $fillable = [
        'email',
        'linkedIn',
        'x',
        'youtube',
        'facebook',
        'whatsApp',
        'instagram',
        'tiktok',
        'snapchat',
    ];
}
