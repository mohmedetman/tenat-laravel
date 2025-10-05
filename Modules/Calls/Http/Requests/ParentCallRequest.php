<?php

namespace Modules\Calls\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class ParentCallRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'school_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => 'required',
                'exists' => 'exists:landlord.schools,id'
            ]),
            'student_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => 'required',
                'exists' => 'exists:landlord.parent_student,student_id'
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
    public function messages()
    {
        return [
            'exists' => __('validation.not_exists'),
        ];
    }
}
