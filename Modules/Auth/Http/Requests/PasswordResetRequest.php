<?php

namespace Modules\Auth\Http\Requests;

use App\Helpers\RequestHelper;
use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class PasswordResetRequest extends FormRequest
{
    use HttpResponse;

    public function prepareForValidation()
    {
        $handle = request()->input('handle');
        if(is_numeric($handle)) {
            RequestHelper::formatPhoneNumber($this, 'handle');
        }
    }

    public function rules()
    {
        $rules = [
            'handle' => ['required'],
        ];

        if (preg_match('/.*reset_password$/', $this->url())) {
            $rules['code'] = ['required', 'numeric'];
            $rules['password'] = ValidationRuleHelper::defaultPasswordRules();
        }

        return $rules;
    }

    public function failedValidation(Validator $validator): void
    {
        $this->throwValidationException($validator);
    }
}
