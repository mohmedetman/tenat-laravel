<?php

namespace Modules\Student\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\GenderEnum;
use Modules\Student\Enums\StudentEnum;


class StudentRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            'name' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'school_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'gender' => ValidationRuleHelper::enumRules(GenderEnum::getValues(), [
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'birth_date' => ValidationRuleHelper::dateRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'age_stage' => ValidationRuleHelper::enumRules(StudentEnum::getStages(), [
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'address' => ValidationRuleHelper::addressRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'building_number' => ValidationRuleHelper::integerRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'floor' => ValidationRuleHelper::integerRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'avatar' => ValidationRuleHelper::storeOrUpdateImageRules($is_update),
            'government' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            // 'record' => ValidationRuleHelper::storeOrUpdateRecordRules($is_update),
            // 'subscription_id' => ValidationRuleHelper::foreignKeyRules([
            //     'required' => $is_update ? 'sometimes' : 'required',
            //     'exists' => 'exists:subscriptions,id'
            // ])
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
