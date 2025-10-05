<?php

namespace Modules\Pickup\Models;

use App\Models\User;
use App\Traits\PaginationTrait;
use Illuminate\Database\Eloquent\Model;
use Modules\School\Models\School;
use Modules\Student\Models\Student;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Pickup extends Model
{
    use UsesTenantConnection, PaginationTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'parent_id',
        'supervisor_id',
        'student_id',
        'tenant_id',
        'school_id',
        'status',
    ];

    public function parent()
    {
        return TenantHelper::executeForLandlord(function () {
            return $this->setConnection('landlord')->belongsTo(User::class, 'parent_id');
        });
    }
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
    public function tenant()
    {
        return $this->belongsTo(TenantModel::class, 'tenant_id');
    }
    public function school()
    {
        return $this->setConnection('landlord')->belongsTo(School::class, 'school_id');
    }
}
