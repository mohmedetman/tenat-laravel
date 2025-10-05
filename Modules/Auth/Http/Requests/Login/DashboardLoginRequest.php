<?php

namespace Modules\Auth\Http\Requests\Login;

use App\Helpers\RequestHelper;
use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Modules\Auth\Enums\UserTypeEnum;

class DashboardLoginRequest extends FormRequest
{
    use HttpResponse;
    public function prepareForValidation()
    {
        $handle = request()->input('handle');
        if (is_numeric($handle)) {
            RequestHelper::formatPhoneNumber($this, 'handle');
        }
    }

    public function rules(): array
    {
        return [
            'handle' => ['required'],
            'password' => 'required',
            'fcm_token' => ['sometimes', 'string'],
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
