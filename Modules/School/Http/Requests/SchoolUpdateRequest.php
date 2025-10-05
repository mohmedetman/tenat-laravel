<?php

namespace Modules\School\Http\Requests;

use App\Helpers\RequestHelper;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\School\Enums\CurriculumTypeEnum;
use Modules\School\Enums\EducationLevelEnum;
use Modules\School\Enums\SchoolTypeEnum;

class SchoolUpdateRequest extends FormRequest
{
    use HttpResponse;

    public function prepareForValidation(): void
    {
        RequestHelper::formatPhoneNumber($this, 'admin_phone');
    }

    public function rules(): array
    {
        return [
            'offcial_name' => ValidationRuleHelper::stringRules([
                'required' => 'sometimes',
            ]),
            // 'name' => ValidationRuleHelper::stringRules([
            //     'unique' => 'unique:schools,name,' . $this->id,
            //     'required' => 'sometimes',
            // ]),
            // 'email'  => ValidationRuleHelper::emailRules([
            //     'unique' => 'unique:schools,email,' . $this->id,
            //     'required' => 'sometimes',
            // ]),
            'password' => ValidationRuleHelper::defaultPasswordRules([
                'required' => 'sometimes',
            ]),
            'type' => ValidationRuleHelper::enumRules(SchoolTypeEnum::getAvailable(), [
                'required' => 'sometimes',
            ]),
            'education_level' => 'array',
            'education_level.*' => ValidationRuleHelper::enumRules(EducationLevelEnum::getAvailable(), [
                'required' => 'sometimes',
            ]),
            'curriculum' => ValidationRuleHelper::enumRules(CurriculumTypeEnum::getAvailable(), [
                'required' => 'sometimes',
            ]),
            'license_number' => ValidationRuleHelper::stringRules([
                'required' => 'sometimes',
            ]),
            'admin_name' => ValidationRuleHelper::stringRules([
                'required' => 'sometimes',
            ]),
            'admin_email' => ValidationRuleHelper::emailRules([
                'unique' => 'unique:schools,admin_email,' . $this->id,
                'required' => 'sometimes',
            ]),
            'admin_phone' => ValidationRuleHelper::phoneRules([
                'required' => 'sometimes',
            ]),
            'number_of_students' => ValidationRuleHelper::integerRules([
                'required' => 'sometimes',
            ]),
            'number_of_teachers' => ValidationRuleHelper::integerRules([
                'required' => 'sometimes',
            ]),
            'address' => ValidationRuleHelper::addressRules([
                'required' => 'sometimes',
            ]),
            'government' => ValidationRuleHelper::foreignKeyRules([
                'required' => 'sometimes',
            ]),
            'city' => ValidationRuleHelper::foreignKeyRules([
                'required' => 'sometimes',
            ]),
            'image' => ValidationRuleHelper::storeOrUpdateImageRules(true),
            'location' => 'array|nullable',
            'location.title' => ValidationRuleHelper::stringRules([
                'required' => 'sometimes',
            ]),
            'location.latitude' => ValidationRuleHelper::latitudeRules([
                'required' => 'sometimes',
            ]),
            'location.longitude' => ValidationRuleHelper::longitudeRules([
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
    public function messages()
    {
        return [
            'exists' => __('validation.not_exists'),
        ];
    }
}
