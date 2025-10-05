<?php

namespace Modules\School\Transformers;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Country\Transformers\CountryResource;
use Modules\School\Enums\SchoolEnum;

class SchoolResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->whenHas('tenant_id'),
            'offcial_name' => $this->whenHas('offcial_name'),
            'name' => $this->whenHas('name'),
            'email' => $this->whenHas('email'),
            'type' => $this->whenHas('type'),
            'education_level' => $this->whenHas('education_level'),
            'curriculum' => $this->whenHas('curriculum'),
            'location' => $this->whenHas('location'),
            'location_title' => $this->whenHas('location_title'),
            'license_number' => $this->whenHas('license_number'),
            'admin_name' => $this->whenHas('admin_name'),
            'admin_email' => $this->whenHas('admin_email'),
            'admin_phone' => $this->whenHas('admin_phone'),
            'number_of_students' => $this->whenHas('number_of_students'),
            'number_of_teachers' => $this->whenHas('number_of_teachers'),
            'address' => $this->whenHas('address'),
            'government' => CountryResource::make($this->whenLoaded('countryGovernment')),
            'city' => CountryResource::make($this->whenLoaded('countryCity')),
            'status' => $this->whenHas('status'),
            'created_at' => $this->whenHas('created_at'),
            'image' => $this->whenLoaded(SchoolEnum::IMAGE, function () {
                return ResourceHelper::getFirstMediaOriginalUrl($this, SchoolEnum::IMAGE, 'school-image.jpg');
            }),
        ];
    }
}
