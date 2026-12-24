@extends('layouts.admin-panel')

@section('title', 'Tasks')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-xl-4">
        <div class="admin-ref__panel h-100">
            <h1 class="h4 mb-3">Create task</h1>
            <form method="POST" action="{{ route('admin.tasks.store') }}" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Booking</label>
                    <select name="booking_id" class="form-select">
                        <option value="">Optional</option>
                        @foreach ($bookings as $booking)
                            <option value="{{ $booking->id }}">{{ $booking->booking_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">Select branch</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assign Staff</label>
                    <select name="assigned_to_user_id" class="form-select">
                        <option value="">Select staff</option>
                        @foreach ($staffMembers as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}">{{ ucfirst($priority) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Due At</label>
                    <input type="datetime-local" name="due_at" class="form-control">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-warning rounded-pill px-4">Create Task</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="admin-ref__table-card">
            <div class="admin-ref__table-head">
                <h2>Task board</h2>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Assigned</th>
                            <th>Booking</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $task->title }}</div>
                                    <div class="text-muted small">{{ $task->priority }} priority | {{ optional($task->due_at)->format('d M Y h:i A') }}</div>
                                </td>
                                <td>{{ $task->assignedTo?->name ?? 'Unassigned' }}</td>
                                <td>{{ $task->booking?->booking_number ?? 'N/A' }}</td>
                                <td><span class="badge bg-light text-dark border text-capitalize">{{ str_replace('_', ' ', $task->status) }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.tasks.update', $task) }}" class="row g-2">
                                        @csrf
                                        @method('PATCH')
                                        <div class="col-12">
                                            <select name="assigned_to_user_id" class="form-select form-select-sm">
                                                <option value="">Select staff</option>
                                                @foreach ($staffMembers as $staff)
                                                    <option value="{{ $staff->id }}" @selected($task->assigned_to_user_id == $staff->id)>{{ $staff->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <select name="priority" class="form-select form-select-sm">
                                                @foreach ($priorities as $priority)
                                                    <option value="{{ $priority }}" @selected($task->priority === $priority)>{{ ucfirst($priority) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <select name="status" class="form-select form-select-sm task-status-select" data-task-id="{{ $task->id }}">
                                                @foreach ($statuses as $status)
                                                    <option value="{{ $status }}" @selected($task->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <input type="datetime-local" name="due_at" class="form-control form-control-sm" value="{{ optional($task->due_at)->format('Y-m-d\TH:i') }}">
                                        </div>
                                        <input type="hidden" name="latitude" id="task-lat-{{ $task->id }}">
                                        <input type="hidden" name="longitude" id="task-lng-{{ $task->id }}">
                                        <input type="hidden" name="location_address" id="task-address-{{ $task->id }}">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill w-100">Save</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="admin-ref__empty">No tasks created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $tasks->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function captureTaskLocation(taskId) {
        if (! navigator.geolocation) {
            return;
        }

        navigator.geolocation.getCurrentPosition(async (position) => {
            const { latitude, longitude } = position.coords;
            document.getElementById(`task-lat-${taskId}`).value = latitude;
            document.getElementById(`task-lng-${taskId}`).value = longitude;

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latitude}&lon=${longitude}`);
                const data = await response.json();
                document.getElementById(`task-address-${taskId}`).value = data.display_name || `${latitude}, ${longitude}`;
            } catch (error) {
                document.getElementById(`task-address-${taskId}`).value = `${latitude}, ${longitude}`;
            }
        });
    }

    document.querySelectorAll('.task-status-select').forEach((element) => {
        element.addEventListener('change', (event) => {
            if (event.target.value === 'completed') {
                captureTaskLocation(event.target.dataset.taskId);
            }
        });
    });
</script>
@endpush
