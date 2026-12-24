<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StorePublicBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Service;
use App\Services\BookingAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookingController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $bookings = Booking::query()
            ->with(['customer', 'service', 'branch', 'assignedTo'])
            ->withCount(['notes', 'images'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('branch_id'), fn ($query) => $query->where('branch_id', $request->integer('branch_id')))
            ->latest()
            ->paginate(15);

        return BookingResource::collection($bookings);
    }

    public function store(StorePublicBookingRequest $request, BookingAssignmentService $assignmentService): BookingResource
    {
        $validated = $request->validated();
        $branchId = $validated['branch_id'] ?? Branch::query()->where('is_active', true)->value('id');
        $service = Service::query()->findOrFail($validated['service_id']);

        $customer = Customer::query()->updateOrCreate(
            ['phone' => $validated['phone']],
            [
                'branch_id' => $branchId,
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'vehicle_type' => $validated['vehicle_type'],
                'vehicle_registration' => $validated['vehicle_registration'] ?? null,
            ],
        );

        $booking = Booking::query()->create([
            'branch_id' => $branchId,
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'time_slot_id' => $validated['time_slot_id'] ?? null,
            'assigned_to_user_id' => $assignmentService->resolveStaff($branchId)?->id,
            'booking_number' => $assignmentService->nextBookingNumber(),
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_registration' => $validated['vehicle_registration'] ?? null,
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'amount' => $service->price,
            'status' => 'pending',
            'source' => 'api',
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'location_address' => $validated['location_address'] ?? null,
            'message' => $validated['message'] ?? null,
        ]);

        return new BookingResource($booking->load(['customer', 'service', 'branch', 'assignedTo']));
    }

    public function show(Booking $booking): BookingResource
    {
        return new BookingResource($booking->load(['customer', 'service', 'branch', 'assignedTo'])->loadCount(['notes', 'images']));
    }
}
