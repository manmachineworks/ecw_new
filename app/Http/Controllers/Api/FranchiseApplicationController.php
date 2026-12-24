<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreFranchiseApplicationRequest;
use App\Http\Resources\FranchiseApplicationResource;
use App\Models\FranchiseApplication;
use App\Services\BookingAssignmentService;
use App\Services\LeadScoringService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FranchiseApplicationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $applications = FranchiseApplication::query()
            ->with(['assignedManager', 'branch'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(15);

        return FranchiseApplicationResource::collection($applications);
    }

    public function store(
        StoreFranchiseApplicationRequest $request,
        LeadScoringService $leadScoringService,
        BookingAssignmentService $assignmentService,
    ): FranchiseApplicationResource {
        $validated = $request->validated();

        $application = FranchiseApplication::query()->create([
            'assigned_manager_id' => $assignmentService->resolveManager()?->id,
            'city_id' => $validated['city_id'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'investment_range' => $validated['investment_range'],
            'shop_size' => $validated['shop_size'],
            'status' => 'new',
            'lead_score' => $leadScoringService->score($validated),
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'location_address' => $validated['location_address'] ?? null,
            'message' => $validated['message'] ?? null,
            'submitted_at' => now(),
        ]);

        return new FranchiseApplicationResource($application->load(['assignedManager', 'branch']));
    }

    public function show(FranchiseApplication $franchise_application): FranchiseApplicationResource
    {
        return new FranchiseApplicationResource($franchise_application->load(['assignedManager', 'branch']));
    }
}
