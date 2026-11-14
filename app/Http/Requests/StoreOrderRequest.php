<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                // Validates standard Pakistani and international phone formats (e.g. 03001234567, 0300-1234567, +923001234567)
                'regex:/^(\+92|0092|0)?3[0-9]{2}[-\s]?[0-9]{7}$|^[0-9+\-\s()]{10,20}$/',
            ],
            'pickup_shop' => ['required', 'string', 'max:255'],
            'items' => ['required', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:1000'],
            'consent' => ['accepted'],
            // honeypot field is checked in OrderController@store
            'website' => ['nullable', 'string'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'phone.required' => 'Please enter a contact phone number.',
            'phone.regex' => 'Please enter a valid phone number (e.g. 0300-1234567).',
            'pickup_shop.required' => 'Please mention the shop or store name and area.',
            'items.required' => 'Please describe the items you need delivered.',
            'address.required' => 'Please provide your delivery address in Hyderabad.',
            'consent.accepted' => 'You must agree to the Terms and Privacy Policy to dispatch an order.',
        ];
    }
}
