<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 ()-]{6,19}$/'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => [
                'required',
                'string',
                Rule::in([
                    'General Inquiry',
                    'Car Wash Booking',
                    'Ceramic Coating or PPF',
                    'Franchise Opportunity',
                    'Rent Property',
                    'Customer Feedback',
                ]),
            ],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid phone number (e.g., 9876543210 or +91 9876543210).',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please enter your message so our team can assist you.',
            'message.min' => 'Please share a bit more detail (at least 10 characters).',
            'website.max' => 'Unable to submit this enquiry.',
        ];
    }
}
