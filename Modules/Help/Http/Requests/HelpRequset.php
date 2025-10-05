<?php

namespace Modules\Help\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class HelpRequset extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'description' => ValidationRuleHelper::longTextRules([
                'required' => 'sometimes'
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
