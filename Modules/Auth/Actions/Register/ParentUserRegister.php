<?php

namespace Modules\Auth\Actions\Register;

use App\Helpers\MediaHelper;
use App\Models\User;
use Modules\Auth\Strategies\Verifiable;
use Illuminate\Support\Facades\Notification;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Tenant\Helpers\TenantHelper;

class ParentUserRegister
{
    public function handle(array $data)
    {
        $data['type'] = UserTypeEnum::PARENT;
        $parent = (new BaseRegisterAction)->handle($data, app(Verifiable::class));
        $data['is_external'] = true;
        $model_parent = $parent->modelParent()->create($data);
        if($data['cardImage']){
            MediaHelper::uploadMedia($model_parent, $data['cardImage'] , AuthEnum::AVATAR_IDENTITY_CARD);
        }
//        $this->notifyUserRegistered($parent,$model_parent);
    }
    private function notifyUserRegistered($model,$model_parent): void
    {
        $image = $model_parent->getFirstMedia(AuthEnum::AVATAR_IDENTITY_CARD)->getUrl();
        TenantHelper::executeForLandlord(function () use ($model, $image) {
            $receivers = User::query()->where('type', UserTypeEnum::ADMIN)->get();
            $notification = new TenantAwareFcmNotification(
                'parent_register_title',
                'parent_register_body',
                image: $image,
                additionalData: [
                    'id' => strval($model->id),
                    'type' => NotificationTypeEnum::USER_REGISTERED,
                ],
                shouldTranslate: [
                    'title' => true,
                    'body' => true,
                ],
                translatedAttributes: [
                    'name' => $model->name,
                ]
            );
            Notification::send($receivers, $notification);
        });
    }

}
