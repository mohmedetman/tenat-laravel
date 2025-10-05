<?php

namespace Modules\Advertisement\Http\Requests;

use App\Enums\StatusEnum;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class ChangeStatusRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'status' => ValidationRuleHelper::enumRules(
                StatusEnum::getStatus()
            ),
            'reason' => ValidationRuleHelper::stringRules([
                'required' => 'nullable',
                'max' => 'max:1000',
            ]),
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
