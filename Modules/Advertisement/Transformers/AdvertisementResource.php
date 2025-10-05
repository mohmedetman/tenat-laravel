<?php

namespace Modules\Advertisement\Transformers;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Advertisement\Enums\AdvertisementEnum;


class AdvertisementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'title' => $this->whenHas('title'),
            'description' => $this->whenHas('description'),
            'status' => $this->whenHas('status'),
            'duration' => $this->whenHas('duration'),
            'link' => $this->whenHas('link'),
            'reason' => $this->whenHas('reason'),
            'image' => ResourceHelper::getFirstMediaOriginalUrl($this, AdvertisementEnum::IMAGE),
            'created_at' => $this->whenHas('created_at',function () {
                return $this->created_at->format('Y-m-d h:i A');
            }),
            'start' => $this->whenHas('start', function () {
                return $this->start?->format('Y-m-d h:i A');
            }),
            'end' => $this->whenHas('end', function () {
                return $this->end?->format('Y-m-d h:i A');
            }),
        ];
    }
}
