<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\City;
use App\Models\Service;
use App\Models\TimeSlot;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'services' => Service::query()->orderBy('name')->get(),
            'timeSlots' => TimeSlot::query()->orderBy('start_time')->get(),
            'cities' => City::query()->orderBy('name')->get(),
            'branches' => Branch::query()->orderBy('name')->get(),
        ]);
    }

    public function storeService(Request $request, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['nullable', 'exists:services,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:15'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service = Service::query()->updateOrCreate(
            ['id' => $validated['service_id'] ?? null],
            [
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'duration_minutes' => $validated['duration_minutes'],
                'is_active' => $request->boolean('is_active', true),
            ],
        );

        $activityLogService->log(auth()->user(), $service, 'settings.service_saved', 'Service configuration saved.');

        return back()->with('status', 'Service saved successfully.');
    }

    public function storeTimeSlot(Request $request, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'time_slot_id' => ['nullable', 'exists:time_slots,id'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'capacity' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $timeSlot = TimeSlot::query()->updateOrCreate(
            ['id' => $validated['time_slot_id'] ?? null],
            [
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'capacity' => $validated['capacity'],
                'is_active' => $request->boolean('is_active', true),
            ],
        );

        $activityLogService->log(auth()->user(), $timeSlot, 'settings.time_slot_saved', 'Time slot saved.');

        return back()->with('status', 'Time slot saved successfully.');
    }

    public function storeCity(Request $request, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'city_id' => ['nullable', 'exists:cities,id'],
            'name' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $city = City::query()->updateOrCreate(
            ['id' => $validated['city_id'] ?? null],
            [
                'name' => $validated['name'],
                'state' => $validated['state'],
                'region' => $validated['region'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ],
        );

        $activityLogService->log(auth()->user(), $city, 'settings.city_saved', 'City/region saved.');

        return back()->with('status', 'City saved successfully.');
    }

    public function storeBranch(Request $request, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'branch_id' => ['nullable', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $branch = Branch::query()->updateOrCreate(
            ['id' => $validated['branch_id'] ?? null],
            [
                'name' => $validated['name'],
                'code' => Str::upper($validated['code']),
                'city' => $validated['city'],
                'state' => $validated['state'],
                'region' => $validated['region'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ],
        );

        $activityLogService->log(auth()->user(), $branch, 'settings.branch_saved', 'Branch saved.');

        return back()->with('status', 'Branch saved successfully.');
    }
}
