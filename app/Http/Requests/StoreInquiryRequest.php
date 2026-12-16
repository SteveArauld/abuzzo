<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['contact', 'quote', 'order'])],
            'product_id' => [
                'nullable',
                'integer',
                Rule::exists('products', 'id')->where('is_published', true),
            ],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('ui.validation.name'),
            'email.required' => __('ui.validation.email'),
            'email.email' => __('ui.validation.email'),
            'message.required' => __('ui.validation.message'),
            'product_id.exists' => __('ui.validation.product'),
            'website.max' => __('ui.form.rejected'),
        ];
    }
}
