<?php

namespace Modules\School\Services;

use App\Enums\StatusEnum;
use App\Helpers\MediaHelper;
use App\Helpers\ResourceHelper;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Map\Helpers\PointHelper;
use Modules\School\Enums\SchoolEnum;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Jobs\CreateTenantJob;
use Modules\Tenant\Services\TenantService;

class AdminSchoolService
{
    public function __construct(private readonly TenantService $tenantService)
    {
    }

    public function index()
    {
        $request = request();
        return School::latest()
            ->adminIndex()
            ->statusable()
            ->searchable(['name', 'email'])
            ->when($request->has('curriculum') && is_array($request->curriculum), function ($query) use ($request) {
                $query->whereIn('curriculum', $request->curriculum);
            })
            ->when($request->has('type') && is_array($request->type), function ($query) use ($request) {
                $query->whereIn('type', $request->type);
            })
            ->when($request->has('level') && is_array($request->level), function ($query) use ($request) {
                $query->whereJsonContains('education_level', $request->level);
            })
            ->when($request->has('is_external'), function ($query) use ($request) {
                $query->where('is_external', $request->is_external);
            })
            ->paginatedCollection();
    }

    public function show($id)
    {
        return School::query()
            ->showDetails()
            ->findOrFail($id);
    }

    public function approveSchool(School $school)
    {
        if ($school->tenant()->exists()) {
            return false;
        }
        CreateTenantJob::dispatch($school, $this->tenantService)
            ->onConnection('redis')
            ->onQueue('tenant_creation')
            ->delay(now()->addSeconds(2));
    }

    public function store(array $data)
    {
        $data['location_title'] = $data['location']['title'];
        $data['location'] = PointHelper::destructPoint($data['location']);
        $school = School::create($data);
        if (isset($data['image'])) {
            MediaHelper::uploadMedia($school, $data['image'], SchoolEnum::IMAGE);
        }
        $this->approveSchool($school);
    }

    public function update($id, array $data)
    {
        $school = School::findOrFail($id);
        if (isset($data['location'])) {
            $data['location_title'] = $data['location']['title'];
            $data['location'] = PointHelper::rawPoint($data['location']['longitude'], $data['location']['latitude']);
        }
        $school->update($data);
        if (isset($data['image'])) {
            MediaHelper::uploadMedia($school, $data['image'], SchoolEnum::IMAGE);
        }
    }

    public function destroy($id)
    {
        $school = School::with(SchoolEnum::IMAGE)->findOrFail($id);
        $authUser = Auth::user()->name ?? '';
        $this->notify($authUser, $school);

        if ($school->tenant()->exists()) {
            TenantHelper::deleteTenant($school->tenant);

        }
        $school->delete();
    }

    public function changeStatus(School $school)
    {
        if (!$school->tenant()->exists()) {
            return false;
        }
        $school->status = $school->status === StatusEnum::ACTIVE ? StatusEnum::INACTIVE : StatusEnum::ACTIVE;
        $school->save();
        // also change the status of the tenant
        $school->tenant->is_active = $school->status;
        $school->tenant->save();
        return true;
    }

    private function notify($authUser, $school)
    {
        $imageUrl = ResourceHelper::getFirstMediaOriginalUrl($school, SchoolEnum::IMAGE, defaultImageName:'school-image.jpg');
        $users = User::whereIn('type',[UserTypeEnum::ADMIN , UserTypeEnum::ADMIN_EMPLOYEE ])->get();
        Notification::send(
            $users,
            new TenantAwareFcmNotification(
                'school_deleted_title',
                'school_deleted_body',
                image : $imageUrl,
                additionalData: [
                    'id' => strval($school->id),
                    'type' => NotificationTypeEnum::SCHOOL_DELETED,
                ],
                shouldTranslate: [
                    'title' => true,
                    'body' => true,
                ],
                translatedAttributes: [
                    'name' => $school->name,
                    'user_name'=> $authUser
                ]
            )
        );
    }
}
