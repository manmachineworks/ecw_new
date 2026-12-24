<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Customer;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->with('branch')
            ->withCount('bookings')
            ->when($request->filled('tag'), fn ($query) => $query->where('tag', $request->string('tag')))
            ->when($request->filled('branch_id'), fn ($query) => $query->where('branch_id', $request->integer('branch_id')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($nested) use ($search) {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'branches' => Branch::query()->orderBy('name')->get(),
            'tags' => Customer::TAGS,
            'filters' => $request->only(['search', 'tag', 'branch_id']),
        ]);
    }

    public function show(Customer $customer): View
    {
        $customer->load([
            'branch',
            'bookings.service',
            'bookings.assignedTo',
            'notes.user',
        ]);

        return view('admin.customers.show', [
            'customer' => $customer,
        ]);
    }

    public function storeNote(Request $request, Customer $customer, ActivityLogService $activityLogService): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        $customer->notes()->create([
            'user_id' => auth()->id(),
            'note' => $validated['note'],
        ]);

        $activityLogService->log(auth()->user(), $customer, 'customer.note_added', 'Customer note added.');

        return back()->with('status', 'Customer note saved.');
    }
}
