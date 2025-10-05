<?php

namespace Modules\Supervisor\Http\Requests;

use App\Helpers\RequestHelper;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\GenderEnum;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Auth\Http\Requests\Register\BaseRegisterRequest;

class SupervisorRequest extends FormRequest
{
    use HttpResponse;

    public function prepareForValidation(): void
    {
        RequestHelper::formatPhoneNumber($this);
    }

    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            ...BaseRegisterRequest::baseRules(true),
            'status' => ValidationRuleHelper::enumRules(UserStatusEnum::getStatus(), [
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'avatar' => ValidationRuleHelper::storeOrUpdateImageRules($is_update),
            'gender' => ValidationRuleHelper::enumRules(GenderEnum::getValues(), [
                'required' => $is_update ? 'sometimes' : 'required',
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
