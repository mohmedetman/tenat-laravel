<?php

namespace Modules\SupportChat\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use App\Traits\HttpResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SupportChat\Enums\SupportChatEnum;

class StoreMessageRequest extends FormRequest
{
    use HttpResponse;

    public function prepareForValidation()
    {
        $inputs = $this->all();

        if (! isset($inputs['body'])) {
            unset($inputs['body']);
        } else {
            unset($inputs['media']);
        }

        $this->replace($inputs);
    }

    public function rules(): array
    {
        $hasMedia = $this->hasFile('media');
        $isCustomer = SupportChatEnum::isCustomer();

        return [

            'body' => ValidationRuleHelper::longTextRules(['required' => $hasMedia ? 'sometimes' : 'required']),
            'to_user_id' => ! $isCustomer ? ['required'] : ['exclude'],
            'media' => ValidationRuleHelper::fileRules(! $hasMedia),
            'cached_media_path' => ['sometimes'],
            'local_id' => ['sometimes'], // for mobile only not stored in db
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $this->throwValidationException($validator);
    }
}
