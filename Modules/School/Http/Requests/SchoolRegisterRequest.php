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

class SchoolRegisterRequest extends FormRequest
{
    use HttpResponse;

    public function prepareForValidation(): void
    {
        RequestHelper::formatPhoneNumber($this, 'admin_phone');
    }

    public function rules(): array
    {
        return [
            'offcial_name' => ValidationRuleHelper::stringRules(),
            'name' => ValidationRuleHelper::stringRules([
                'unique' => 'unique:schools,name',
            ]),
            'email'  => ValidationRuleHelper::emailRules([
                'unique' => 'unique:schools,email',
            ]),
            'password' => ValidationRuleHelper::defaultPasswordRules(),
            'type' => ValidationRuleHelper::enumRules(SchoolTypeEnum::getAvailable()),
            'education_level' => 'array|required',
            'education_level.*' => ValidationRuleHelper::enumRules(EducationLevelEnum::getAvailable()),
            'curriculum' => ValidationRuleHelper::enumRules(CurriculumTypeEnum::getAvailable()),
            'license_number' => ValidationRuleHelper::stringRules(),
            'admin_name' => ValidationRuleHelper::stringRules(),
            'admin_email' => ValidationRuleHelper::emailRules([
                'unique' => 'unique:schools,admin_email',
            ]),
            'admin_phone' => ValidationRuleHelper::phoneRules(),
            'number_of_students' => ValidationRuleHelper::integerRules(),
            'number_of_teachers' => ValidationRuleHelper::integerRules(),
            'address' => ValidationRuleHelper::addressRules([
                'required' => 'nullable',
            ]),
            'government' => ValidationRuleHelper::foreignKeyRules(),
            'city' => ValidationRuleHelper::foreignKeyRules(),
            'location' => 'array|required',
            'location.title' => ValidationRuleHelper::stringRules(),
            'location.latitude' => ValidationRuleHelper::latitudeRules(),
            'location.longitude' => ValidationRuleHelper::longitudeRules(),
            'image' => ValidationRuleHelper::storeOrUpdateImageRules(true),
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
