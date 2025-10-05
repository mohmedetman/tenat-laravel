<?php

namespace Modules\Student\Services;

use App\Enums\StatusEnum;
use App\Helpers\MediaHelper;
use App\Helpers\ResourceHelper;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\Student;
use Modules\Subscription\Helpers\SubscribeHelper;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class AdminStudentService
{
    public function index()
    {
        return Student::query()
            ->latest('id')
            ->adminDetails()
            ->searchable(['name', 'address'])
            ->statusable()
            ->externalable()
            ->when(request()->has('gender'), function ($query) {
                $query->where('gender', request('gender'));
            })
            ->when(request()->has('government') && is_array(request('government')), function ($query) {
                $query->whereIn('government', request('government'));
            })
            ->when(request()->has('age') && is_array(request('age')), function ($query) {
                foreach (request('age') as $age) {
                    if ($age == '1'){
                        $query->orWhere('birth_date', '>=', now()->subYears(5)->format('Y-m-d'));
                    }
                    if ($age == '2'){
                        $query->orWhereBetween('birth_date', [now()->subYears(10)->format('Y-m-d'), now()->subYears(5)->format('Y-m-d')]);
                    }
                    if ($age == '3'){
                        $query->orWhere('birth_date', '<=', now()->subYears(10)->format('Y-m-d'));
                    }
                }
            })
            ->paginatedCollection();
    }

    public function show($id)
    {
        return Student::query()
            ->showDetails()
            ->withSubscribe()
            ->findOrFail($id);
    }
    public function showStudentSubscription()
    {
        return Student::query()
            ->latest('id')
            ->searchable()
            ->searchByRelation('subscriptions', ['package_name'])
            ->withWhereHas('subscriptions', function ($q) {
                $q->when(request()->has('date') && is_array(request('date')), function ($q) {
                    $q->whereBetween('start_date', [request('date')['from'], request('date')['to']]);
                });
            })
            ->showDetailsBySubscription()
            ->when(request()->has('status'), function ($query) {
                $query->where('status', request('status'));
            })
            ->paginatedCollection();
    }
    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data['school_id'] = TenantModel::current()->school->id;
            $data['status'] = $data['status'] ?? StatusEnum::ACTIVE;
            $student = Student::create($data);
            MediaHelper::uploadMedia($student, $data['avatar'], StudentEnum::AVATAR);
            MediaHelper::uploadMedia($student, $data['record'], StudentEnum::RECORD);
            if (isset($data['package_id'])) {
                $data['student_id'] = $student->id;
                SubscribeHelper::createStudentSubscription($data);
            }
            $this->notifyParent($data, $student);
            return $student->load([StudentEnum::AVATAR, StudentEnum::RECORD]);
        });
    }
    public function update(array $data, $id)
    {
        return  DB::transaction(function () use ($data, $id) {
            $student = Student::findOrFail($id);
            $student->update($data);
            if (isset($data['avatar'])) {
                MediaHelper::uploadMedia($student, $data['avatar'], StudentEnum::AVATAR);
            }
            if (isset($data['record'])) {
                MediaHelper::uploadMedia($student, $data['record'], StudentEnum::RECORD);
            }
            return $student->load([StudentEnum::AVATAR, StudentEnum::RECORD]);
        });
    }

    public function destroy($ids)
    {
        if (is_array($ids)) {
            $students = Student::whereIn('id', $ids)->get();
            foreach ($students as $student) {
                $parent_name = '';
                TenantHelper::executeForLandlord(function () use ($student, &$parent_name) {
                    $parent_name = User::where('id', $student->user_id)->first()->name;
                });
                $this->notifyRemoval($student);
            }
            Student::whereIntegerInRaw('id', $ids)->delete();
        } else if ($ids == 'all') {
            $students = Student::get();
            foreach ($students as $student) {
                $this->notifyRemoval($student);
            }
            Student::query()->delete();
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }
    public function getStudentsByParentId($id)
    {
        return Student::query()
            ->latest('id')
            ->where('user_id', $id)
            ->showOnlyStudentDetails()
            ->get();
    }
    public function changeStatus($id)
    {
        $student = Student::findOrFail($id);
        $student->update([
            'status' => $student->status == StatusEnum::ACTIVE ? StatusEnum::INACTIVE : StatusEnum::ACTIVE,
        ]);
        return $student;
    }
    private function notifyParent($data, $student): void
    {
        $notification = new TenantAwareFcmNotification(
            'child_added_title',
            'child_added_body',
            additionalData: [
                'id' => strval($student->id),
                'type' => NotificationTypeEnum::CHILD_ADDED,
            ],
            shouldTranslate: [
                'title' => true,
                'body' => true,
            ],
            translatedAttributes: [
                'name' => $student->name,
            ]
        );
        TenantHelper::executeForLandlord(function () use ($data, $notification, &$parent) {
            $parent = User::where('id', $data['user_id'])->first();
            $parent->notify($notification);
        });
    }
    private function notifyRemoval($student): void
    {
        TenantHelper::executeForLandlord(function () use ($student) {
            $parent = User::find($student->user_id);
            if ($parent) {
                $notification = new TenantAwareFcmNotification(
                    'child_removed_title',
                    'child_removed_body',
                    additionalData: [
                        'id' => strval($student->id),
                        'type' => NotificationTypeEnum::CHILD_REMOVED,
                    ],
                    shouldTranslate: [
                        'title' => true,
                        'body' => true,
                    ],
                    translatedAttributes: [
                        'name' => $student->name,
                        'age_stage' => $student->age_stage,
                    ]
                );
                $parent->notify($notification);
            }
        });
    }
}
