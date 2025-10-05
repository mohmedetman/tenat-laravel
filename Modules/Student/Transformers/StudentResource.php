<?php

namespace Modules\Student\Transformers;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Transformers\UserResource;
use Modules\Calls\Transformers\CallResource;
use Modules\Country\Transformers\CountryResource;
use Modules\School\Transformers\SchoolResource;
use Modules\Student\Enums\StudentEnum;
use Modules\Subscription\Transformers\SubscriptionResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenHas('id'),
            'name' => $this->whenHas('name'),
            'status' => $this->whenHas('status'),
            'gender' => $this->whenHas('gender'),
            'birth_date' => $this->whenHas('birth_date'),
            'age_stage' => $this->whenHas('age_stage'),
            'is_external' => $this->whenHas('is_external'),
            'address' => $this->whenHas('address'),
            'building_number' => $this->whenHas('building_number'),
            'floor' => $this->whenHas('floor'),
            'government' => CountryResource::make($this->whenLoaded('countryGovernment')),
            'school' => $this->whenLoaded('school', function () {
                return SchoolResource::make($this->school);
            }),
            'avatar' => $this->whenLoaded('avatar', function () {
                return ResourceHelper::getFirstMediaOriginalUrl($this, StudentEnum::AVATAR);
            }),
            'record' => $this->whenLoaded('record', function () {
                return ResourceHelper::getFirstMediaOriginalUrl($this, StudentEnum::RECORD, shouldReturnDefault:false);
            }),
            // 'start_date' => $this->whenLoaded('activeSubscription', function () {
            //     $start = optional($this->activeSubscription->first())->pivot?->start_date;
            //     return $start ? \Carbon\Carbon::parse($start)->format('d M Y, h:i A') : null;
            // }),
            // 'end_date' => $this->whenLoaded('activeSubscription', function () {
            //     $end = optional($this->activeSubscription->first())->pivot?->end_date;
            //     return $end ? \Carbon\Carbon::parse($end)->format('d M Y, h:i A') : null;
            // }),
            // 'package' => $this->whenLoaded('subscriptions', function () {
            //     $subscription = $this->activeSubscription()->first();
            //     return PackageSubscriptionResource::make($this->subscriptions->first());
            //     return $this->subscriptions;
            // }),
            'all_subscription' => $this->whenLoaded('subscriptions', function () {
                return SubscriptionResource::collection($this->subscriptions ?? null);
            }),
            'subscription' => $this->whenLoaded('activeSubscription', function () {
                return SubscriptionResource::make($this->activeSubscription->first());
            }),
            'parent' => $this->whenLoaded('parent', function () {
                return UserResource::make($this->parent);
            }),
            'calls' => $this->whenLoaded('calls', function () {
                return CallResource::make($this->calls);
            }),
        ];
    }
}
