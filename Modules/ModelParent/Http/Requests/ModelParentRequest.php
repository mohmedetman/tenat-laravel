<?php

namespace Modules\ModelParent\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Auth\Enums\GenderEnum;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Http\Requests\Register\BaseRegisterRequest;

class ModelParentRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $is_update  = request()->method() === 'PUT';

        return [
            ...BaseRegisterRequest::baseRules($is_update),
            'email' => ValidationRuleHelper::emailRules([
                'required' => $is_update ? 'sometimes' : 'required',
                'unique' => $is_update ? 'unique:users,email,' . $this->route('id') : 'unique:users,email,NULL,id,type,' . UserTypeEnum::PARENT,
            ]),
            'phone' => ValidationRuleHelper::phoneRules([
                'required' => $is_update ? 'sometimes' : 'required',
                'unique' => $is_update ? 'unique:users,phone,' . $this->route('id') : 'unique:users,phone,NULL,id,type,' . UserTypeEnum::PARENT,
            ]),
            'status' => ValidationRuleHelper::enumRules(UserStatusEnum::getStatus(), [
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'gender' => ValidationRuleHelper::enumRules(GenderEnum::getValues(), [
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'cardImage' => ValidationRuleHelper::storeOrUpdateImageRules($is_update),
            'id_number' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'avatar' => ValidationRuleHelper::storeOrUpdateImageRules($is_update),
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
