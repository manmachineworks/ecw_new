@extends('layouts.admin-panel')

@section('title', 'Franchise CRM')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-12">
        <div class="admin-ref__panel">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="mb-2">Franchise CRM</h1>
                    <p class="mb-0 text-muted">Review applications, assign managers, track lead score, and export lead data.</p>
                </div>
                <a href="{{ route('admin.franchise.export', request()->query()) }}" class="btn btn-outline-dark rounded-pill px-4">Export Leads</a>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-ref__panel">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Name, phone, email" value="{{ $filters['search'] ?? '' }}">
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
                    <input type="text" name="city" class="form-control" placeholder="City" value="{{ $filters['city'] ?? '' }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-dark rounded-pill px-4">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-ref__table-card">
            <div class="admin-ref__table-head">
                <h2>Franchise applications</h2>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>City / State</th>
                            <th>Investment</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th>Score</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $application->name }}</div>
                                    <div class="text-muted small">{{ $application->phone }} | {{ $application->email }}</div>
                                </td>
                                <td>{{ $application->city }} / {{ $application->state }}</td>
                                <td>{{ $application->investment_range }}</td>
                                <td>{{ $application->assignedManager?->name ?? 'Unassigned' }}</td>
                                <td><span class="badge bg-info text-dark text-capitalize">{{ str_replace('_', ' ', $application->status) }}</span></td>
                                <td>{{ $application->lead_score }}/100</td>
                                <td><a href="{{ route('admin.franchise.show', $application) }}" class="btn btn-sm btn-outline-dark rounded-pill">Open</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="admin-ref__empty">No franchise applications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $applications->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
