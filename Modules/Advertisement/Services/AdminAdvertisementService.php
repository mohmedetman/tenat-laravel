<?php

namespace Modules\Advertisement\Services;

use App\Enums\StatusEnum;
use App\Helpers\MediaHelper;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Modules\Advertisement\Enums\AdvertisementEnum;
use Modules\Advertisement\Models\Advertisement;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\FcmNotification;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantHelper;

class AdminAdvertisementService
{
    public function index()
    {
        return Advertisement::query()
            ->latest('id')
            ->statusable()
            ->searchable(['title'])
            ->indexDetails()
            ->when(request()->has('duration'), fn($q) => $q->where('duration', request()->duration))
            ->paginatedCollection();
    }

    public function show($id)
    {
        return Advertisement::query()
            ->showDetails()
            ->findOrFail($id);
    }

    public function store(array $data)
    {
        TenantHelper::getLandlordDBFacade()->transaction(function () use ($data) {
            $data['advertisable_id'] = auth()->id();
            $data['advertisable_type'] = AdvertisementEnum::LANDLORD;
            $advertisment =  Advertisement::create($data);
            MediaHelper::uploadMedia($advertisment, $data['image'], AdvertisementEnum::IMAGE);
        });
    }

    public function update(array $data, $id)
    {
        TenantHelper::getLandlordDBFacade()->transaction(function () use ($data, $id) {
            $advertisment = Advertisement::findOrFail($id);
            $advertisment->update($data);
            if (isset($data['image'])) {
                MediaHelper::uploadMedia($advertisment, $data['image'], AdvertisementEnum::IMAGE);
            }
        });
    }

    public function destroy($ids)
    {
        if (is_array($ids)) {
            Advertisement::whereIntegerInRaw('id', $ids)->delete();
        } else if ($ids == 'all') {
            Advertisement::query()->delete();
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }

    public function changeStatus(array $data, $id)
    {
        DB::transaction(function () use ($data, $id) {
            $advertisment = Advertisement::findOrFail($id);
            $advertisment->update($data);

            if ($advertisment->status == StatusEnum::ACTIVE) {
                $this->notifyActive($advertisment);

                switch ($advertisment->duration) {
                    case AdvertisementEnum::DAILY:
                        $advertisment->start = now();
                        $advertisment->end = now()->copy()->addDay();
                        $advertisment->save();
                        break;
                    case AdvertisementEnum::WEEKLY:
                        $advertisment->start = now();
                        $advertisment->end = now()->copy()->addWeek();
                        $advertisment->save();
                        break;
                    case AdvertisementEnum::MONTHLY:
                        $advertisment->start = now();
                        $advertisment->end = now()->copy()->addMonth();
                        $advertisment->save();
                        break;
                }
            }
            if ($advertisment->status == StatusEnum::REJECTED){

                $this->notifyDisActive($advertisment);
            }

        });
    }
    private function notifyActive($advertisment): void
    {
        if(isset($advertisment->tenant_id)) {
            TenantHelper::execute($advertisment->tenant_id,function () use ($advertisment) {
                $user = User::where('type',UserTypeEnum::ADMIN)->first();
                Notification::send(
                    $user,
                    new FcmNotification(
                        'ad_activated_title',
                        'ad_activated_body',
                        additionalData: [
                            'id' => strval($advertisment->id),
                            'type' => NotificationTypeEnum::ADVERTISING_ACTIVATION,
                        ],
                        shouldTranslate: [
                            'title' => true,
                            'body' => true,
                        ],
                        translatedAttributes: [
                            'name' => $advertisment->title,
                        ]
                    )
                );
            });
        }

    }
    private function notifyDisActive($advertisment): void
    {
        if(isset($advertisment->tenant_id)) {
            $school = School::find($advertisment->advertisable_id);
            TenantHelper::execute($school->tenant_id,function () use ($advertisment) {
                $user = User::where('type',UserTypeEnum::ADMIN)->first();
                Notification::send(
                    $user,
                    new FcmNotification(
                        'ad_rejected_title',
                        'ad_rejected_body',
                        additionalData: [
                            'id' => strval($advertisment->id),
                            'type' => NotificationTypeEnum::ADVERTISING_REJECTION,
                        ],
                        shouldTranslate: [
                            'title' => true,
                            'body' => true,
                        ],
                        translatedAttributes: [
                            'name' => $advertisment->title,
                            'reason'=>$advertisment->reason,
                        ]
                    )
                );
            });
        }

    }

}
