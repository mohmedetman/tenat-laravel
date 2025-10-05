<?php

namespace Modules\SupportChat\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class SearchSupportChatRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'handle' => ValidationRuleHelper::stringRules(['required' => 'sometimes']),
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $this->throwValidationException($validator);
    }
}
