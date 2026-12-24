<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $phoneRules = ['required', 'string', 'max:20'];
        if ($this->routeIs('services.ceramic.enquiry')) {
            $phoneRules[] = 'regex:/^(?=(?:\D*\d){7,15}\D*$)\+?[0-9][0-9\s().-]*[0-9]$/';
        }

        return [
            'ceramic_website' => ['nullable', 'string', 'max:0'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => $phoneRules,
            'email' => ['nullable', 'email', 'max:255'],
            'vehicle_type' => ['required', 'string', 'max:120'],
            'vehicle_registration' => ['nullable', 'string', 'max:120'],
            'service_id' => ['required', 'exists:services,id'],
            'time_slot_id' => ['nullable', 'exists:time_slots,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'date_format:H:i'],
            'message' => ['nullable', 'string', 'max:2000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_address' => ['nullable', 'string', 'max:255'],
            'customer_tag' => ['nullable', Rule::in(['vip', 'regular', 'new'])],
        ];
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Enter a valid mobile number using digits and an optional country code.'];
    }
}
