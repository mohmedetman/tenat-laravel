<?php

namespace Modules\Calls\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\UserStatusEnum;

class CallRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'student_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => 'required',
//                'exists:students,id'
            ]),
            'parent_id' => ValidationRuleHelper::foreignKeyRules(),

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
