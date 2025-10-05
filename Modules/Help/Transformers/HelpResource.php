<?php

namespace Modules\Help\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HelpResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'description' => $this->whenHas('description'),
            'updated_at' => $this->whenHas('updated_at', function () {
                return $this->updated_at->format('Y-m-d H:i a');
            }),
        ];
    }
}
