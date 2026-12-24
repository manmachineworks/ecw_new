@extends('layouts.admin-panel')

@section('title', 'Bookings')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-12">
        <div class="admin-ref__panel">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="mb-2">Booking management</h1>
                    <p class="mb-0 text-muted">Create, filter, export, and monitor time-slot allocations from one screen.</p>
                </div>
                <a href="{{ route('admin.bookings.export', request()->query()) }}" class="btn btn-outline-dark rounded-pill px-4">Export CSV</a>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="admin-ref__panel h-100">
            <h2 class="h5 mb-3">Create booking</h2>
            <form method="POST" action="{{ route('admin.bookings.store') }}" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">Select branch</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Vehicle Type</label>
                    <input type="text" name="vehicle_type" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Service</label>
                    <select name="service_id" class="form-select" required>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time Slot</label>
                    <select name="time_slot_id" class="form-select">
                        <option value="">Select slot</option>
                        @foreach ($timeSlots as $timeSlot)
                            <option value="{{ $timeSlot->id }}">{{ \Illuminate\Support\Str::of($timeSlot->start_time)->substr(0, 5) }} - {{ \Illuminate\Support\Str::of($timeSlot->end_time)->substr(0, 5) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Booking Date</label>
                    <input type="date" name="booking_date" class="form-control" min="{{ now()->toDateString() }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Booking Time</label>
                    <input type="time" name="booking_time" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assign Staff</label>
                    <select name="assigned_to_user_id" class="form-select">
                        <option value="">Auto assign</option>
                        @foreach ($staffMembers as $staffMember)
                            <option value="{{ $staffMember->id }}">{{ $staffMember->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}">{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-warning rounded-pill px-4">Create Booking</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="admin-ref__panel mb-4">
            <h2 class="h5 mb-3">Quick filters</h2>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Booking / customer" value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="branch_id" class="form-select">
                        <option value="">All branches</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(($filters['branch_id'] ?? '') == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="booking_date" class="form-control" value="{{ $filters['booking_date'] ?? '' }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-dark rounded-pill px-4">Apply Filters</button>
                </div>
            </form>
        </div>

        <div class="admin-ref__table-card mb-4">
            <div class="admin-ref__table-head">
                <h2>This month calendar load</h2>
            </div>
            <div class="admin-ref__table-wrap">
                <div class="row g-3">
                    @foreach (range(1, now()->daysInMonth) as $day)
                        @php($date = now()->startOfMonth()->setDay($day)->toDateString())
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="border rounded-4 p-3 bg-white h-100">
                                <div class="small text-muted">{{ now()->startOfMonth()->setDay($day)->format('d M') }}</div>
                                <div class="fs-4 fw-bold">{{ $calendarBookings[$date] ?? 0 }}</div>
                                <div class="small text-muted">Bookings</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="admin-ref__table-card">
            <div class="admin-ref__table-head">
                <h2>Bookings list</h2>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Staff</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $booking->booking_number }}</div>
                                    <div class="text-muted small">{{ $booking->booking_date?->format('d M Y') }} at {{ $booking->booking_time }}</div>
                                </td>
                                <td>
                                    {{ $booking->customer?->name }}
                                    <div class="text-muted small">{{ $booking->customer?->phone }}</div>
                                </td>
                                <td>{{ $booking->service?->name }}</td>
                                <td>{{ $booking->assignedTo?->name ?? 'Auto-pending' }}</td>
                                <td><span class="badge bg-warning text-dark text-capitalize">{{ str_replace('_', ' ', $booking->status) }}</span></td>
                                <td><a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-dark rounded-pill">Open</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="admin-ref__empty">No bookings match your current filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
