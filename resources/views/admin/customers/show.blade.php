@extends('layouts.admin-panel')

@section('title', 'Customer Details')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-ref__panel h-100">
            <h1 class="h4 mb-3">{{ $customer->name }}</h1>
            <div class="d-grid gap-3">
                <div><strong>Phone:</strong> {{ $customer->phone }}</div>
                <div><strong>Email:</strong> {{ $customer->email ?: 'N/A' }}</div>
                <div><strong>Vehicle:</strong> {{ $customer->vehicle_type }} / {{ $customer->vehicle_registration }}</div>
                <div><strong>Branch:</strong> {{ $customer->branch?->name ?? 'N/A' }}</div>
                <div><strong>Tag:</strong> <span class="badge bg-light text-dark border text-uppercase">{{ $customer->tag }}</span></div>
            </div>

            <hr>

            <form method="POST" action="{{ route('admin.customers.notes.store', $customer) }}" class="d-grid gap-3">
                @csrf
                <textarea name="note" class="form-control" rows="4" placeholder="Add customer note..." required></textarea>
                <button type="submit" class="btn btn-warning rounded-pill px-4">Save Note</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-ref__panel mb-4">
            <h2 class="h5 mb-3">Customer notes</h2>
            <div class="list-group list-group-flush">
                @forelse ($customer->notes as $note)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $note->user?->name ?? 'System' }}</strong>
                            <span class="text-muted small">{{ $note->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted">{{ $note->note }}</div>
                    </div>
                @empty
                    <div class="text-muted">No notes for this customer yet.</div>
                @endforelse
            </div>
        </div>

        <div class="admin-ref__table-card">
            <div class="admin-ref__table-head">
                <h2>Booking history</h2>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Service</th>
                            <th>Assigned Staff</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customer->bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_number }}<div class="text-muted small">{{ $booking->booking_date?->format('d M Y') }}</div></td>
                                <td>{{ $booking->service?->name }}</td>
                                <td>{{ $booking->assignedTo?->name ?? 'Pending' }}</td>
                                <td class="text-capitalize">{{ str_replace('_', ' ', $booking->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="admin-ref__empty">No bookings for this customer yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
