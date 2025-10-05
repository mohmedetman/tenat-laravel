<?php

namespace Modules\Pickup\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Transformers\UserResource;
use Modules\School\Transformers\SchoolResource;
use Modules\Student\Transformers\StudentResource;

class PickupResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'parent' => UserResource::make($this->whenLoaded('parent')),
            'student' => StudentResource::make($this->whenLoaded('student')),
            'supervisor' => UserResource::make($this->whenLoaded('supervisor')),
            'school' => SchoolResource::make($this->whenLoaded('school')),
            'status' => $this->whenHas('status'),
            'pickup_date' => $this->whenHas('updated_at'),
        ];
    }
}
