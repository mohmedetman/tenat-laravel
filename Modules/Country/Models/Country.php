<?php

namespace Modules\Country\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;
use Spatie\Translatable\HasTranslations;

class Country extends Model
{
    use HasTranslations, UsesLandlordConnection;

    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['id', 'name', 'parent_id', 'type'];

    public $translatable = ['name'];
}
