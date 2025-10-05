<?php

namespace Modules\Student\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\GenderEnum;
use Modules\Student\Enums\StudentEnum;

class UpdateParentStudentRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'name' => ValidationRuleHelper::stringRules([
                'required' => 'sometimes',
            ]),
            'gender' => ValidationRuleHelper::enumRules(GenderEnum::getValues(),[
                'required' => 'sometimes',
            ]),
            'birth_date' => ValidationRuleHelper::dateRules([
                'required' => 'sometimes',
            ]),
            'age_stage' => ValidationRuleHelper::enumRules(StudentEnum::getStages(), [
                'required' => 'sometimes',
            ]),
            'address' => ValidationRuleHelper::addressRules([
                'required' => 'sometimes',
            ]),
            'building_number' => ValidationRuleHelper::integerRules([
                'required' => 'sometimes',
            ]),
            'floor' => ValidationRuleHelper::integerRules([
                'required' => 'sometimes',
            ]),
            'avatar' => ValidationRuleHelper::storeOrUpdateImageRules(true),
            'record' => ValidationRuleHelper::fileRules(true),
            'school_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => 'sometimes',
                'exists' => 'exists:schools,id'
            ]),
            'government' => ValidationRuleHelper::stringRules([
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
