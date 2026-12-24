@extends('layouts.admin')

@section('title', 'My Dashboard')

@section('content')
<div class="admin-card p-4 p-lg-5">
    <h1 class="admin-page-title">My Dashboard</h1>
    <p class="admin-page-copy">Review your recent bookings and franchise enquiries from one customer portal.</p>

    <div class="row g-4 mt-2">
        <div class="col-lg-7">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Branch</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_number }}<div class="text-muted small">{{ $booking->booking_date?->format('d M Y') }} at {{ $booking->booking_time }}</div></td>
                                <td>{{ $booking->service?->name }}</td>
                                <td class="text-capitalize">{{ str_replace('_', ' ', $booking->status) }}</td>
                                <td>{{ $booking->branch?->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted">No bookings found for this account yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="border rounded-4 p-4 h-100">
                <h2 class="h5 mb-3">Franchise applications</h2>
                <div class="list-group list-group-flush">
                    @forelse ($franchiseApplications as $application)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $application->city }}</strong>
                                <span class="badge bg-info text-dark text-capitalize">{{ str_replace('_', ' ', $application->status) }}</span>
                            </div>
                            <div class="text-muted small">{{ $application->investment_range }} | Score {{ $application->lead_score }}/100</div>
                        </div>
                    @empty
                        <div class="text-muted">No franchise applications linked to this account.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
