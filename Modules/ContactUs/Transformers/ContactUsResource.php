<?php

namespace Modules\ContactUs\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactUsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'user_name' => $this->whenHas('user_name'),
            'email' => $this->whenHas('email'),
            'phone' => $this->whenHas('phone'),
            'message' => $this->whenHas('message'),
            'created_at' => $this->whenHas('created_at', function () {
                return $this->created_at->format('Y-m-d h:i A');
            }),
        ];
    }
}
