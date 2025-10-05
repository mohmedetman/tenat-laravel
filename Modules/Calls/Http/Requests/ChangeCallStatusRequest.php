<?php

namespace Modules\Calls\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Calls\Enums\CallStatusEnums;

class ChangeCallStatusRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'status' => ValidationRuleHelper::enumRules(CallStatusEnums::getAvailableValues())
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
