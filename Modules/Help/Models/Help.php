<?php

namespace Modules\Help\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Tenant\Traits\TenantSwitcher;

class Help extends Model
{
    use HasFactory, TenantSwitcher;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['description'];

}
