<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\Branch;
use App\Models\City;
use App\Models\FranchiseApplication;
use App\Models\User;
use App\Notifications\FranchiseStatusUpdatedNotification;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class FranchiseApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $this->applyFilters(FranchiseApplication::query()->with(['assignedManager', 'branch']), $request)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.franchise.index', [
            'applications' => $applications,
            'managers' => User::query()->whereIn('role', [User::ROLE_MANAGER, User::ROLE_ADMIN])->orderBy('name')->get(),
            'branches' => Branch::query()->orderBy('name')->get(),
            'cities' => City::query()->orderBy('name')->get(),
            'statuses' => FranchiseApplication::STATUSES,
            'filters' => $request->only(['status', 'city', 'branch_id', 'search']),
        ]);
    }

    public function show(FranchiseApplication $franchise): View
    {
        $franchise->load([
            'assignedManager',
            'branch',
            'documents',
            'notes.user',
            'communicationLogs.user',
        ]);

        return view('admin.franchise.show', [
            'application' => $franchise,
            'managers' => User::query()->whereIn('role', [User::ROLE_MANAGER, User::ROLE_ADMIN])->orderBy('name')->get(),
            'branches' => Branch::query()->orderBy('name')->get(),
            'statuses' => FranchiseApplication::STATUSES,
        ]);
    }

    public function update(
        Request $request,
        FranchiseApplication $franchise,
        ActivityLogService $activityLogService,
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', 'in:new,under_review,contacted,approved,onboarded,rejected'],
            'assigned_manager_id' => ['nullable', 'exists:users,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
        ]);

        $originalStatus = $franchise->status;
        $franchise->fill($validated);

        if ($validated['status'] === 'contacted') {
            $franchise->last_contacted_at = now();
        }

        $franchise->save();

        $activityLogService->log(auth()->user(), $franchise, 'franchise.updated', 'Franchise lead updated.', [
            'from' => $originalStatus,
            'to' => $franchise->status,
        ]);

        if ($originalStatus !== $franchise->status) {
            Notification::route('mail', $franchise->email)->notify(new FranchiseStatusUpdatedNotification($franchise));
            SendWhatsAppMessageJob::dispatch($franchise->phone, "Your franchise lead status is now {$franchise->status}.");

            $franchise->communicationLogs()->create([
                'user_id' => auth()->id(),
                'channel' => 'email',
                'direction' => 'outbound',
                'summary' => 'Franchise status updated',
                'details' => "Status changed from {$originalStatus} to {$franchise->status}.",
                'communicated_at' => now(),
            ]);
        }

        return back()->with('status', 'Franchise application updated successfully.');
    }

    public function storeNote(Request $request, FranchiseApplication $franchise, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        $franchise->notes()->create([
            'user_id' => auth()->id(),
            'note' => $validated['note'],
        ]);

        $activityLogService->log(auth()->user(), $franchise, 'franchise.note_added', 'Franchise note added.');

        return back()->with('status', 'Franchise note saved.');
    }

    public function storeDocument(Request $request, FranchiseApplication $franchise, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'document_type' => ['required', 'string', 'max:120'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $franchise->documents()->create([
            'user_id' => auth()->id(),
            'document_type' => $validated['document_type'],
            'path' => $request->file('document')->store('franchise-documents', 'public'),
            'original_name' => $request->file('document')->getClientOriginalName(),
        ]);

        $activityLogService->log(auth()->user(), $franchise, 'franchise.document_added', 'Franchise document uploaded.');

        return back()->with('status', 'Franchise document uploaded.');
    }

    public function storeCommunication(Request $request, FranchiseApplication $franchise, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'channel' => ['required', 'string', 'max:50'],
            'direction' => ['required', 'in:inbound,outbound'],
            'summary' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        $franchise->communicationLogs()->create([
            'user_id' => auth()->id(),
            'channel' => $validated['channel'],
            'direction' => $validated['direction'],
            'summary' => $validated['summary'],
            'details' => $validated['details'] ?? null,
            'communicated_at' => now(),
        ]);

        $activityLogService->log(auth()->user(), $franchise, 'franchise.communication_added', 'Communication log entry added.');

        return back()->with('status', 'Communication log saved.');
    }

    public function export(Request $request)
    {
        $applications = $this->applyFilters(FranchiseApplication::query(), $request)->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="franchise-leads.csv"',
        ];

        $callback = static function () use ($applications): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Name', 'Phone', 'Email', 'City', 'State', 'Investment', 'Shop Size', 'Status', 'Lead Score']);

            foreach ($applications as $application) {
                fputcsv($stream, [
                    $application->name,
                    $application->phone,
                    $application->email,
                    $application->city,
                    $application->state,
                    $application->investment_range,
                    $application->shop_size,
                    $application->status,
                    $application->lead_score,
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
            ->when($request->filled('city'), fn ($builder) => $builder->where('city', $request->string('city')))
            ->when($request->filled('search'), function ($builder) use ($request) {
                $search = $request->string('search');
                $builder->where(function ($nested) use ($search) {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            });
    }
}
