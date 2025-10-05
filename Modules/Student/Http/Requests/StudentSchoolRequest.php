<?php

namespace Modules\Student\Http\Requests;

use App\Enums\StatusEnum;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\GenderEnum;
use Modules\Student\Enums\StudentEnum;

class StudentSchoolRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            'user_id' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'package_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => $is_update ? 'sometimes' : 'required',
                'exists' => 'exists:tenant.package_subscriptions,id',
            ]),
            'name' => ValidationRuleHelper::stringRules([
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
            'status' => ValidationRuleHelper::enumRules(StatusEnum::getStatus(), [
                'required' => 'sometimes',
            ]),
            'avatar' => ValidationRuleHelper::storeOrUpdateImageRules($is_update),
            'record' => ValidationRuleHelper::storeOrUpdateRecordRules($is_update),
            'government' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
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
