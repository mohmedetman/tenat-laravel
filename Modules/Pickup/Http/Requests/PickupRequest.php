<?php

namespace Modules\Pickup\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class PickupRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'student_id' => ValidationRuleHelper::foreignKeyRules([
                'exists' => 'exists:tenant.students,id'
            ]),
            'parent_id' => ValidationRuleHelper::foreignKeyRules([
                'exists' => 'exists:landlord.users,id'
            ]),
            'school_id' => ValidationRuleHelper::foreignKeyRules([
                'exists' => 'exists:landlord.schools,id'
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
