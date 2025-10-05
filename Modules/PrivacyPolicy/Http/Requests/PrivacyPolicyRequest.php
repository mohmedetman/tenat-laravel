<?php

namespace Modules\PrivacyPolicy\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class PrivacyPolicyRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            'description' => ValidationRuleHelper::longTextRules([
                'required' => $is_update ? 'sometimes' : 'required',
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
