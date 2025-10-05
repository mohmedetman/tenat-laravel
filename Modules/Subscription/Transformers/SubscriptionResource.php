<?php

namespace Modules\Subscription\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Student\Transformers\StudentResource;

class SubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'package' => PackageSubscriptionResource::make($this->whenLoaded('package')),
            'student' => StudentResource::make($this->whenLoaded('student')),
            'start_date' => $this->whenHas('start_date'),
            'end_date' => $this->whenHas('end_date'),
            'status' => $this->whenHas('status'),
        ];
    }
}
