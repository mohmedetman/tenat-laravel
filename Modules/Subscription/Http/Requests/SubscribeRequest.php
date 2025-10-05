<?php

namespace Modules\Subscription\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class SubscribeRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'package_id' => ValidationRuleHelper::foreignKeyRules([
                'exists' => 'exists:tenant.package_subscriptions,id'
            ]),
            'student_id' => ValidationRuleHelper::foreignKeyRules([
                'exists' => 'exists:tenant.students,id'
            ])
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
