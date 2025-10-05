<?php

namespace Modules\Chat\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Parent\Transformers\ParentResource;

class ChatResource extends JsonResource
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
            'unseenMessagesCount' => $this->unseen_messages_count,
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

            $user['lastTimeActive'] = $currentUser->last_time_active;

            if ($currentUser->relationLoaded('avatar')) {
                $user['avatar'] = $currentUser->avatar->first()->original_url ?? asset('/storage/default/user.png');
            }

            $user['fromLoggedUser'] = $object->from_user_id == auth()->id();

            if($currentUser->relationLoaded('parent')) {
                $user['parent'] = ParentResource::make($currentUser->parent);
            }
        }

        return $user;
    }
}
