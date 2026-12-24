<form method="POST" action="{{ route('franchise.store') }}" class="ecw-fr-form ecw-fr-bottom-form" id="{{ $formId }}" aria-label="Franchise enquiry">
  @csrf
  @if($errors->any())
    <div class="ecw-fr-errors" role="alert">
      <strong>Please check your details.</strong>
      <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="ecw-fr-fields ecw-fr-bottom-grid">
    {{-- Row 1: Full Name & Phone Number --}}
    <div class="ecw-fr-field">
      <label for="{{ $formId }}-name">Full Name <span aria-hidden="true">*</span></label>
      <div class="ecw-fr-input-wrap">
        <i class="fa-regular fa-user" aria-hidden="true"></i>
        <input id="{{ $formId }}-name" name="name" type="text" autocomplete="name" maxlength="255" placeholder="Enter your full name" value="{{ old('name') }}" required @error('name') aria-invalid="true" aria-describedby="{{ $formId }}-name-error" @enderror>
      </div>
      @error('name')<span class="ecw-fr-field-error" id="{{ $formId }}-name-error">{{ $message }}</span>@enderror
    </div>

    <div class="ecw-fr-field">
      <label for="{{ $formId }}-phone">Phone Number <span aria-hidden="true">*</span></label>
      <div class="ecw-fr-input-wrap">
        <i class="fa-solid fa-phone" aria-hidden="true"></i>
        <input id="{{ $formId }}-phone" name="phone" type="tel" autocomplete="tel" maxlength="20" placeholder="+91 98765 43210" value="{{ old('phone') }}" required @error('phone') aria-invalid="true" aria-describedby="{{ $formId }}-phone-error" @enderror>
      </div>
      @error('phone')<span class="ecw-fr-field-error" id="{{ $formId }}-phone-error">{{ $message }}</span>@enderror
    </div>

    {{-- Row 2: Email Address & Preferred City --}}
    <div class="ecw-fr-field">
      <label for="{{ $formId }}-email">Email Address <span aria-hidden="true">*</span></label>
      <div class="ecw-fr-input-wrap">
        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
        <input id="{{ $formId }}-email" name="email" type="email" autocomplete="email" maxlength="255" placeholder="you@example.com" value="{{ old('email') }}" required @error('email') aria-invalid="true" aria-describedby="{{ $formId }}-email-error" @enderror>
      </div>
      @error('email')<span class="ecw-fr-field-error" id="{{ $formId }}-email-error">{{ $message }}</span>@enderror
    </div>

    <div class="ecw-fr-field">
      <label for="{{ $formId }}-city">Preferred City <span aria-hidden="true">*</span></label>
      <div class="ecw-fr-input-wrap">
        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
        <input id="{{ $formId }}-city" name="city" type="text" autocomplete="address-level2" maxlength="120" placeholder="e.g. Pune" value="{{ old('city') }}" required @error('city') aria-invalid="true" aria-describedby="{{ $formId }}-city-error" @enderror>
      </div>
      @error('city')<span class="ecw-fr-field-error" id="{{ $formId }}-city-error">{{ $message }}</span>@enderror
    </div>

    {{-- Row 3: State Dropdown & Available Space --}}
    <div class="ecw-fr-field">
      <label for="{{ $formId }}-state">State <span aria-hidden="true">*</span></label>
      <div class="ecw-fr-input-wrap ecw-fr-select-wrap">
        <i class="fa-solid fa-map" aria-hidden="true"></i>
        <select class="ignore" id="{{ $formId }}-state" name="state" required @error('state') aria-invalid="true" aria-describedby="{{ $formId }}-state-error" @enderror>
          <option value="" disabled @selected(!old('state'))>e.g. Maharashtra</option>
          @foreach(['Maharashtra', 'Delhi NCR', 'Karnataka', 'Tamil Nadu', 'Telangana', 'Gujarat', 'Uttar Pradesh', 'Rajasthan', 'Punjab', 'Haryana', 'West Bengal', 'Bihar', 'Madhya Pradesh', 'Kerala', 'Other State'] as $stateOption)
            <option value="{{ $stateOption }}" @selected(old('state') === $stateOption)>{{ $stateOption }}</option>
          @endforeach
        </select>
        <span class="ecw-fr-select-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
      </div>
      @error('state')<span class="ecw-fr-field-error" id="{{ $formId }}-state-error">{{ $message }}</span>@enderror
    </div>

    <div class="ecw-fr-field">
      <label for="{{ $formId }}-space">Available Space (sq. ft.) <span aria-hidden="true">*</span></label>
      <div class="ecw-fr-input-wrap">
        <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i>
        <input id="{{ $formId }}-space" name="shop_size" type="text" maxlength="120" placeholder="e.g. 1,000 sq. ft. or more" value="{{ old('shop_size') }}" required @error('shop_size') aria-invalid="true" aria-describedby="{{ $formId }}-space-error" @enderror>
      </div>
      @error('shop_size')<span class="ecw-fr-field-error" id="{{ $formId }}-space-error">{{ $message }}</span>@enderror
    </div>

    {{-- Row 4: Available Investment Budget (Segmented Controls) --}}
    <div class="ecw-fr-field ecw-fr-field--full">
      <fieldset class="ecw-fr-bottom-budget">
        <legend>Available Investment Budget <span aria-hidden="true">*</span></legend>
        <div class="ecw-fr-bottom-budget-chips">
          @foreach(['10L-20L' => '₹20–30 Lakh', '20L-30L' => '₹30–50 Lakh', '30L+' => '₹50 Lakh+'] as $range => $label)
            <label class="ecw-fr-bottom-budget-chip">
              <input type="radio" name="investment_range" value="{{ $range }}" required @checked(old('investment_range', '10L-20L') === $range)>
              <span>{{ $label }}</span>
            </label>
          @endforeach
        </div>
      </fieldset>
      @error('investment_range')<span class="ecw-fr-field-error">{{ $message }}</span>@enderror
    </div>

    {{-- Row 5: Preferred Format / Questions Textarea --}}
    <div class="ecw-fr-field ecw-fr-field--full">
      <label for="{{ $formId }}-message">Preferred Format / Questions <span class="ecw-fr-opt">(Optional)</span></label>
      <textarea id="{{ $formId }}-message" name="message" rows="3" maxlength="3000" placeholder="Share your preferred studio format, property details or any questions...">{{ old('message') }}</textarea>
      @error('message')<span class="ecw-fr-field-error">{{ $message }}</span>@enderror
    </div>
  </div>

  {{-- Row 6: Consent Checkbox --}}
  <label class="ecw-fr-consent" for="{{ $formId }}-consent">
    <input type="checkbox" id="{{ $formId }}-consent" name="contact_consent" value="1" required @checked(old('contact_consent'))>
    <span>I agree to be contacted by the franchise team and accept the <a href="{{ route('legal.privacy') }}">Privacy Policy</a>.</span>
  </label>

  {{-- Submit Button --}}
  <button class="thm-btn ecw-btn" type="submit">
    <span class="ecw-btn__label">GET FRANCHISE DETAILS</span>
    <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
  </button>
</form>
