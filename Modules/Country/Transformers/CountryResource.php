<?php

namespace Modules\Country\Transformers;

use App\Helpers\GeneralHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'name' => $this->whenHas('name'),
            'all_names' => $this->when(request()->has('lang'), function () {
                return GeneralHelper::getAllLang($this, 'name');
            })
        ];
    }
}
