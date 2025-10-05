<?php

namespace Modules\ContactUs\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class ContactUsRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'user_name' => ValidationRuleHelper::stringRules(),
            'email' => ValidationRuleHelper::emailRules(),
            'phone' => ValidationRuleHelper::stringRules(),
            'message' => ValidationRuleHelper::longTextRules(),
            'school_id' => ValidationRuleHelper::foreignKeyRules(['required' => 'nullable',]),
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
