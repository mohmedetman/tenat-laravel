<?php

namespace Modules\Chat\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class ChatSearchUserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'lastTimeActive' => $this->last_time_active,
            $this->mergeWhen($this->relationLoaded('avatar'), function () {
                return [
                    'avatar' => $this->avatar->first()->original_url ?? asset('/storage/default/user.png'),
                ];
            }),
        ];
    }
}
