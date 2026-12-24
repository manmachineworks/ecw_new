<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;

class BookingAssignmentService
{
    public function resolveStaff(?int $branchId = null): ?User
    {
        return User::query()
            ->where('role', User::ROLE_STAFF)
            ->where('is_active', true)
            ->when($branchId, fn ($query) => $query->where('branch_id', $branchId))
            ->withCount([
                'assignedBookings as open_bookings_count' => fn ($query) => $query->whereIn('status', [
                    'pending',
                    'confirmed',
                    'in_progress',
                ]),
            ])
            ->orderBy('open_bookings_count')
            ->orderBy('name')
            ->first();
    }

    public function resolveManager(?int $branchId = null): ?User
    {
        return User::query()
            ->whereIn('role', [User::ROLE_MANAGER, User::ROLE_ADMIN])
            ->where('is_active', true)
            ->when($branchId, fn ($query) => $query->where('branch_id', $branchId))
            ->withCount([
                'managedFranchiseApplications as open_leads_count' => fn ($query) => $query->whereIn('status', [
                    'new',
                    'under_review',
                    'contacted',
                ]),
            ])
            ->orderBy('open_leads_count')
            ->orderBy('name')
            ->first();
    }

    public function nextBookingNumber(): string
    {
        $count = Booking::query()->count() + 1;

        return sprintf('BK-%s-%04d', now()->format('Ymd'), $count);
    }
}
