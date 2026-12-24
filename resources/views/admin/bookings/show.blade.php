@extends('layouts.admin-panel')

@section('title', 'Booking Details')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="admin-ref__panel h-100">
            <h1 class="h4 mb-3">{{ $booking->booking_number }}</h1>
            <div class="d-grid gap-3">
                <div><strong>Customer:</strong> {{ $booking->customer?->name }} ({{ $booking->customer?->phone }})</div>
                <div><strong>Service:</strong> {{ $booking->service?->name }}</div>
                <div><strong>Branch:</strong> {{ $booking->branch?->name ?? 'Not assigned' }}</div>
                <div><strong>Assigned Staff:</strong> {{ $booking->assignedTo?->name ?? 'Auto pending' }}</div>
                <div><strong>Geo-tag:</strong> {{ $booking->location_address ?? 'Not captured' }}</div>
                <div><strong>Message:</strong> {{ $booking->message ?: 'No customer note' }}</div>
            </div>

            <hr>

            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="row g-3">
                @csrf
                @method('PATCH')
                <div class="col-md-6">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">Select branch</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected($booking->branch_id == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Service</label>
                    <select name="service_id" class="form-select">
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected($booking->service_id == $service->id)>{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time Slot</label>
                    <select name="time_slot_id" class="form-select">
                        <option value="">Select slot</option>
                        @foreach ($timeSlots as $timeSlot)
                            <option value="{{ $timeSlot->id }}" @selected($booking->time_slot_id == $timeSlot->id)>{{ \Illuminate\Support\Str::of($timeSlot->start_time)->substr(0, 5) }} - {{ \Illuminate\Support\Str::of($timeSlot->end_time)->substr(0, 5) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assigned Staff</label>
                    <select name="assigned_to_user_id" class="form-select">
                        <option value="">Select staff</option>
                        @foreach ($staffMembers as $staff)
                            <option value="{{ $staff->id }}" @selected($booking->assigned_to_user_id == $staff->id)>{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="booking_date" class="form-control" value="{{ $booking->booking_date?->format('Y-m-d') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time</label>
                    <input type="time" name="booking_time" class="form-control" value="{{ \Illuminate\Support\Str::of($booking->booking_time)->substr(0, 5) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($booking->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Amount</label>
                    <input type="number" name="amount" class="form-control" value="{{ $booking->amount }}" step="0.01">
                </div>
                <div class="col-12">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="3">{{ $booking->message }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-warning rounded-pill px-4">Update Booking</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-ref__panel mb-4">
            <h2 class="h5 mb-3">Booking notes</h2>
            <form method="POST" action="{{ route('admin.bookings.notes.store', $booking) }}" class="row g-3 mb-4">
                @csrf
                <div class="col-12">
                    <textarea name="note" class="form-control" rows="3" placeholder="Add internal note..." required></textarea>
                </div>
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" checked name="is_internal" id="is_internal">
                        <label class="form-check-label" for="is_internal">Internal note</label>
                    </div>
                    <button type="submit" class="btn btn-dark rounded-pill px-4">Save Note</button>
                </div>
            </form>

            <div class="list-group list-group-flush">
                @forelse ($booking->notes as $note)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between gap-3">
                            <strong>{{ $note->user?->name ?? 'System' }}</strong>
                            <span class="text-muted small">{{ $note->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted">{{ $note->note }}</div>
                    </div>
                @empty
                    <div class="text-muted">No booking notes yet.</div>
                @endforelse
            </div>
        </div>

        <div class="admin-ref__panel mb-4">
            <h2 class="h5 mb-3">Before / After images</h2>
            <form method="POST" action="{{ route('admin.bookings.images.store', $booking) }}" enctype="multipart/form-data" class="row g-3 mb-4">
                @csrf
                <div class="col-md-4">
                    <input type="text" name="label" class="form-control" placeholder="before / after / general" required>
                </div>
                <div class="col-md-5">
                    <input type="file" name="image" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-dark w-100 rounded-pill">Upload</button>
                </div>
            </form>

            <div class="row g-3">
                @forelse ($booking->images as $image)
                    <div class="col-md-4">
                        <div class="border rounded-4 p-2 h-100">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->label }}" class="img-fluid rounded-3 mb-2">
                            <div class="small text-uppercase text-muted">{{ $image->label }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted">No images uploaded yet.</div>
                @endforelse
            </div>
        </div>

        <div class="admin-ref__panel">
            <h2 class="h5 mb-3">Customer booking history</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Service</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($booking->customer?->bookings ?? [] as $history)
                            <tr>
                                <td>{{ $history->booking_number }}</td>
                                <td>{{ $history->service?->name }}</td>
                                <td class="text-capitalize">{{ str_replace('_', ' ', $history->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted">No history for this customer yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
