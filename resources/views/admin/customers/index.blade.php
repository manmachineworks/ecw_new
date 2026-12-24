@extends('layouts.admin-panel')

@section('title', 'Customers')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-12">
        <div class="admin-ref__panel">
            <h1 class="mb-2">Customer CRM</h1>
            <p class="mb-0 text-muted">Track customer profiles, tags, and complete booking history from one place.</p>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-ref__panel">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Name, phone, email" value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-4">
                    <select name="tag" class="form-select">
                        <option value="">All tags</option>
                        @foreach ($tags as $tag)
                            <option value="{{ $tag }}" @selected(($filters['tag'] ?? '') === $tag)>{{ ucfirst($tag) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="branch_id" class="form-select">
                        <option value="">All branches</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(($filters['branch_id'] ?? '') == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-dark rounded-pill px-4">Filter Customers</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-ref__table-card">
            <div class="admin-ref__table-head">
                <h2>Customer list</h2>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Tag</th>
                            <th>Branch</th>
                            <th>Bookings</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $customer->name }}</div>
                                    <div class="text-muted small">{{ $customer->phone }} | {{ $customer->email }}</div>
                                </td>
                                <td>{{ $customer->vehicle_type }}<div class="text-muted small">{{ $customer->vehicle_registration }}</div></td>
                                <td><span class="badge bg-light text-dark border text-uppercase">{{ $customer->tag }}</span></td>
                                <td>{{ $customer->branch?->name }}</td>
                                <td>{{ $customer->bookings_count }}</td>
                                <td><a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-dark rounded-pill">Open</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="admin-ref__empty">No customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $customers->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
