<form method="POST" action="{{ route('franchise.store') }}" class="ecw-fr-form" id="franchise-enquiry" aria-label="Get franchise details">
  @csrf
  <input type="hidden" name="enquiry_type" value="hero">
  <input type="hidden" name="message" value="{{ old('message') }}">
  @if($errors->any())<div class="ecw-fr-errors" role="alert"><strong>Please check your details.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  <div class="ecw-fr-fields">
    @foreach(['name'=>['Full Name','text','name',255], 'phone'=>['Phone Number','tel','tel',20], 'email'=>['Email Address','email','email',255], 'city'=>['City','text','address-level2',120], 'state'=>['State','text','address-level1',120], 'shop_size'=>['Available Space (sq. ft.)','text','off',120]] as $field=>$config)
      <div class="ecw-fr-field">
        <label class="ecw-fr-hero-label" for="franchise-enquiry-{{ $field }}">{{ $config[0] }} *</label>
        <div class="ecw-fr-hero-input"><i class="fa-solid {{ ['name'=>'fa-user','phone'=>'fa-phone','email'=>'fa-envelope','city'=>'fa-location-dot','state'=>'fa-map','shop_size'=>'fa-building'][$field] }}" aria-hidden="true"></i><input id="franchise-enquiry-{{ $field }}" name="{{ $field }}" type="{{ $config[1] }}" autocomplete="{{ $config[2] }}" maxlength="{{ $config[3] }}" placeholder="{{ $config[0] }} *" value="{{ old($field) }}" required @error($field) aria-invalid="true" aria-describedby="franchise-enquiry-{{ $field }}-error" @enderror></div>
        @error($field)<span class="ecw-fr-field-error" id="franchise-enquiry-{{ $field }}-error">{{ $message }}</span>@enderror
      </div>
    @endforeach
  </div>
  <fieldset class="ecw-fr-budget-fieldset">
    <legend class="ecw-fr-budget-legend">Planned Investment Budget</legend>
    <div class="ecw-fr-budget-chips">
      @foreach(['10L-20L' => '₹15L - ₹25L', '20L-30L' => '₹25L - ₹35L', '30L+' => '₹35L+'] as $val => $label)
        <label class="ecw-fr-budget-chip">
          <input type="radio" name="investment_range" value="{{ $val }}" @checked(old('investment_range', '10L-20L') === $val)>
          <span>{{ $label }}</span>
        </label>
      @endforeach
    </div>
  </fieldset>
  <button class="thm-btn ecw-btn" type="submit"><span class="ecw-btn__label">GET FRANCHISE DETAILS</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></button>
  <p class="ecw-fr-nda-note"><i class="fa-solid fa-lock" aria-hidden="true"></i><span>100% Confidential &bull; Direct Manmachine Group Backing</span></p>
</form>
