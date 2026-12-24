@php
    $coatingServices = \App\Models\Service::query()->where('is_active', true)
        ->where(fn ($query) => $query->where('name', 'like', '%ceramic%')->orWhere('slug', 'like', '%ceramic%'))
        ->orderBy('name')->get();
    $coatingBranches = \App\Models\Branch::query()->where('is_active', true)->orderBy('name')->get();
@endphp
@if($coatingServices->isEmpty() || $coatingBranches->isEmpty())
    <p>For current ceramic coating availability and an estimate, please speak with our team.</p>
    <a class="thm-btn ecw-btn" href="tel:+918010044000"><span class="ecw-btn__label">Call +91 80-100-44-000</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
    <a class="cc-link ecw-btn" href="{{ route('outlets.index') }}"><span class="ecw-btn__label"><span class="cc-link-label">Find an outlet </span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
@else
    @if($errors->any())
        <div class="cc-errors" role="alert"><strong>Please check your details.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('services.ceramic.enquiry') }}" method="POST" class="cc-form">
        @csrf
        <div class="cc-honeypot" aria-hidden="true"><label for="cc-website">Leave this field empty</label><input type="text" id="cc-website" name="ceramic_website" tabindex="-1" autocomplete="off"></div>
        <div class="cc-form-grid">
            @foreach([
                ['name','Name','text','name',255],
                ['phone','Mobile number','tel','tel',20],
            ] as $field)
            <div><label for="cc-{{ $field[0] }}">{{ $field[1] }} <span aria-hidden="true">*</span></label><input id="cc-{{ $field[0] }}" name="{{ $field[0] }}" type="{{ $field[2] }}" autocomplete="{{ $field[3] }}" maxlength="{{ $field[4] }}" value="{{ old($field[0]) }}" required @error($field[0]) aria-invalid="true" aria-describedby="cc-{{ $field[0] }}-error" @enderror>@error($field[0])<span class="cc-error" id="cc-{{ $field[0] }}-error">{{ $message }}</span>@enderror</div>
            @endforeach
            <div class="cc-full"><label for="cc-branch">Preferred outlet *</label><select class="ignore" id="cc-branch" name="branch_id" required @error('branch_id') aria-invalid="true" aria-describedby="cc-branch-error" @enderror><option value="">Choose an outlet</option>@foreach($coatingBranches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }} — {{ $branch->city }}</option>@endforeach</select>@error('branch_id')<span class="cc-error" id="cc-branch-error">{{ $message }}</span>@enderror</div>
            <div class="cc-full"><label for="cc-service">Ceramic service *</label><select class="ignore" id="cc-service" name="service_id" required @error('service_id') aria-invalid="true" aria-describedby="cc-service-error" @enderror><option value="">Choose a ceramic service</option>@foreach($coatingServices as $service)<option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->name }}</option>@endforeach</select>@error('service_id')<span class="cc-error" id="cc-service-error">{{ $message }}</span>@enderror</div>
            <div class="cc-full"><label for="cc-vehicle">Vehicle type *</label><select class="ignore" id="cc-vehicle" name="vehicle_type" required @error('vehicle_type') aria-invalid="true" aria-describedby="cc-vehicle-error" @enderror><option value="">Select vehicle type</option>@foreach(['Hatchback','Sedan','SUV','Luxury'] as $vehicle)<option @selected(old('vehicle_type') === $vehicle)>{{ $vehicle }}</option>@endforeach</select>@error('vehicle_type')<span class="cc-error" id="cc-vehicle-error">{{ $message }}</span>@enderror</div>
            <div><label for="cc-date">Preferred date *</label><input id="cc-date" name="booking_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" required @error('booking_date') aria-invalid="true" aria-describedby="cc-date-error" @enderror>@error('booking_date')<span class="cc-error" id="cc-date-error">{{ $message }}</span>@enderror</div>
            <div><label for="cc-time">Preferred time *</label><input id="cc-time" name="booking_time" type="time" value="{{ old('booking_time') }}" required @error('booking_time') aria-invalid="true" aria-describedby="cc-time-error" @enderror>@error('booking_time')<span class="cc-error" id="cc-time-error">{{ $message }}</span>@enderror</div>
            <div class="cc-full"><label for="cc-message">Car make, model & package interest (optional)</label><textarea id="cc-message" name="message" rows="3" maxlength="2000" placeholder="Tell us about your car and your preferred tier, or say Not sure." @error('message') aria-invalid="true" aria-describedby="cc-message-error" @enderror>{{ old('message') }}</textarea>@error('message')<span class="cc-error" id="cc-message-error">{{ $message }}</span>@enderror</div>
        </div>
        <p class="cc-form-help">* Required. This sends a consultation booking request. Your slot and estimate are subject to outlet confirmation.</p>
        <button class="thm-btn ecw-btn" type="submit"><span class="ecw-btn__label">Request Consultation</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></button>
    </form>
@endif
