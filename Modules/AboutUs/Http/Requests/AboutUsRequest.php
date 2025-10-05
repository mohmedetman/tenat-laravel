<?php

namespace Modules\AboutUs\Http\Requests;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;

class AboutUsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ValidationRuleHelper::stringRules([
                'required' => 'nullable',
            ]),
            'link' => ValidationRuleHelper::stringRules([
                'required' => 'nullable',
            ]),
            'description' => ValidationRuleHelper::longTextRules([
                'required' => 'required',
            ]),
            'video' => ValidationRuleHelper::storeOrUpdateVideoRules(true),
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
