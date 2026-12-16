<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'deliver_to_billing' => $this->boolean('deliver_to_billing'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $differentAddress = Rule::requiredIf(fn (): bool => ! $this->boolean('deliver_to_billing'));

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'street' => ['required', 'string', 'max:180'],
            'postal_code' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:80'],
            'deliver_to_billing' => ['boolean'],
            'delivery_name' => [$differentAddress, 'nullable', 'string', 'max:120'],
            'delivery_street' => [$differentAddress, 'nullable', 'string', 'max:180'],
            'delivery_postal_code' => [$differentAddress, 'nullable', 'string', 'max:20'],
            'delivery_city' => [$differentAddress, 'nullable', 'string', 'max:120'],
            'delivery_country' => [$differentAddress, 'nullable', 'string', 'max:80'],
            'delivery_phone' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Bitte geben Sie Ihren Namen an.',
            'email.required' => 'Bitte geben Sie Ihre E-Mail-Adresse an.',
            'email.email' => 'Bitte geben Sie eine gültige E-Mail-Adresse an.',
            'street.required' => 'Bitte geben Sie die Straße an.',
            'postal_code.required' => 'Bitte geben Sie die Postleitzahl an.',
            'city.required' => 'Bitte geben Sie den Ort an.',
            'country.required' => 'Bitte geben Sie das Land an.',
            'delivery_name.required' => 'Bitte geben Sie den Namen für die Lieferadresse an.',
            'delivery_street.required' => 'Bitte geben Sie die Straße der Lieferadresse an.',
            'delivery_postal_code.required' => 'Bitte geben Sie die Postleitzahl der Lieferadresse an.',
            'delivery_city.required' => 'Bitte geben Sie den Ort der Lieferadresse an.',
            'delivery_country.required' => 'Bitte geben Sie das Land der Lieferadresse an.',
        ];
    }
}
