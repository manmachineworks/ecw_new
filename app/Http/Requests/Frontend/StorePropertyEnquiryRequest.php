<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePropertyEnquiryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 ()-]{6,19}$/'],
            'email' => ['required', 'email', 'max:255'],
            'city_state' => ['required', 'string', 'max:255'],
            'pin_code' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'landmark' => ['nullable', 'string', 'max:500'],
            'property_type' => ['required', Rule::in(['commercial_plot', 'commercial_building', 'roadside_premises', 'other'])],
            'area' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99', 'decimal:0,2'],
            'frontage' => ['nullable', 'numeric', 'min:0.01', 'max:99999999.99', 'decimal:0,2'],
            'authority' => ['required', Rule::in(['owner', 'authorized_representative'])],
            'can_use_for_car_wash' => ['required', 'boolean'],
            'rent' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:3000'],
            'contact_consent' => ['required', 'accepted'],
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'pin_code.regex' => 'Enter a valid 6-digit Indian PIN code.',
            'phone.regex' => 'Enter a valid phone number, including a country code where needed.',
            'area.min' => 'Enter a property area greater than zero.',
            'contact_consent.accepted' => 'Please agree to be contacted about this property enquiry.',
            'website.max' => 'Unable to submit this enquiry. Please leave the website field empty.',
        ];
    }
}
