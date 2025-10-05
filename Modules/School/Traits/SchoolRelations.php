<?php

namespace Modules\School\Traits;

use App\Helpers\MediaHelper;
use App\Models\User;
use Modules\Advertisement\Models\Advertisement;
use Modules\Country\Enums\CountryEnum;
use Modules\School\Enums\SchoolEnum;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;
use Modules\Country\Models\Country;

trait SchoolRelations
{
    public function tenant()
    {
        return $this->belongsTo(TenantModel::class, 'tenant_id');
    }
    public function image()
    {
        return MediaHelper::mediaRelationship($this, SchoolEnum::IMAGE);
    }
    public function advertise()
    {
        return $this->morphMany(Advertisement::class, 'advertisable');
    }
    public function parentSchool()
    {
        return $this->belongsToMany(User::class, 'parent_school', 'school_id', 'user_id');
    }
    public function countryGovernment()
    {
        return $this->belongsTo(Country::class, 'government')->where('type', CountryEnum::GOVERNATE);
    }
    public function countryCity()
    {
        return $this->belongsTo(Country::class, 'city')->where('type', CountryEnum::CITY);
    }
}
