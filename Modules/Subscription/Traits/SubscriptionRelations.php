<?php

namespace Modules\Subscription\Traits;

use Modules\Student\Models\Student;
use Modules\Student\Models\StudentSubscription;

trait SubscriptionRelations
{
    // public function students()
    // {
    //     return $this->belongsToMany(Student::class, 'student_subscriptions', 'package_subscription_id', 'student_id')
    //         ->using(StudentSubscription::class)
    //         ->withPivot(['start_date', 'end_date', 'status']);
    // }
    public function students()
    {
        return $this->hasMany(StudentSubscription::class, 'package_subscription_id');
    }
}
