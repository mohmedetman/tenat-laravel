<?php

namespace Modules\SmsMessage\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\SmsMessage\Enums\SmsMessageTypeEnum;

class SmsMessageRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $type = request()->route('type') == SmsMessageTypeEnum::SMS;
        return [
            'phone' => ValidationRuleHelper::phoneRules([
                'required' => $type ? 'required' : 'nullable',
            ]),
            'email' => ValidationRuleHelper::emailRules([
                'required' => $type ? 'nullable' : 'required',
            ]),
            'subject' => ValidationRuleHelper::stringRules([
                'required' => 'required_with:email',
            ]),
            'content' => ValidationRuleHelper::longTextRules([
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
