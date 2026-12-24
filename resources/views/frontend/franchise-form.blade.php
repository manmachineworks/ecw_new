@extends('layouts.main')

@section('title', 'Apply For Franchise')

@push('css')
<style>
    .franchise-hero {
        padding: 120px 0 80px;
        background: linear-gradient(135deg, rgba(33, 26, 18, 0.92), rgba(33, 26, 18, 0.82)),
            url('{{ asset('assets/images/resources/about-five-img-1.jpg') }}') center/cover;
    }

    .franchise-shell {
        margin-top: -50px;
        padding-bottom: 90px;
    }

    .franchise-card {
        border: 0;
        border-radius: 24px;
        box-shadow: 0 24px 55px rgba(19, 16, 11, 0.10);
    }
</style>
@endpush

@section('content')
<section class="franchise-hero">
    <div class="container text-center">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3">Franchise CRM Pipeline</span>
        <h1 class="text-white display-5 fw-bold">Apply to open an Exppress Car Wash franchise.</h1>
        <p class="text-white-50 fs-5 mb-0">Applications are scored automatically, routed to the least busy manager, and tracked through a multi-stage approval workflow.</p>
    </div>
</section>

<section class="franchise-shell">
    <div class="container">
        @if (session('status'))
            <div class="alert alert-success rounded-4 shadow-sm border-0">
                {{ session('status') }}
            </div>
        @endif

        <div class="card franchise-card">
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 text-white h-100" style="background: linear-gradient(180deg, #111111 0%, #2b2418 100%);">
                            <h3 class="text-white">Approval stages</h3>
                            <ol class="mb-4 ps-3">
                                <li>New</li>
                                <li>Under Review</li>
                                <li>Contacted</li>
                                <li>Approved</li>
                                <li>Onboarded</li>
                            </ol>

                            <p class="text-white-50 mb-0">Upload your documents upfront to improve the lead score and reduce review time.</p>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('franchise.store') }}" enctype="multipart/form-data" class="row g-4">
                            @csrf

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3" value="{{ old('name') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="text" name="phone" class="form-control form-control-lg rounded-3" value="{{ old('phone') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control form-control-lg rounded-3" value="{{ old('email') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Preferred City</label>
                                <input list="cities-list" name="city" class="form-control form-control-lg rounded-3" value="{{ old('city') }}" required>
                                <datalist id="cities-list">
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->name }}"></option>
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">State</label>
                                <input type="text" name="state" class="form-control form-control-lg rounded-3" value="{{ old('state') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Investment Range</label>
                                <select name="investment_range" class="form-select form-select-lg rounded-3" required>
                                    <option value="">Choose investment</option>
                                    @foreach ($investmentRanges as $investmentRange)
                                        <option value="{{ $investmentRange }}" @selected(old('investment_range') === $investmentRange)>{{ $investmentRange }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Available Land / Shop Size</label>
                                <input type="text" name="shop_size" class="form-control form-control-lg rounded-3" value="{{ old('shop_size') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Documents</label>
                                <input type="file" name="documents[]" class="form-control form-control-lg rounded-3" multiple>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea name="message" rows="5" class="form-control rounded-3">{{ old('message') }}</textarea>
                            </div>

                            <input type="hidden" name="latitude" id="franchise-latitude" value="{{ old('latitude') }}">
                            <input type="hidden" name="longitude" id="franchise-longitude" value="{{ old('longitude') }}">
                            <input type="hidden" name="location_address" id="franchise-address" value="{{ old('location_address') }}">

                            <div class="col-12">
                                <div class="alert alert-light border rounded-4 mb-0">
                                    <strong>Location:</strong> <span id="franchise-location-status">Waiting for browser permission...</span>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-warning btn-lg px-5 rounded-pill fw-semibold ecw-btn"><span class="ecw-btn__label">Submit Franchise Application</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const franchiseLocationStatus = document.getElementById('franchise-location-status');
    const franchiseLatitude = document.getElementById('franchise-latitude');
    const franchiseLongitude = document.getElementById('franchise-longitude');
    const franchiseAddress = document.getElementById('franchise-address');

    async function captureFranchiseLocation() {
        if (! navigator.geolocation) {
            franchiseLocationStatus.textContent = 'Geolocation is not supported.';
            return;
        }

        navigator.geolocation.getCurrentPosition(async (position) => {
            const { latitude, longitude } = position.coords;
            franchiseLatitude.value = latitude;
            franchiseLongitude.value = longitude;

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latitude}&lon=${longitude}`);
                const data = await response.json();
                franchiseAddress.value = data.display_name || `${latitude}, ${longitude}`;
            } catch (error) {
                franchiseAddress.value = `${latitude}, ${longitude}`;
            }

            franchiseLocationStatus.textContent = franchiseAddress.value;
        }, () => {
            franchiseLocationStatus.textContent = 'Permission denied. Submission still works without GPS.';
        });
    }

    captureFranchiseLocation();
</script>
@endpush
