<?php

namespace Modules\Auth\Http\Requests\Register;

use App\Helpers\RequestHelper;
use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Auth\Enums\GenderEnum;

class ParentUserRegisterRequest extends FormRequest
{
    use HttpResponse;

    public function prepareForValidation(): void
    {
        RequestHelper::formatPhoneNumber($this);
    }

    public function rules(): array
    {
        return [
            ...BaseRegisterRequest::baseRules(),
            'gender' => ValidationRuleHelper::enumRules(GenderEnum::getValues()),
            'id_number' => ValidationRuleHelper::stringRules([
                'required' => 'required',
            ]),
            'type' => ValidationRuleHelper::enumRules([1,2], [ // 1 For Email, 2 For Phone
                'required' => 'required',
            ]),
            'cardImage' => ValidationRuleHelper::storeOrUpdateImageRules(),
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $this->throwValidationException($validator);
    }
}
