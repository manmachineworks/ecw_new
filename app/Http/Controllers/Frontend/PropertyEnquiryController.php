<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StorePropertyEnquiryRequest;
use App\Models\PropertyEnquiry;
use Illuminate\Http\RedirectResponse;

class PropertyEnquiryController extends Controller
{
    public function store(StorePropertyEnquiryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('website');
        $data['contact_consent'] = true;
        PropertyEnquiry::create($data);

        return redirect(route('property.rent').'#property-enquiry')
            ->with('property_status', 'Your property enquiry has been received for review. Submission does not mean the property has been approved.');
    }
}
