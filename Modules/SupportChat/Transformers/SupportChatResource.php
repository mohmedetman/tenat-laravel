<?php

namespace Modules\SupportChat\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class SupportChatResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            $this->mergeWhen(
                $this->relationLoaded('senderUser') && $this->senderUser,
                $this->getUserData($this, false)
            ),
            $this->mergeWhen(
                $this->relationLoaded('receiverUser') && $this->receiverUser,
                $this->getUserData($this)
            ),
            'unseenMessagesCount' => (int) $this->unseen_messages_count,
            'createdAt' => $this->created_at,
            'messageBody' => $this->body,
        ];
    }

    public static function getUserData(mixed $object, bool $isReceiver = true): array
    {
        $user = [];
        $currentUser = $isReceiver ? $object->receiverUser : $object->senderUser;

        if ($currentUser) {
            $user['otherUserId'] = $currentUser->id;
            $user['name'] = $currentUser->name;
            $user['type'] = $currentUser->type;
            $user['lastTimeActive'] = $currentUser->last_time_active;

            if ($currentUser->relationLoaded('avatar')) {
                $user['avatar'] = $currentUser->avatar->first()->original_url ?? asset('/storage/default/user.png');
            }

            $user['fromLoggedUser'] = false; // always false in the admin panel

        }

        return $user;
    }
}
