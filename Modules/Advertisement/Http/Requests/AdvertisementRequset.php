<?php

namespace Modules\Advertisement\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Advertisement\Enums\AdvertisementEnum;

class AdvertisementRequset extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $is_update = request()->method() == 'PUT';
        return [
            'title' => ValidationRuleHelper::stringRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'description' => ValidationRuleHelper::longTextRules([
                'required' => $is_update ? 'sometimes' : 'required',
            ]),
            'duration' => ValidationRuleHelper::enumRules(
                AdvertisementEnum::getDuration(),
                [
                    'required' => $is_update ? 'sometimes' : 'required',
                ]
            ),
            'link' => ValidationRuleHelper::urlRules(!$is_update),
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
