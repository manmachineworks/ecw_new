@extends('layouts.admin-panel')

@section('title', 'Operations Dashboard')
@section('admin_ref_class', 'operations-shell')
@section('admin_panel_content')
<div class="row g-4 operations-dashboard">
    <div class="col-12">
        <div class="admin-ref__panel operations-header">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <span class="operations-eyebrow">EXPPRESS CAR WASH / OPERATIONS</span><h1 class="mb-2">Your business at a glance.</h1>
                    <p class="mb-0 text-muted">Bookings, people, and opportunities. Everything you need to keep moving.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-warning rounded-pill px-4">Manage bookings <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ route('admin.franchise.index') }}" class="btn btn-outline-dark rounded-pill px-4">Franchise CRM</a>
                </div>
            </div>
        </div>
    </div>

    @foreach ([
        ['label' => 'Total Bookings', 'value' => $stats['total_bookings'], 'hint' => 'All bookings to date', 'icon' => 'fa-calendar-check'],
        ['label' => "Today's bookings", 'value' => $stats['today_bookings'], 'hint' => 'Scheduled for today', 'icon' => 'fa-calendar-day'],
        ['label' => 'Revenue', 'value' => 'Rs. '.number_format($stats['revenue'], 0), 'hint' => 'From completed bookings', 'icon' => 'fa-rupee-sign'],
        ['label' => 'Pending Requests', 'value' => $stats['pending_requests'], 'hint' => 'Bookings and leads awaiting review', 'icon' => 'fa-hourglass-half'],
        ['label' => 'Franchise Leads', 'value' => $stats['franchise_applications'], 'hint' => 'Total franchise enquiries', 'icon' => 'fa-store'],
        ['label' => 'Conversion Rate', 'value' => $stats['conversion_rate'].'%', 'hint' => 'Approved or onboarded franchise leads', 'icon' => 'fa-chart-line'],
    ] as $card)
        <div class="col-md-6 col-xl-4">
            <div class="admin-ref__stat h-100">
                <div class="admin-ref__stat-top">
                    <h3>{{ $card['label'] }}</h3>
                    <span class="admin-ref__stat-icon"><i class="fas {{ $card['icon'] }}" aria-hidden="true"></i></span>
                </div>
                <strong>{{ $card['value'] }}</strong><p class="operations-stat-hint">{{ $card['hint'] }}</p>
            </div>
        </div>
    @endforeach

    <div class="col-lg-8">
        <div class="admin-ref__panel h-100">
            <div class="operations-section-head"><div><h2>Bookings & revenue</h2><p>Monthly activity for {{ now()->format('Y') }}</p></div><span class="operations-period">Year to date</span></div>
            @if(count($chartData['labels']))
            <div class="operations-chart"><canvas id="crm-dashboard-chart" role="img" aria-label="Monthly bookings and booking value for the current year"></canvas></div>
            <details class="operations-chart-data"><summary>View chart data</summary><div class="admin-ref__table-wrap"><table class="admin-ref__table"><thead><tr><th>Month</th><th>Bookings</th><th>Booking value</th></tr></thead><tbody>@foreach($chartData['labels'] as $index => $label)<tr><td>{{ $label }}</td><td>{{ $chartData['bookings'][$index] }}</td><td>Rs. {{ number_format($chartData['revenue'][$index], 0) }}</td></tr>@endforeach</tbody></table></div></details>
            @else
            <div class="operations-empty"><span class="operations-empty-icon"><i class="fas fa-chart-bar" aria-hidden="true"></i></span><h3>Your activity will appear here</h3><p>Monthly bookings and booking value will be shown once bookings are recorded this year.</p><a href="{{ route('admin.bookings.index') }}">Go to bookings <span aria-hidden="true">&rarr;</span></a></div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-ref__panel h-100">
            <div class="operations-section-head"><div><h2>Team tasks</h2><p>A snapshot of work across your team</p></div><a href="{{ route('admin.tasks.index') }}" aria-label="View all tasks">&nearr;</a></div>
            <div class="list-group list-group-flush">
                @forelse ($taskStats as $status => $count)
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 border-bottom">
                        <span class="text-capitalize">{{ str_replace('_', ' ', $status) }}</span>
                        <span class="badge bg-dark rounded-pill">{{ $count }}</span>
                    </div>
                @empty
                    <div class="operations-empty operations-empty--compact"><span class="operations-empty-icon"><i class="fas fa-tasks" aria-hidden="true"></i></span><h3>A clear view of your team's work</h3><p>Create tasks to track assignments and progress.</p><a href="{{ route('admin.tasks.index') }}">Manage tasks &rarr;</a></div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-ref__table-card h-100">
            <div class="admin-ref__table-head">
                <h2>Recent bookings</h2>
                <a href="{{ route('admin.bookings.index') }}">View all</a>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $booking)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="fw-semibold">{{ $booking->booking_number }}</a>
                                    <div class="text-muted small">{{ $booking->booking_date?->format('d M Y') }}</div>
                                </td>
                                <td>{{ $booking->customer?->name }}</td>
                                <td>{{ $booking->service?->name }}</td>
                                <td><span class="badge bg-warning text-dark text-capitalize">{{ str_replace('_', ' ', $booking->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="admin-ref__empty"><div class="operations-table-empty"><i class="far fa-calendar" aria-hidden="true"></i><strong>No bookings yet</strong><span>New bookings will appear here as they come in.</span></div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-ref__table-card h-100">
            <div class="admin-ref__table-head">
                <h2>Recent franchise leads</h2>
                <a href="{{ route('admin.franchise.index') }}">View all</a>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>City</th>
                            <th>Status</th>
                            <th>Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentFranchiseApplications as $application)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.franchise.show', $application) }}" class="fw-semibold">{{ $application->name }}</a>
                                    <div class="text-muted small">{{ $application->email }}</div>
                                </td>
                                <td>{{ $application->city }}</td>
                                <td><span class="badge bg-info text-dark text-capitalize">{{ str_replace('_', ' ', $application->status) }}</span></td>
                                <td>{{ $application->lead_score }}/100</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="admin-ref__empty"><div class="operations-table-empty"><strong>No franchise leads yet</strong><span>New franchise enquiries will appear here.</span></div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-ref__table-card">
            <div class="admin-ref__table-head">
                <h2>Top staff performance</h2>
            </div>
            <div class="admin-ref__table-wrap">
                <table class="admin-ref__table">
                    <thead>
                        <tr>
                            <th>Staff</th>
                            <th>Completed Bookings</th>
                            <th>Completed Tasks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($staffPerformance as $staff)
                            <tr>
                                <td>{{ $staff->name }}</td>
                                <td>{{ $staff->completed_bookings_count }}</td>
                                <td>{{ $staff->completed_tasks_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="admin-ref__empty"><div class="operations-table-empty"><i class="fas fa-user-friends" aria-hidden="true"></i><strong>No staff performance data yet</strong><span>Completed bookings and tasks will appear here once staff are assigned.</span></div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<script>
    const dashboardChart = document.getElementById('crm-dashboard-chart');

    if (dashboardChart && window.Chart) {
        new Chart(dashboardChart, {
            type: 'bar',
            data: {
                labels: @json($chartData['labels']),
                datasets: [
                    {
                        type: 'bar',
                        label: 'Bookings',
                        yAxisID: 'bookings',
                        data: @json($chartData['bookings']),
                        backgroundColor: '#f0c529',
                        borderRadius: 8
                    },
                    {
                        type: 'line',
                        label: 'Booking value (Rs.)',
                        yAxisID: 'revenue',
                        data: @json($chartData['revenue']),
                        borderColor: '#111111',
                        backgroundColor: '#111111',
                        tension: 0.35
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : undefined,
                scales: {
                    bookings: { beginAtZero: true, position: 'left', title: { display: true, text: 'Bookings' }, ticks: { precision: 0 }, grid: { color: '#edf0f2' } },
                    revenue: { beginAtZero: true, position: 'right', title: { display: true, text: 'Booking value (Rs.)' }, grid: { drawOnChartArea: false } },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: {
                        position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 22 }
                    }
                }
            }
        });
    }
</script>
@endpush
