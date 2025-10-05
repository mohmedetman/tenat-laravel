<?php

namespace Modules\FcmNotification\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Enums\UserTypeEnum;

class NotifyUserRequest extends FormRequest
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
            $rules['schools'] = ValidationRuleHelper::arrayRules([
                'required' => 'required_without:parents'
            ]);
            $rules['parents'] = ValidationRuleHelper::arrayRules([
                'required' => 'required_without:schools'
            ]);
            $rules['schools.*'] = ValidationRuleHelper::foreignKeyRules([
                'required' => 'required',
                'schools.*' => 'exists:schools,id'
            ]);
            $rules['parents.*'] = ValidationRuleHelper::foreignKeyRules();
        }

        return $rules;
    }

    public function failedValidation(Validator $validator)
    {
        $this->throwValidationException($validator);
    }
}
