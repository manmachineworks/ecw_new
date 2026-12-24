<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreContactRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('website');

        Log::info('Contact form enquiry submitted', [
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'ip' => $request->ip(),
        ]);

        return redirect(route('contact').'#contact-form')
            ->with('contact_status', 'Thank you, '.$data['name'].'! Your message has been received. Our customer care team will get back to you within 24 hours.');
    }
}
