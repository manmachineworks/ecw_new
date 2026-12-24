@php
    // Match a real two-year ceramic service, never silently submit another tier.
    $twoYearService = \App\Models\Service::query()->where('is_active', true)
        ->where(fn ($query) => $query->where('name', 'like', '%ceramic%')->orWhere('slug', 'like', '%ceramic%'))
        ->orderBy('id')->get(['id', 'name', 'slug'])
        ->first(fn ($service) => preg_match('/(?<!\d)2[\s-]*(?:year|yr)\b/i', $service->name.' '.$service->slug));
    $twoYearBranches = \App\Models\Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'city']);
@endphp

@if(!$twoYearService || $twoYearBranches->isEmpty())
    <div class="yc2-contact-fallback">
        <p>For 2-Year Ceramic Coating availability and a quote, please speak with our team.</p>
        <a class="thm-btn ecw-btn" href="tel:+918010044000"><span class="ecw-btn__label">Call +91 80-100-44-000</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        <a class="yc2-link ecw-btn" href="{{ route('outlets.index') }}"><span class="ecw-btn__label"><span>Find Your Nearest Outlet</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
    </div>
@else
    @if($errors->any())
        <div class="yc2-errors" role="alert"><strong>Please check your consultation details.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form class="yc2-form" action="{{ route('services.ceramic.enquiry') }}" method="POST">
        @csrf
        <input type="hidden" name="service_id" value="{{ $twoYearService->id }}">
        <div class="yc2-honeypot" aria-hidden="true"><label for="yc2-website">Leave this field empty</label><input type="text" name="ceramic_website" id="yc2-website" tabindex="-1" autocomplete="off"></div>
        <div class="yc2-form-grid">
            <div class="yc2-full"><label for="yc2-service">Selected service</label><input id="yc2-service" type="text" value="2-Year Ceramic Coating" readonly aria-describedby="yc2-service-help"><small id="yc2-service-help">Your request is linked to the outlet’s two-year ceramic service.</small>@error('service_id')<span class="yc2-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc2-name">Full name *</label><input type="text" id="yc2-name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required @error('name') aria-invalid="true" aria-describedby="yc2-name-error" @enderror>@error('name')<span class="yc2-error" id="yc2-name-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc2-phone">Mobile number *</label><input type="tel" id="yc2-phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" maxlength="20" required @error('phone') aria-invalid="true" aria-describedby="yc2-phone-error" @enderror>@error('phone')<span class="yc2-error" id="yc2-phone-error">{{ $message }}</span>@enderror</div>
            <div class="yc2-full"><label for="yc2-email">Email (optional)</label><input type="email" id="yc2-email" name="email" autocomplete="email" maxlength="255" value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="yc2-email-error" @enderror>@error('email')<span class="yc2-error" id="yc2-email-error">{{ $message }}</span>@enderror</div>
            <div class="yc2-full"><label for="yc2-branch">Preferred outlet *</label><select class="ignore" id="yc2-branch" name="branch_id" required @error('branch_id') aria-invalid="true" aria-describedby="yc2-branch-error" @enderror><option value="">Choose an outlet</option>@foreach($twoYearBranches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }} — {{ $branch->city }}</option>@endforeach</select>@error('branch_id')<span class="yc2-error" id="yc2-branch-error">{{ $message }}</span>@enderror</div>
            <div class="yc2-full"><label for="yc2-vehicle">Vehicle segment *</label><select class="ignore" id="yc2-vehicle" name="vehicle_type" required @error('vehicle_type') aria-invalid="true" aria-describedby="yc2-vehicle-error" @enderror><option value="">Select your vehicle segment</option>@foreach(['Hatchback', 'Sedan', 'SUV', 'Luxury'] as $segment)<option @selected(old('vehicle_type') === $segment)>{{ $segment }}</option>@endforeach</select>@error('vehicle_type')<span class="yc2-error" id="yc2-vehicle-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc2-date">Preferred date *</label><input type="date" id="yc2-date" name="booking_date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" required @error('booking_date') aria-invalid="true" aria-describedby="yc2-date-error" @enderror>@error('booking_date')<span class="yc2-error" id="yc2-date-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc2-time">Preferred time *</label><input type="time" id="yc2-time" name="booking_time" value="{{ old('booking_time') }}" required @error('booking_time') aria-invalid="true" aria-describedby="yc2-time-error" @enderror>@error('booking_time')<span class="yc2-error" id="yc2-time-error">{{ $message }}</span>@enderror</div>
            <div class="yc2-full"><label for="yc2-message">Car make/model & consultation details (optional)</label><textarea id="yc2-message" name="message" rows="3" maxlength="2000" @error('message') aria-invalid="true" aria-describedby="yc2-message-error" @enderror>{{ old('message') }}</textarea>@error('message')<span class="yc2-error" id="yc2-message-error">{{ $message }}</span>@enderror</div>
        </div>
        <p class="yc2-form-help">* Required by the existing appointment flow. This sends a consultation booking request; your outlet will confirm the slot and quote.</p>
        <p class="yc2-form-help">Submitting this request asks our team to contact you about this service. <a href="{{ route('legal.privacy') }}">Privacy Policy</a>.</p>
        <button type="submit" class="thm-btn ecw-btn"><span class="ecw-btn__label">Request a Consultation</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></button>
    </form>
@endif
