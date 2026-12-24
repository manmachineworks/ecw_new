@php
    // Match a real one-year ceramic service, never silently submit another tier.
    $oneYearService = \App\Models\Service::query()->where('is_active', true)
        ->where(fn ($query) => $query->where('name', 'like', '%ceramic%')->orWhere('slug', 'like', '%ceramic%'))
        ->orderBy('id')->get(['id', 'name', 'slug'])
        ->first(fn ($service) => preg_match('/(?<!\d)1[\s-]*(?:year|yr)\b/i', $service->name.' '.$service->slug));
    $oneYearBranches = \App\Models\Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'city']);
@endphp

@if(!$oneYearService || $oneYearBranches->isEmpty())
    <div class="yc-contact-fallback">
        <p>For 1 Year Ceramic Coating availability and a quote, please speak with our team.</p>
        <a class="thm-btn ecw-btn" href="tel:+918010044000"><span class="ecw-btn__label">Call +91 80-100-44-000</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        <a class="yc-link ecw-btn" href="{{ route('outlets.index') }}"><span class="ecw-btn__label"><span>Find Your Nearest Outlet</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
    </div>
@else
    @if($errors->any())
        <div class="yc-errors" role="alert"><strong>Please check your consultation details.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form class="yc-form" action="{{ route('services.ceramic.enquiry') }}" method="POST">
        @csrf
        <input type="hidden" name="service_id" value="{{ $oneYearService->id }}">
        <div class="yc-honeypot" aria-hidden="true"><label for="yc-website">Leave this field empty</label><input type="text" name="ceramic_website" id="yc-website" tabindex="-1" autocomplete="off"></div>
        <div class="yc-form-grid">
            <div class="yc-full"><label for="yc-service">Selected service</label><input id="yc-service" type="text" value="1 Year Ceramic Coating" readonly aria-describedby="yc-service-help"><small id="yc-service-help">Your request is linked to the outlet’s one-year ceramic service.</small>@error('service_id')<span class="yc-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc-name">Full name *</label><input type="text" id="yc-name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required @error('name') aria-invalid="true" aria-describedby="yc-name-error" @enderror>@error('name')<span class="yc-error" id="yc-name-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc-phone">Mobile number *</label><input type="tel" id="yc-phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" maxlength="20" required @error('phone') aria-invalid="true" aria-describedby="yc-phone-error" @enderror>@error('phone')<span class="yc-error" id="yc-phone-error">{{ $message }}</span>@enderror</div>
            <div class="yc-full"><label for="yc-branch">Preferred outlet *</label><select class="ignore" id="yc-branch" name="branch_id" required @error('branch_id') aria-invalid="true" aria-describedby="yc-branch-error" @enderror><option value="">Choose an outlet</option>@foreach($oneYearBranches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }} — {{ $branch->city }}</option>@endforeach</select>@error('branch_id')<span class="yc-error" id="yc-branch-error">{{ $message }}</span>@enderror</div>
            <div class="yc-full"><label for="yc-vehicle">Vehicle segment *</label><select class="ignore" id="yc-vehicle" name="vehicle_type" required @error('vehicle_type') aria-invalid="true" aria-describedby="yc-vehicle-error" @enderror><option value="">Select your vehicle segment</option>@foreach(['Hatchback', 'Sedan', 'SUV', 'Luxury'] as $segment)<option @selected(old('vehicle_type') === $segment)>{{ $segment }}</option>@endforeach</select>@error('vehicle_type')<span class="yc-error" id="yc-vehicle-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc-date">Preferred date *</label><input type="date" id="yc-date" name="booking_date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" required @error('booking_date') aria-invalid="true" aria-describedby="yc-date-error" @enderror>@error('booking_date')<span class="yc-error" id="yc-date-error">{{ $message }}</span>@enderror</div>
            <div><label for="yc-time">Preferred time *</label><input type="time" id="yc-time" name="booking_time" value="{{ old('booking_time') }}" required @error('booking_time') aria-invalid="true" aria-describedby="yc-time-error" @enderror>@error('booking_time')<span class="yc-error" id="yc-time-error">{{ $message }}</span>@enderror</div>
            <div class="yc-full"><label for="yc-message">Car make/model & consultation details (optional)</label><textarea id="yc-message" name="message" rows="3" maxlength="2000" @error('message') aria-invalid="true" aria-describedby="yc-message-error" @enderror>{{ old('message') }}</textarea>@error('message')<span class="yc-error" id="yc-message-error">{{ $message }}</span>@enderror</div>
        </div>
        <p class="yc-form-help">* Required by the existing appointment flow. This sends a consultation booking request; your outlet will confirm the slot and quote.</p>
        <button type="submit" class="thm-btn ecw-btn"><span class="ecw-btn__label">Request a Consultation</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></button>
    </form>
@endif
