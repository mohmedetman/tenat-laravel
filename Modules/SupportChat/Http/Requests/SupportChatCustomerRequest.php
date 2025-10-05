<?php

namespace Modules\SupportChat\Http\Requests;

use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SupportChat\Enums\SupportChatEnum;

class SupportChatCustomerRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $isCustomer = SupportChatEnum::isCustomer();

        return [
            'user_id' => ! $isCustomer ? ['required'] : ['exclude'],
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $this->throwValidationException($validator);
    }
}
