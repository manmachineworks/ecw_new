<?php

namespace App\Http\Requests\Frontend;

use App\Models\FranchiseApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFranchiseApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'city_id' => ['nullable', 'exists:cities,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'enquiry_type' => ['nullable', Rule::in(['hero'])],
            'investment_range' => ['required_unless:enquiry_type,hero', 'nullable', Rule::in(FranchiseApplication::INVESTMENT_RANGES)],
            'shop_size' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:3000'],
            'documents.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:4096'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_address' => ['nullable', 'string', 'max:255'],
        ];
    }
}
