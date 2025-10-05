<?php

namespace Modules\Employee\Http\Requests;

use App\Helpers\RequestHelper;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\GenderEnum;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Http\Requests\Register\BaseRegisterRequest;

class EmployeeRequest extends FormRequest
{
    use HttpResponse;
    public function prepareForValidation(): void
    {
        RequestHelper::formatPhoneNumber($this);
    }
    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            ...BaseRegisterRequest::baseRules($is_update),
            'email' => ValidationRuleHelper::emailRules([
                'required' => $is_update ? 'sometimes' : 'required',
                'unique' => $is_update ? 'unique:users,email,' . $this->route('id') : 'unique:users,email,NULL,id,type,' . UserTypeEnum::ADMIN_EMPLOYEE,
            ]),
            'avatar' => ValidationRuleHelper::storeOrUpdateImageRules($is_update),
            'gender' => ValidationRuleHelper::enumRules(GenderEnum::getValues(),[
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'status' => ValidationRuleHelper::enumRules(UserStatusEnum::getStatus(), [
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'role_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => $is_update ? 'sometimes' : 'required',
                // 'exists' => 'exists:roles,id'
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

    public function messages()
    {
        return [
            'exists' => __('validation.not_exists'),
        ];
    }
}
