<?php

namespace Modules\FcmNotification\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class NotificationMassageRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            'massage' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'image' => ValidationRuleHelper::storeOrUpdateImageRules($is_update),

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
