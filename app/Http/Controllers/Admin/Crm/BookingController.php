<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminBookingRequest;
use App\Http\Requests\Admin\UpdateBookingRequest;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Service;
use App\Models\TimeSlot;
use App\Models\User;
use App\Notifications\BookingCreatedNotification;
use App\Notifications\BookingStatusUpdatedNotification;
use App\Services\ActivityLogService;
use App\Services\BookingAssignmentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $this->applyFilters(Booking::query()->with(['customer', 'service', 'assignedTo', 'branch']), $request)
            ->latest('booking_date')
            ->latest('booking_time')
            ->paginate(12)
            ->withQueryString();

        $calendarBookings = Booking::query()
            ->selectRaw('booking_date, COUNT(*) as total')
            ->whereBetween('booking_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->groupBy('booking_date')
            ->pluck('total', 'booking_date');

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'calendarBookings' => $calendarBookings,
            'branches' => Branch::query()->orderBy('name')->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'timeSlots' => TimeSlot::query()->where('is_active', true)->orderBy('start_time')->get(),
            'staffMembers' => User::query()->where('role', User::ROLE_STAFF)->orderBy('name')->get(),
            'statuses' => Booking::STATUSES,
            'filters' => $request->only(['status', 'branch_id', 'booking_date', 'search']),
        ]);
    }

    public function store(
        StoreAdminBookingRequest $request,
        BookingAssignmentService $assignmentService,
        ActivityLogService $activityLogService,
    ): RedirectResponse {
        $validated = $request->validated();
        $branchId = $validated['branch_id'] ?? auth()->user()?->branch_id;
        $service = Service::query()->findOrFail($validated['service_id']);

        $customer = Customer::query()->updateOrCreate(
            ['phone' => $validated['phone']],
            [
                'branch_id' => $branchId,
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'vehicle_type' => $validated['vehicle_type'],
                'vehicle_registration' => $validated['vehicle_registration'] ?? null,
                'tag' => $validated['customer_tag'] ?? 'regular',
            ],
        );

        $status = $validated['status'] ?? 'confirmed';

        $booking = Booking::query()->create([
            'branch_id' => $branchId,
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'time_slot_id' => $validated['time_slot_id'] ?? null,
            'assigned_to_user_id' => $validated['assigned_to_user_id'] ?? $assignmentService->resolveStaff($branchId)?->id,
            'created_by_user_id' => auth()->id(),
            'source' => 'admin',
            'booking_number' => $assignmentService->nextBookingNumber(),
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_registration' => $validated['vehicle_registration'] ?? null,
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'amount' => $validated['amount'] ?? $service->price,
            'status' => $status,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'location_address' => $validated['location_address'] ?? null,
            'message' => $validated['message'] ?? null,
            'confirmed_at' => in_array($status, ['confirmed', 'in_progress', 'completed'], true) ? now() : null,
        ]);

        $booking->load(['customer', 'service', 'assignedTo']);

        $activityLogService->log(auth()->user(), $booking, 'booking.created', 'Booking created from admin CRM.');

        if ($customer->email) {
            Notification::route('mail', $customer->email)->notify(new BookingCreatedNotification($booking));
        }

        if ($booking->assignedTo) {
            $booking->assignedTo->notify(new BookingCreatedNotification($booking));
        }

        return back()->with('status', 'Booking created successfully.');
    }

    public function show(Booking $booking): View
    {
        $booking->load([
            'branch',
            'customer.bookings.service',
            'service',
            'timeSlot',
            'assignedTo',
            'notes.user',
            'images.user',
            'tasks.assignedTo',
        ]);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'staffMembers' => User::query()->where('role', User::ROLE_STAFF)->orderBy('name')->get(),
            'branches' => Branch::query()->orderBy('name')->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'timeSlots' => TimeSlot::query()->where('is_active', true)->orderBy('start_time')->get(),
            'statuses' => Booking::STATUSES,
        ]);
    }

    public function update(
        UpdateBookingRequest $request,
        Booking $booking,
        ActivityLogService $activityLogService,
    ): RedirectResponse {
        $validated = $request->validated();
        $originalStatus = $booking->status;

        $booking->fill($validated);

        if ($validated['status'] !== $originalStatus && $validated['status'] === 'confirmed') {
            $booking->confirmed_at = now();
        }

        if ($validated['status'] !== $originalStatus && $validated['status'] === 'completed') {
            $booking->completed_at = now();
        }

        $booking->save();
        $booking->load(['customer', 'service']);

        $activityLogService->log(auth()->user(), $booking, 'booking.updated', 'Booking status or assignment updated.', [
            'from' => $originalStatus,
            'to' => $booking->status,
        ]);

        if ($booking->customer?->email && $originalStatus !== $booking->status) {
            Notification::route('mail', $booking->customer->email)->notify(new BookingStatusUpdatedNotification($booking));
        }

        if ($booking->customer?->phone && $originalStatus !== $booking->status) {
            SendWhatsAppMessageJob::dispatch(
                $booking->customer->phone,
                "Booking {$booking->booking_number} is now {$booking->status}."
            );
        }

        return back()->with('status', 'Booking updated successfully.');
    }

    public function storeNote(Request $request, Booking $booking, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        $booking->notes()->create([
            'user_id' => auth()->id(),
            'note' => $validated['note'],
            'is_internal' => $request->boolean('is_internal', true),
        ]);

        $activityLogService->log(auth()->user(), $booking, 'booking.note_added', 'Internal note added to booking.');

        return back()->with('status', 'Booking note saved.');
    }

    public function storeImage(Request $request, Booking $booking, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $booking->images()->create([
            'user_id' => auth()->id(),
            'label' => $validated['label'],
            'path' => $request->file('image')->store('booking-images', 'public'),
        ]);

        $activityLogService->log(auth()->user(), $booking, 'booking.image_added', 'Service image uploaded for booking.');

        return back()->with('status', 'Booking image uploaded.');
    }

    public function export(Request $request)
    {
        $bookings = $this->applyFilters(Booking::query()->with(['customer', 'service', 'branch']), $request)->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="bookings-export.csv"',
        ];

        $callback = static function () use ($bookings): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Booking No', 'Customer', 'Phone', 'Service', 'Branch', 'Date', 'Time', 'Status', 'Amount']);

            foreach ($bookings as $booking) {
                fputcsv($stream, [
                    $booking->booking_number,
                    $booking->customer?->name,
                    $booking->customer?->phone,
                    $booking->service?->name,
                    $booking->branch?->name,
                    $booking->booking_date?->format('Y-m-d'),
                    $booking->booking_time,
                    $booking->status,
                    $booking->amount,
                ]);
            }

            fclose($stream);
        };

        return Response::stream($callback, 200, $headers);
    }

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        return $query
            ->when($request->filled('status'), fn ($builder) => $builder->where('status', $request->string('status')))
            ->when($request->filled('branch_id'), fn ($builder) => $builder->where('branch_id', $request->integer('branch_id')))
            ->when($request->filled('booking_date'), fn ($builder) => $builder->whereDate('booking_date', $request->string('booking_date')))
            ->when($request->filled('search'), function ($builder) use ($request) {
                $search = $request->string('search');
                $builder->where(function ($nested) use ($search) {
                    $nested->where('booking_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($customer) => $customer
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%"));
                });
            });
    }
}
