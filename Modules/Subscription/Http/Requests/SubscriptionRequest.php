<?php

namespace Modules\Subscription\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Subscription\Enums\SubscriptionEnum;

class SubscriptionRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            'package_name' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'package_duration' => ValidationRuleHelper::enumRules(SubscriptionEnum::getDurations(), [
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'package_price' => ValidationRuleHelper::integerRules([
                'required' => 'sometimes',
            ]),
            'status' => ValidationRuleHelper::enumRules(UserStatusEnum::getStatus(), [
                'required' => 'sometimes',
            ])
        ];
    }

    /**
     * @throws ValidationException
     */
    public function failedValidation(Validator $validator): void
    {
        $this->throwValidationException($validator);
    }
}
