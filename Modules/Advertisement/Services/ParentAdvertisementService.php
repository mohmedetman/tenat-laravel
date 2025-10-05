<?php

namespace Modules\Advertisement\Services;

use App\Enums\StatusEnum;
use App\Helpers\MediaHelper;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Modules\Advertisement\Enums\AdvertisementEnum;
use Modules\Advertisement\Models\Advertisement;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Tenant\Helpers\TenantHelper;

class ParentAdvertisementService
{
    public function index()
    {
        return Advertisement::query()
            ->latest('id')
            ->statusable()
            ->searchable(['title'])
            ->ParentIndexDetails()
            ->whereParent()
            ->when(request()->has('duration'), fn($q) => $q->where('duration', request()->duration))
            ->paginatedCollection();
    }

    public function show($id)
    {
        return Advertisement::query()
            ->ParentIndexDetails()
            ->whereParent()
            ->findOrFail($id);
    }

    public function store(array $data)
    {
        return TenantHelper::getLandlordDBFacade()->transaction(function () use ($data) {
            $data['advertisable_id'] = Auth::id();
            $data['advertisable_type'] = AdvertisementEnum::PARENT;
            $data['duration'] = $data['duration'] ?? AdvertisementEnum::DAILY;
            $advertisment = Advertisement::create($data);
            $this->notifyAds($advertisment);
            MediaHelper::uploadMedia($advertisment, $data['image'], AdvertisementEnum::IMAGE);
            return $advertisment->load([AdvertisementEnum::IMAGE]);
        });
    }

    public function update(array $data, $id)
    {
        return TenantHelper::getLandlordDBFacade()->transaction(function () use ($data, $id) {
            $advertisment = Advertisement::whereParent()->findOrFail($id);
            $data['status'] = StatusEnum::PENDING;
            $advertisment->update($data);
            if (isset($data['image'])) {
                MediaHelper::uploadMedia($advertisment, $data['image'], AdvertisementEnum::IMAGE);
            }
            return $advertisment->load([AdvertisementEnum::IMAGE]);
        });
    }

    public function destroy($ids)
    {
        if (is_array($ids)) {
            Advertisement::whereParent()->whereIntegerInRaw('id', $ids)->delete();
        } else if ($ids == 'all') {
            Advertisement::query()->delete();
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }

    private function notifyAds($ads): void
    {
        TenantHelper::executeForLandlord( function () use(&$ads) {

            $users = User::whereIn('type',[UserTypeEnum::ADMIN , UserTypeEnum::ADMIN_EMPLOYEE ])->get();
            Notification::send(
                $users,
                new TenantAwareFcmNotification(
                    'ad_title',
                    'ad_body',
                    additionalData: [
                        'id' => strval($ads->id),
                        'type' => NotificationTypeEnum::ADVERTISING_ADDED,
                    ],
                    shouldTranslate: [
                        'title' => true ,
                        'body' => true
                    ]
                )
            );
        });
    }

}
