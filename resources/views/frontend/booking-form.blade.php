@extends('layouts.main')

@section('title', 'Book Car Wash Service')

@push('css')
<style>
    .crm-hero {
        padding: 120px 0 80px;
        background: linear-gradient(135deg, rgba(17, 17, 17, 0.92), rgba(17, 17, 17, 0.78)),
            url('{{ asset('assets/images/resources/main-slider-img-1.jpg') }}') center/cover;
    }

    .crm-shell {
        margin-top: -40px;
        padding-bottom: 90px;
    }

    .crm-card {
        border: 0;
        border-radius: 24px;
        box-shadow: 0 24px 55px rgba(19, 16, 11, 0.10);
        overflow: hidden;
    }

    .crm-card__aside {
        background: linear-gradient(180deg, #111111 0%, #2b2418 100%);
        color: #fff;
        padding: 42px;
        height: 100%;
    }

    .crm-card__aside h3 {
        color: #fff;
        margin-bottom: 18px;
    }

    .crm-card__aside ul {
        padding-left: 18px;
        margin: 0;
    }

    .crm-card__aside li + li {
        margin-top: 12px;
    }

    .crm-meta {
        display: grid;
        gap: 18px;
    }
</style>
@endpush

@section('content')
<section class="crm-hero">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3">Real-Time Booking CRM</span>
                <h1 class="text-white display-5 fw-bold">Book your next car wash or detailing slot.</h1>
                <p class="text-white-50 fs-5 mb-0">Choose a branch, service, and time slot. Your location is captured automatically to help the operations team route the booking faster.</p>
            </div>
        </div>
    </div>
</section>

<section class="crm-shell">
    <div class="container">
        @if (session('status'))
            <div class="alert alert-success rounded-4 shadow-sm border-0">
                {{ session('status') }}
            </div>
        @endif

        <div class="card crm-card">
            <div class="row g-0">
                <div class="col-lg-4">
                    <div class="crm-card__aside">
                        <h3>What happens next</h3>
                        <ul>
                            <li>Your request enters the booking CRM instantly.</li>
                            <li>The system auto-assigns the least busy available staff member.</li>
                            <li>Email and WhatsApp-ready notifications are triggered for confirmation.</li>
                        </ul>

                        <div class="crm-meta mt-5">
                            <div>
                                <div class="text-uppercase small text-warning fw-bold">Available services</div>
                                <div class="text-white-50">Wash, detailing, ceramic coating, PPF protection</div>
                            </div>
                            <div>
                                <div class="text-uppercase small text-warning fw-bold">Geo-tagging</div>
                                <div class="text-white-50">Used for booking verification and branch dispatching.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card-body p-4 p-lg-5">
                        <h2 class="fw-bold mb-2">Booking form</h2>
                        <p class="text-muted mb-4">Fields marked required are mandatory for slot confirmation.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('booking.store') }}" class="row g-4" id="booking-form">
                            @csrf

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Branch</label>
                                <select name="branch_id" class="form-select form-select-lg rounded-3">
                                    <option value="">Auto assign nearest active branch</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }} - {{ $branch->city }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Service</label>
                                <select name="service_id" class="form-select form-select-lg rounded-3" required>
                                    <option value="">Select service</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->name }} (Rs. {{ number_format($service->price, 0) }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Name</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3" value="{{ old('name') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="text" name="phone" class="form-control form-control-lg rounded-3" value="{{ old('phone') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control form-control-lg rounded-3" value="{{ old('email') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Vehicle Type</label>
                                <select name="vehicle_type" class="form-select form-select-lg rounded-3" required>
                                    <option value="">Select vehicle</option>
                                    @foreach (['Hatchback', 'Sedan', 'SUV', 'Luxury', 'Bike'] as $vehicleType)
                                        <option value="{{ $vehicleType }}" @selected(old('vehicle_type') === $vehicleType)>{{ $vehicleType }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Vehicle Registration</label>
                                <input type="text" name="vehicle_registration" class="form-control form-control-lg rounded-3" value="{{ old('vehicle_registration') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Time Slot</label>
                                <select name="time_slot_id" class="form-select form-select-lg rounded-3">
                                    <option value="">Select time slot</option>
                                    @foreach ($timeSlots as $timeSlot)
                                        <option value="{{ $timeSlot->id }}" @selected(old('time_slot_id') == $timeSlot->id)>{{ \Illuminate\Support\Str::of($timeSlot->start_time)->substr(0, 5) }} - {{ \Illuminate\Support\Str::of($timeSlot->end_time)->substr(0, 5) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Booking Date</label>
                                <input type="date" name="booking_date" class="form-control form-control-lg rounded-3" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Booking Time</label>
                                <input type="time" name="booking_time" class="form-control form-control-lg rounded-3" value="{{ old('booking_time') }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea name="message" rows="4" class="form-control rounded-3">{{ old('message') }}</textarea>
                            </div>

                            <input type="hidden" name="latitude" id="booking-latitude" value="{{ old('latitude') }}">
                            <input type="hidden" name="longitude" id="booking-longitude" value="{{ old('longitude') }}">
                            <input type="hidden" name="location_address" id="booking-address" value="{{ old('location_address') }}">

                            <div class="col-12">
                                <div class="alert alert-light border rounded-4 d-flex flex-column flex-md-row justify-content-between gap-2 mb-0">
                                    <span><strong>Geo capture:</strong> <span id="booking-location-status">Waiting for browser permission...</span></span>
                                    <button type="button" class="btn btn-outline-dark btn-sm rounded-pill" id="booking-location-refresh">Refresh location</button>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-warning btn-lg px-5 rounded-pill fw-semibold ecw-btn"><span class="ecw-btn__label">Submit Booking</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></button>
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
    const bookingLocationStatus = document.getElementById('booking-location-status');
    const bookingLatitude = document.getElementById('booking-latitude');
    const bookingLongitude = document.getElementById('booking-longitude');
    const bookingAddress = document.getElementById('booking-address');
    const bookingRefreshButton = document.getElementById('booking-location-refresh');

    async function resolveBookingAddress(latitude, longitude) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latitude}&lon=${longitude}`);
            const data = await response.json();
            bookingAddress.value = data.display_name || `${latitude}, ${longitude}`;
            bookingLocationStatus.textContent = bookingAddress.value;
        } catch (error) {
            bookingAddress.value = `${latitude}, ${longitude}`;
            bookingLocationStatus.textContent = bookingAddress.value;
        }
    }

    function captureBookingLocation() {
        if (! navigator.geolocation) {
            bookingLocationStatus.textContent = 'Geolocation is not supported on this device.';
            return;
        }

        bookingLocationStatus.textContent = 'Capturing current location...';

        navigator.geolocation.getCurrentPosition(async (position) => {
            const { latitude, longitude } = position.coords;
            bookingLatitude.value = latitude;
            bookingLongitude.value = longitude;
            await resolveBookingAddress(latitude, longitude);
        }, () => {
            bookingLocationStatus.textContent = 'Location permission denied. You can still submit the form.';
        }, {
            enableHighAccuracy: true,
            timeout: 8000,
        });
    }

    bookingRefreshButton?.addEventListener('click', captureBookingLocation);
    captureBookingLocation();
</script>
@endpush
