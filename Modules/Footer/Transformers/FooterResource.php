<?php

namespace Modules\Footer\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FooterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'email' => $this->whenHas('email'),
            'linkedIn' => $this->whenHas('linkedIn'),
            'youtube' => $this->whenHas('youtube'),
            'x' => $this->whenHas('x'),
            'facebook' => $this->whenHas('facebook'),
            'whatsApp' => $this->whenHas('whatsApp'),
            'instagram' => $this->whenHas('instagram'),
            'tiktok' => $this->whenHas('tiktok'),
            'snapchat' => $this->whenHas('snapchat'),
        ];
    }
}
