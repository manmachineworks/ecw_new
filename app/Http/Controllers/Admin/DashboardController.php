<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\FranchiseApplication;
use App\Models\Task;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $monthlyBookings = Booking::query()
            ->selectRaw('MIN(booking_date) as sort_date, DATE_FORMAT(booking_date, "%b") as label, COUNT(*) as total, COALESCE(SUM(amount), 0) as revenue')
            ->where('booking_date', '>=', now()->startOfYear())
            ->groupBy('label')
            ->orderBy('sort_date')
            ->get();

        $totalApplications = FranchiseApplication::query()->count();
        $approvedApplications = FranchiseApplication::query()->whereIn('status', ['approved', 'onboarded'])->count();

        return view('admin.dashboard', [
            'stats' => [
                'total_bookings' => Booking::query()->count(),
                'today_bookings' => Booking::query()->whereDate('booking_date', today())->count(),
                'revenue' => Booking::query()->where('status', 'completed')->sum('amount'),
                'franchise_applications' => $totalApplications,
                'pending_requests' => Booking::query()->where('status', 'pending')->count()
                    + FranchiseApplication::query()->whereIn('status', ['new', 'under_review'])->count(),
                'conversion_rate' => $totalApplications > 0 ? round(($approvedApplications / $totalApplications) * 100, 1) : 0,
            ],
            'chartData' => [
                'labels' => $monthlyBookings->pluck('label')->values(),
                'bookings' => $monthlyBookings->pluck('total')->values(),
                'revenue' => $monthlyBookings->pluck('revenue')->values(),
            ],
            'recentBookings' => Booking::query()->with(['customer', 'service', 'branch'])->latest()->take(6)->get(),
            'recentFranchiseApplications' => FranchiseApplication::query()->with(['assignedManager'])->latest()->take(6)->get(),
            'staffPerformance' => User::query()
                ->where('role', User::ROLE_STAFF)
                ->withCount([
                    'assignedBookings as completed_bookings_count' => fn ($query) => $query->where('status', 'completed'),
                    'assignedTasks as completed_tasks_count' => fn ($query) => $query->where('status', 'completed'),
                ])
                ->orderByDesc('completed_bookings_count')
                ->take(5)
                ->get(),
            'taskStats' => Task::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }
}
