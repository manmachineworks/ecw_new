<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTaskRequest;
use App\Http\Requests\Admin\UpdateTaskRequest;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = Task::query()
            ->with(['booking', 'assignedTo', 'branch'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('assigned_to_user_id'), fn ($query) => $query->where('assigned_to_user_id', $request->integer('assigned_to_user_id')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.tasks.index', [
            'tasks' => $tasks,
            'bookings' => Booking::query()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->orderByDesc('booking_date')->get(),
            'staffMembers' => User::query()->where('role', User::ROLE_STAFF)->orderBy('name')->get(),
            'branches' => Branch::query()->orderBy('name')->get(),
            'statuses' => Task::STATUSES,
            'priorities' => Task::PRIORITIES,
        ]);
    }

    public function store(StoreTaskRequest $request, ActivityLogService $activityLogService): RedirectResponse
    {
        $task = Task::query()->create([
            ...$request->validated(),
            'created_by_user_id' => auth()->id(),
            'status' => $request->validated()['status'] ?? 'pending',
        ]);

        if ($task->assignedTo) {
            $task->assignedTo->notify(new TaskAssignedNotification($task));
        }

        $activityLogService->log(auth()->user(), $task, 'task.created', 'Task created and assigned.');

        return back()->with('status', 'Task created successfully.');
    }

    public function update(UpdateTaskRequest $request, Task $task, ActivityLogService $activityLogService): RedirectResponse
    {
        $task->fill($request->validated());

        if ($request->validated()['status'] === 'completed') {
            $task->completed_at = now();
        }

        $task->save();

        if ($task->assignedTo) {
            $task->assignedTo->notify(new TaskAssignedNotification($task));
        }

        $activityLogService->log(auth()->user(), $task, 'task.updated', 'Task updated.');

        return back()->with('status', 'Task updated successfully.');
    }
}
