<?php

namespace Modules\Pickup\Services;

use App\Enums\StatusEnum;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\Calls\Helpers\CallHelper;
use Modules\Pickup\Models\Pickup;
use Modules\School\Models\School;
use Modules\Student\Enums\StudentEnum;
use Modules\Tenant\Exceptions\TenantException;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class PickupService
{
    public static function createPickup(array $data)
    {
        $data['supervisor_id'] = Auth::id();
        $data['tenant_id'] = TenantModel::current()->id;
        $data['status'] = StatusEnum::ACTIVE;
        return TenantHelper::execute($data['tenant_id'], function () use ($data) {
            // Check and Update Call Status
            CallHelper::updateCallStatus($data);
            return Pickup::create($data);
        });
    }

    public function getParentPickup($school_id)
    {
        $data['tenant_id'] = School::select('tenant_id')->findOrFail($school_id)?->tenant_id;
        if(is_null($data['tenant_id'])){
            TenantException::requestTenantNotExists();
        }
        $data['parent_id'] = Auth::id();
        $data['relations'] = [
            'school:id,name',
            'student:id,name,age_stage',
            'student.' . StudentEnum::AVATAR,
            'student.' . StudentEnum::RECORD,
            'student.activeSubscription',
        ];
        $data['selections'] = [
            'id',
            'student_id',
            'parent_id',
            'supervisor_id',
            'tenant_id',
            'school_id',
            'status',
            'updated_at',
        ];
        return self::getPickup($data);
    }

    public function getPickup(array $data)
    {
        $result = TenantHelper::executeForTnant($data['tenant_id'], function () use ($data) {
            return Pickup::query()
                ->when(isset($data['selections']), function ($query) use ($data) {
                    return $query->select($data['selections']);
                })
                ->when(isset($data['id']), function ($query) use ($data) {
                    return $query->where('id', $data['id']);
                })->when(isset($data['parent_id']), function ($query) use ($data) {
                    return $query->where('parent_id', $data['parent_id']);
                })->when(isset($data['supervisor_id']), function ($query) use ($data) {
                    return $query->where('supervisor_id', $data['supervisor_id']);
                })->when(isset($data['tenant_id']), function ($query) use ($data) {
                    return $query->where('tenant_id', $data['tenant_id']);
                })->when(isset($data['school_id']), function ($query) use ($data) {
                    return $query->where('school_id', $data['school_id']);
                })->when(isset($data['relations']), function ($query) use ($data) {
                    return $query->with($data['relations']);
                })
                ->when(request()->has('handle'), function ($query) {
                    return $query->whereHas('student', function ($query) {
                        return $query->searchable();
                    });
                })
                ->when(request()->has('date') && is_array(request('date')), function ($query) {
                    $from = Carbon::parse(request('date')['from'] ?? now())->startOfDay();
                    $to = Carbon::parse(request('date')['to'] ?? now())->endOfDay();
                    $query->whereBetween('updated_at', [$from, $to]);
                })
                ->paginatedCollection();
        });
        return $result;
    }
}
