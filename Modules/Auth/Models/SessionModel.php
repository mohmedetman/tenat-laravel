<?php

namespace Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Tenant\Traits\TenantSwitcher;

class SessionModel extends Model
{
    use TenantSwitcher;
    protected $table = 'sessions';
}
