<?php

namespace Modules\Employee\Http\Requests;

use App\Enums\StatusEnum;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class UpdateStatusRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'status' => ValidationRuleHelper::enumRules(StatusEnum::getToggle(), [
                'required' => 'required',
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
