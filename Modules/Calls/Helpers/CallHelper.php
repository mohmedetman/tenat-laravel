<?php

namespace Modules\Calls\Helpers;

use App\Enums\StatusEnum;
use App\Models\User;
use Carbon\Carbon;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Calls\Enums\CallStatusEnums;
use Modules\Calls\Exceptions\CallException;
use Modules\Calls\Models\Call;
use Modules\School\Models\School;
use Modules\Student\Exceptions\StudentException;
use Modules\Student\Models\Student;
use Modules\Tenant\Helpers\TenantHelper;

class CallHelper
{
    public static function store($data)
    {
        $parent_id = $data['parent_id'];
        $student_id = $data['student_id'];
        $school = School::select(['tenant_id'])->findOrFail($data['school_id']);
        TenantHelper::execute($school->tenant_id, function () use ($parent_id, $student_id, $data) {
            if (self::checkCallExists($parent_id, $student_id)) {
                CallException::alreadyExists();
            }
            $supervisor = self::findAvailableSupervisor();
            if ($supervisor) {
                $data['supervisor_id'] = $supervisor->id;
                $data['status'] = CallStatusEnums::ASSIGNED;
            } else {
                $data['supervisor_id'] = null;
                $data['status'] = CallStatusEnums::PENDING;
            }
            $call = Call::create($data);
        });
        // TODO: Make event to Embedded and supervisor
        // event(new NewCallAssigned($supervisor, $call));
    }

    private static function checkCallExists($parent_id, $student_id)
    {
        return Call::where('parent_id', $parent_id)
            ->where('student_id', $student_id)
            ->whereDate('created_at', now())
            ->exists();
    }

    private static function findAvailableSupervisor(): ?object
    {
        return User::query()
            ->where('type', UserTypeEnum::SUPERVISOR)
            ->withCount(['callsSupervisors as count_calls_assigned' => function ($query) {
                $query->where('status', CallStatusEnums::ASSIGNED)
                    ->whereDate('created_at', now());
            }])
            ->addSelect([
                'last_call' =>
                Call::select('updated_at')
                    ->whereColumn('supervisor_id', 'users.id')
                    ->orderByDesc('updated_at')
                    ->limit(1)
            ])
            ->orderBy('count_calls_assigned', 'asc')
            ->orderBy('last_call', 'asc')
            ->first();
    }

    public static function checkStudentStatus($student_id, $school_id)
    {
        TenantHelper::execute(School::select('tenant_id')->findOrFail($school_id)->tenant_id, function () use ($student_id) {
            $student = Student::select(['status'])->findOrFail($student_id);
            if ($student->status != StatusEnum::ACTIVE) {
                StudentException::invalidStatus();
            }
        });
    }

    public static function updateCallStatus($data) // Update Call Status For Scanned
    {
        $call = Call::where('parent_id', $data['parent_id'])
            ->where('student_id', $data['student_id'])
            ->where('supervisor_id', $data['supervisor_id'])
            ->whereDate('created_at', now())
            ->where('status', '!=', CallStatusEnums::FINISHED)
            ->first();
        if (!$call) {
            CallException::notFound();
        }
        $call->update(['status' => CallStatusEnums::FINISHED]);
    }
}
