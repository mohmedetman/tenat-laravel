<?php

namespace Modules\ModelParent\Transformers;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Enums\AuthEnum;
use Modules\Student\Transformers\StudentResource;

class ParentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'id_number' => $this->whenHas('id_number'),
            'is_external' => $this->whenHas('is_external'),
            'cardImage' => $this->whenLoaded(AuthEnum::AVATAR_IDENTITY_CARD, function () {
                return ResourceHelper::getFirstMediaOriginalUrl($this, AuthEnum::AVATAR_IDENTITY_CARD);
            }),
            'students' => StudentResource::collection($this->whenLoaded('students')),
        ];
    }
}
