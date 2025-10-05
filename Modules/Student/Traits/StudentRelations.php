<?php

namespace Modules\Student\Traits;

use App\Helpers\MediaHelper;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Calls\Models\Call;
use Modules\Country\Enums\CountryEnum;
use Modules\Country\Models\Country;
use Modules\ModelParent\Models\ParentStudent;
use Modules\Student\Enums\StudentEnum;
use Modules\Subscription\Models\Subscription;
use Modules\School\Models\School;
use Modules\Student\Models\StudentSubscription;
use Modules\Tenant\Helpers\TenantHelper;

trait StudentRelations
{
    public function avatar()
    {
        return MediaHelper::mediaRelationship($this, StudentEnum::AVATAR);
    }
    public function record()
    {
        return MediaHelper::mediaRelationship($this, StudentEnum::RECORD);
    }

    public function parent()
    {
        return TenantHelper::executeForLandlord(function () {
            return $this->belongsTo(User::class, 'user_id');
        });
    }
    public function parentStudent()
    {
        return $this->setConnection('landlord')->belongsTo(ParentStudent::class, 'user_id');
    }
    public function school()
    {
        return $this->setConnection('landlord')->belongsTo(School::class, 'school_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(StudentSubscription::class, 'student_id');
    }
    public function activeSubscription()
    {
        return $this->subscriptions()
            ->where('end_date', '>=', now())
            ->where('start_date', '<=', now());
    }
    public function oldSubscriptions()
    {
        return $this->belongsToMany(Subscription::class, 'student_subscriptions', 'student_id', 'package_subscription_id')
            ->withPivot(['start_date', 'end_date', 'status'])
            ->wherePivot('end_date', '<', now());
    }
    public function calls()
    {
        return $this->hasOne(Call::class, 'student_id');
    }
    public function countryGovernment()
    {
        return $this->belongsTo(Country::class, 'government')->where('type', CountryEnum::GOVERNATE);
    }

}
