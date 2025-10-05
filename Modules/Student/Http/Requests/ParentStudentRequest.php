<?php

namespace Modules\Student\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\GenderEnum;
use Modules\Student\Enums\StudentEnum;

class ParentStudentRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'name.*' => ValidationRuleHelper::stringRules(),
            'gender.*' => ValidationRuleHelper::enumRules(GenderEnum::getValues()),
            'birth_date.*' => ValidationRuleHelper::dateRules(),
            'age_stage.*' => ValidationRuleHelper::enumRules(StudentEnum::getStages()),
            'address.*' => ValidationRuleHelper::addressRules(),
            'building_number.*' => ValidationRuleHelper::integerRules(),
            'floor.*' => ValidationRuleHelper::integerRules(),
            'avatar.*' => ValidationRuleHelper::storeOrUpdateImageRules(true),
            'record.*' => ValidationRuleHelper::fileRules(),
            'school_id.*' => ValidationRuleHelper::foreignKeyRules([
                'exists' => 'exists:schools,id'
            ]),
            'government.*' => ValidationRuleHelper::stringRules([
                'required' => 'sometimes',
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
