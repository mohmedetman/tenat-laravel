<?php

namespace Modules\Subscription\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageSubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'package_name' => $this->whenHas('package_name'),
            'package_duration' => $this->whenHas('package_duration'),
            'package_price' => $this->whenHas('package_price'),
            'status' => $this->whenHas('status'),
        ];
    }
}
