<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StorePublicBookingRequest;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Service;
use App\Models\TimeSlot;
use App\Notifications\BookingCreatedNotification;
use App\Services\ActivityLogService;
use App\Services\BookingAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        return view('frontend.booking-form', [
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'timeSlots' => TimeSlot::query()->where('is_active', true)->orderBy('start_time')->get(),
        ]);
    }

    public function store(
        StorePublicBookingRequest $request,
        BookingAssignmentService $assignmentService,
        ActivityLogService $activityLogService,
    ): RedirectResponse {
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
                'tag' => $validated['customer_tag'] ?? 'new',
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
            'source' => 'customer',
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'location_address' => $validated['location_address'] ?? null,
            'message' => $validated['message'] ?? null,
        ]);

        $booking->load(['customer', 'service', 'assignedTo']);

        $activityLogService->log(null, $booking, 'booking.created', 'Customer booking created from the frontend.', [
            'source' => 'frontend',
        ]);

        if ($customer->email) {
            Notification::route('mail', $customer->email)->notify(new BookingCreatedNotification($booking));
        }

        if ($booking->assignedTo) {
            $booking->assignedTo->notify(new BookingCreatedNotification($booking));
        }

        if ($customer->phone) {
            SendWhatsAppMessageJob::dispatch(
                $customer->phone,
                "Your booking {$booking->booking_number} has been received for {$booking->booking_date->format('d M Y')}."
            );
        }

        return redirect()
            ->route('booking.create')
            ->with('status', 'Booking created successfully. Our team will confirm your slot shortly.');
    }
}
