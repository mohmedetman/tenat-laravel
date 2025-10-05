<?php

namespace Modules\ModelParent\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\School\Models\School;
use Modules\Student\Models\Student;
use Modules\Tenant\Models\TenantModel;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class ParentStudent extends Model
{
    use UsesLandlordConnection;

    protected $table = 'parent_student';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'student_id',
        'package_subscription_id',
        'start_date',
        'end_date',
        'tenant_id',
        'school_id',
        'status',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student()
    {
        return $this->setConnection('tenant')->belongsTo(Student::class, 'student_id');
    }

    public function tenantModel()
    {
        return $this->belongsTo(TenantModel::class, 'tenant_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }
}
