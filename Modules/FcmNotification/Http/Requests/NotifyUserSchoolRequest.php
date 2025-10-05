<?php

namespace Modules\FcmNotification\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use App\Models\User;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Auth\Enums\UserTypeEnum;

class NotifyUserSchoolRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $rules = [
            'title' => ValidationRuleHelper::stringRules(),
            'body' => ValidationRuleHelper::stringRules(),
        ];


        if (isset($this->target)) {
           $rules['target'] = ValidationRuleHelper::stringRules();
        } else {
            $rules['parents'] = ValidationRuleHelper::arrayRules();
            $rules['parents.*'] = ValidationRuleHelper::foreignKeyRules();
        }

        return $rules;
    }

    public function failedValidation(Validator $validator)
    {
        $this->throwValidationException($validator);
    }
}
