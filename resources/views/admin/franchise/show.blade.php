@extends('layouts.admin-panel')

@section('title', 'Franchise Application')

@section('admin_panel_content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="admin-ref__panel h-100">
            <h1 class="h4 mb-3">{{ $application->name }}</h1>
            <div class="d-grid gap-3 mb-4">
                <div><strong>Phone:</strong> {{ $application->phone }}</div>
                <div><strong>Email:</strong> {{ $application->email }}</div>
                <div><strong>City / State:</strong> {{ $application->city }} / {{ $application->state }}</div>
                <div><strong>Investment:</strong> {{ $application->investment_range }}</div>
                <div><strong>Shop Size:</strong> {{ $application->shop_size }}</div>
                <div><strong>Lead Score:</strong> {{ $application->lead_score }}/100</div>
                <div><strong>Location:</strong> {{ $application->location_address ?? 'Not captured' }}</div>
                <div><strong>Message:</strong> {{ $application->message ?: 'No applicant note' }}</div>
            </div>

            <form method="POST" action="{{ route('admin.franchise.update', $application) }}" class="row g-3">
                @csrf
                @method('PATCH')
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($application->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assign Manager</label>
                    <select name="assigned_manager_id" class="form-select">
                        <option value="">Select manager</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}" @selected($application->assigned_manager_id == $manager->id)>{{ $manager->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">No branch mapped yet</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected($application->branch_id == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-warning rounded-pill px-4">Update Application</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-ref__panel mb-4">
            <h2 class="h5 mb-3">Internal notes</h2>
            <form method="POST" action="{{ route('admin.franchise.notes.store', $application) }}" class="row g-3 mb-4">
                @csrf
                <div class="col-12">
                    <textarea name="note" class="form-control" rows="3" placeholder="Add note..." required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-dark rounded-pill px-4">Save Note</button>
                </div>
            </form>
            <div class="list-group list-group-flush">
                @forelse ($application->notes as $note)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $note->user?->name ?? 'System' }}</strong>
                            <span class="text-muted small">{{ $note->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted">{{ $note->note }}</div>
                    </div>
                @empty
                    <div class="text-muted">No internal notes yet.</div>
                @endforelse
            </div>
        </div>

        <div class="admin-ref__panel mb-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <h2 class="h5 mb-3">Documents</h2>
                    <form method="POST" action="{{ route('admin.franchise.documents.store', $application) }}" enctype="multipart/form-data" class="row g-3 mb-3">
                        @csrf
                        <div class="col-12">
                            <input type="text" name="document_type" class="form-control" placeholder="ID Proof / Business Plan" required>
                        </div>
                        <div class="col-12">
                            <input type="file" name="document" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-outline-dark rounded-pill px-4">Upload Document</button>
                        </div>
                    </form>
                    <ul class="list-group">
                        @forelse ($application->documents as $document)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $document->document_type }}</span>
                                <a href="{{ asset('storage/'.$document->path) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">View</a>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No documents uploaded.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="col-md-6">
                    <h2 class="h5 mb-3">Communication log</h2>
                    <form method="POST" action="{{ route('admin.franchise.communications.store', $application) }}" class="row g-3 mb-3">
                        @csrf
                        <div class="col-md-6">
                            <select name="channel" class="form-select">
                                <option value="call">Call</option>
                                <option value="email">Email</option>
                                <option value="whatsapp">WhatsApp</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <select name="direction" class="form-select">
                                <option value="outbound">Outbound</option>
                                <option value="inbound">Inbound</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <input type="text" name="summary" class="form-control" placeholder="Summary" required>
                        </div>
                        <div class="col-12">
                            <textarea name="details" class="form-control" rows="3" placeholder="Details"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-outline-dark rounded-pill px-4">Save Log</button>
                        </div>
                    </form>

                    <div class="list-group list-group-flush">
                        @forelse ($application->communicationLogs as $log)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ ucfirst($log->channel) }} / {{ ucfirst($log->direction) }}</strong>
                                    <span class="text-muted small">{{ $log->communicated_at->format('d M Y h:i A') }}</span>
                                </div>
                                <div>{{ $log->summary }}</div>
                                <div class="text-muted small">{{ $log->details }}</div>
                            </div>
                        @empty
                            <div class="text-muted">No communication entries yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
