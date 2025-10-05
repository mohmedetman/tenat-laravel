<?php

namespace Modules\AboutUs\Transformers;

use App\Helpers\GeneralHelper;
use App\Helpers\ResourceHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AboutUs\Enums\AboutUsEnum;

class AboutUsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'title' => $this->whenHas('title'),
            'description' => $this->whenHas('description'),
            'link' => $this->whenHas('link'),
            'video' => $this->getFirstMediaUrl(AboutUsEnum::VIDEO),
            'last_update' => $this->whenHas('updated_at'),
        ];
    }
}
