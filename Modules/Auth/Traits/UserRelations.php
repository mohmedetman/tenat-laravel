<?php

namespace Modules\Auth\Traits;

use App\Helpers\MediaHelper;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Advertisement\Models\Advertisement;
use Modules\Auth\Enums\AuthEnum;
use Modules\Calls\Models\Call;
use Modules\ModelParent\Models\ModelParent;
use Modules\ModelParent\Models\ParentStudent;
use Modules\Role\Models\Role;
use Modules\School\Models\School;

trait UserRelations
{
    public function avatar()
    {
        return MediaHelper::mediaRelationship($this, AuthEnum::AVATAR_COLLECTION_NAME);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function permissionsOnly(): BelongsToMany
    {
        return $this->roles();
    }

    public function modelParent()
    {
        return $this->hasOne(ModelParent::class, 'user_id');
    }

    public function advertise()
    {
        return $this->morphMany(Advertisement::class, 'advertisable');
    }

    public function students()
    {
        return $this->hasMany(ParentStudent::class, 'user_id');
    }

    public function schools()
    {
        return $this->hasMany(ParentStudent::class);
    }

    public function parentSchool()
    {
        return $this->belongsToMany(School::class, 'parent_school', 'user_id', 'school_id');
    }
    public function callsSupervisors()
    {
        return $this->hasMany(Call::class, 'supervisor_id');
    }

}
