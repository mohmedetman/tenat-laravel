<?php

namespace Modules\Footer\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class FooterRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'linkedIn' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'youtube' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'x' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'facebook' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'whatsApp' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'instagram' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'tiktok' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'snapchat' => ValidationRuleHelper::stringRules([
                'required' => 'nullable'
            ]),
            'email' => ValidationRuleHelper::emailRules([
                'required' => 'nullable'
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
