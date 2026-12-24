@extends('layouts.admin-panel')

@section('title', 'Settings')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-12">
        <div class="admin-ref__panel">
            <h1 class="mb-2">Settings module</h1>
            <p class="mb-0 text-muted">Manage services, time slots, operational cities, and branch rollouts for the SaaS CRM.</p>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-ref__panel h-100">
            <h2 class="h5 mb-3">Services</h2>
            <form method="POST" action="{{ route('admin.settings.services.store') }}" class="row g-3 mb-4">
                @csrf
                <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Service name" required></div>
                <div class="col-md-3"><input type="number" name="price" class="form-control" placeholder="Price" required></div>
                <div class="col-md-3"><input type="number" name="duration_minutes" class="form-control" placeholder="Minutes" required></div>
                <div class="col-12"><textarea name="description" class="form-control" rows="2" placeholder="Description"></textarea></div>
                <div class="col-12"><button type="submit" class="btn btn-warning rounded-pill px-4">Save Service</button></div>
            </form>
            <ul class="list-group">
                @foreach ($services as $service)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $service->name }} <small class="text-muted">Rs. {{ number_format($service->price, 0) }} / {{ $service->duration_minutes }}m</small></span>
                        <span class="badge {{ $service->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-ref__panel h-100">
            <h2 class="h5 mb-3">Time slots</h2>
            <form method="POST" action="{{ route('admin.settings.time-slots.store') }}" class="row g-3 mb-4">
                @csrf
                <div class="col-md-4"><input type="time" name="start_time" class="form-control" required></div>
                <div class="col-md-4"><input type="time" name="end_time" class="form-control" required></div>
                <div class="col-md-4"><input type="number" name="capacity" class="form-control" placeholder="Capacity" required></div>
                <div class="col-12"><button type="submit" class="btn btn-warning rounded-pill px-4">Save Slot</button></div>
            </form>
            <ul class="list-group">
                @foreach ($timeSlots as $timeSlot)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ \Illuminate\Support\Str::of($timeSlot->start_time)->substr(0, 5) }} - {{ \Illuminate\Support\Str::of($timeSlot->end_time)->substr(0, 5) }}</span>
                        <span class="badge bg-dark">Capacity {{ $timeSlot->capacity }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-ref__panel h-100">
            <h2 class="h5 mb-3">Cities & regions</h2>
            <form method="POST" action="{{ route('admin.settings.cities.store') }}" class="row g-3 mb-4">
                @csrf
                <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="City" required></div>
                <div class="col-md-4"><input type="text" name="state" class="form-control" placeholder="State" required></div>
                <div class="col-md-4"><input type="text" name="region" class="form-control" placeholder="Region"></div>
                <div class="col-12"><button type="submit" class="btn btn-warning rounded-pill px-4">Save City</button></div>
            </form>
            <ul class="list-group">
                @foreach ($cities as $city)
                    <li class="list-group-item">{{ $city->name }} / {{ $city->state }} <small class="text-muted">{{ $city->region }}</small></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-ref__panel h-100">
            <h2 class="h5 mb-3">Branches</h2>
            <form method="POST" action="{{ route('admin.settings.branches.store') }}" class="row g-3 mb-4">
                @csrf
                <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Branch name" required></div>
                <div class="col-md-6"><input type="text" name="code" class="form-control" placeholder="Code" required></div>
                <div class="col-md-4"><input type="text" name="city" class="form-control" placeholder="City" required></div>
                <div class="col-md-4"><input type="text" name="state" class="form-control" placeholder="State" required></div>
                <div class="col-md-4"><input type="text" name="region" class="form-control" placeholder="Region"></div>
                <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Phone"></div>
                <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email"></div>
                <div class="col-12"><input type="text" name="address" class="form-control" placeholder="Address"></div>
                <div class="col-12"><button type="submit" class="btn btn-warning rounded-pill px-4">Save Branch</button></div>
            </form>
            <ul class="list-group">
                @foreach ($branches as $branch)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $branch->name }} <small class="text-muted">{{ $branch->city }} / {{ $branch->state }}</small></span>
                        <span class="badge {{ $branch->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $branch->code }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
