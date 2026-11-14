<?php

namespace App\Http\Requests\Admin;

use App\Models\Setting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $input = $this->all();

        // Normalize WhatsApp number if provided
        if (isset($input['whatsapp'])) {
            $input['whatsapp'] = Setting::normalizeWhatsApp($input['whatsapp']);
        }

        // Handle boolean toggle for show_completed_orders_stat
        $input['show_completed_orders_stat'] = $this->boolean('show_completed_orders_stat') ? '1' : '0';
        $input['publish_business_details'] = $this->boolean('publish_business_details') ? '1' : '0';

        $this->replace($input);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [];
        $definitions = config('settings.keys', []);

        foreach ($definitions as $key => $def) {
            if ($key === 'logo_image') {
                continue;
            }
            $rules[$key] = $def['rules'] ?? ['nullable', 'string'];
        }

        // Special handling for logo file upload and logo removal
        $rules['logo'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        $rules['remove_logo'] = ['nullable', 'boolean'];

        // If phone is provided, ensure it can be normalized to a plausible number
        $rules['phone'] = [
            'required',
            'string',
            'max:30',
            function (string $attribute, mixed $value, \Closure $fail) {
                if (Setting::normalizeInternationalPhone((string) $value) === null) {
                    $fail('The helpline phone number cannot be normalised to a valid international format (e.g. 0300-1234567 or 022-2781234).');
                }
            },
        ];

        return $rules;
    }

    /**
     * Custom attribute names for validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'site_name' => 'Site Name',
            'phone' => 'Helpline Phone',
            'whatsapp' => 'WhatsApp Number',
            'facebook_url' => 'Facebook URL',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'logo' => 'Logo Image',
        ];
    }
}
