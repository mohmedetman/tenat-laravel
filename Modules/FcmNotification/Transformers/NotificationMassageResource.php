<?php

namespace Modules\FcmNotification\Transformers;

use App\Helpers\ResourceHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Advertisement\Enums\AdvertisementEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;

class NotificationMassageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'massage' => $this->whenHas('massage'),
            'updated_at' => $this->whenHas('updated_at', function () {
                return  Carbon::parse($this->updated_at)->format('Y-m-d h:i A');
            }),
        ];
    }

}
