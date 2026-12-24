<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreFranchiseApplicationRequest;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\City;
use App\Models\FranchiseApplication;
use App\Notifications\FranchiseStatusUpdatedNotification;
use App\Services\ActivityLogService;
use App\Services\BookingAssignmentService;
use App\Services\LeadScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class FranchiseApplicationController extends Controller
{
    public function create(): View
    {
        return view('frontend.franchise-form', [
            'cities' => City::query()->where('is_active', true)->orderBy('name')->get(),
            'investmentRanges' => FranchiseApplication::INVESTMENT_RANGES,
        ]);
    }

    public function store(
        StoreFranchiseApplicationRequest $request,
        LeadScoringService $leadScoringService,
        BookingAssignmentService $assignmentService,
        ActivityLogService $activityLogService,
    ): RedirectResponse {
        $validated = $request->validated();

        $application = FranchiseApplication::query()->create([
            'assigned_manager_id' => $assignmentService->resolveManager()?->id,
            'city_id' => $validated['city_id'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'investment_range' => $validated['investment_range'] ?? 'Not provided',
            'shop_size' => $validated['shop_size'],
            'status' => 'new',
            'lead_score' => $leadScoringService->score($validated),
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'location_address' => $validated['location_address'] ?? null,
            'message' => $validated['message'] ?? null,
            'submitted_at' => now(),
        ]);

        foreach ($request->file('documents', []) as $document) {
            $application->documents()->create([
                'document_type' => 'supporting_document',
                'path' => $document->store('franchise-documents', 'public'),
                'original_name' => $document->getClientOriginalName(),
            ]);
        }

        $activityLogService->log(null, $application, 'franchise.created', 'Franchise application submitted from the frontend.', [
            'source' => 'frontend',
            'lead_score' => $application->lead_score,
        ]);

        Notification::route('mail', $application->email)->notify(new FranchiseStatusUpdatedNotification($application));

        SendWhatsAppMessageJob::dispatch(
            $application->phone,
            "Your franchise application has been received. Lead score: {$application->lead_score}/100."
        );

        return redirect()
            ->route('franchise.create')
            ->with('status', 'Franchise application submitted. Our expansion team will contact you soon.');
    }
}
