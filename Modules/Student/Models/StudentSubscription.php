<?php

namespace Modules\Student\Models;

// use Illuminate\Database\Eloquent\Relations\Pivot;

use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use App\Traits\Statusable;
use Illuminate\Database\Eloquent\Model;
use Modules\Subscription\Models\Subscription;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class StudentSubscription extends Model
{
    use UsesTenantConnection, Statusable, PaginationTrait, Searchable;

    public $table = 'student_subscriptions';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'package_subscription_id',
        'start_date',
        'end_date',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }

    public function package()
    {
        return $this->belongsTo(Subscription::class, 'package_subscription_id', 'id');
    }
}
