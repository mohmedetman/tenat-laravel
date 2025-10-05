<?php

namespace Modules\FcmNotification\Transformers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Transformers\UserResource;

class BatchNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->whenHas('title'),
            'body' => $this->whenHas('body'),
            'created_at' => $this->whenHas('created_at', function () {
                return  Carbon::parse($this->created_at)->format('Y-m-d h:i A');
            }),
        ];
    }
}
