<?php

namespace Modules\Calls\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CallResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'supervisor_id' => $this->whenHas('supervisor_id'),
            'status' => $this->whenHas('status'),
            'parent_id' => $this->whenHas('parent_id'),
            'student' => $this->whenLoaded('student'),
        ];
    }
}
