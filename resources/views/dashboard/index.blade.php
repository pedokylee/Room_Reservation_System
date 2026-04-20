@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @if(auth()->user()->isAdmin())
        <section class="page-hero">
            <div>
                <div class="page-eyebrow">Administrator Workspace</div>
                <h1 class="page-title">Keep rooms, approvals, and reporting in sync.</h1>
                <p class="page-copy">
                    Review demand at a glance, monitor pending requests, and move directly into operations without digging through multiple screens.
                </p>
                <div class="page-actions">
                    <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Room
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-chart-pie me-2"></i>Open Reports
                    </a>
                </div>
            </div>
            <div class="hero-panel">
                <div class="hero-mini-card">
                    <span>Reservations today</span>
                    <strong>{{ $todayReservations }}</strong>
                </div>
                <div class="hero-mini-card">
                    <span>Active rooms</span>
                    <strong>{{ $activeRooms }} / {{ $totalRooms }}</strong>
                </div>
            </div>
        </section>

        <div class="metric-grid">
            <div class="metric-card">
                <div class="metric-label">Total Reservations</div>
                <div class="metric-value">{{ $totalReservations }}</div>
                <div class="metric-note">All requests recorded in the system.</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Pending Approval</div>
                <div class="metric-value">{{ $pendingReservations }}</div>
                <div class="metric-note">Requests waiting for admin action.</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Rooms Available</div>
                <div class="metric-value">{{ $totalRooms }}</div>
                <div class="metric-note">Configured rooms across the booking inventory.</div>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-heading">
                <div>
                    <div class="panel-title">Recent reservations</div>
                    <span class="panel-subtitle">Latest booking activity across all users.</span>
                </div>
            </div>
            <div class="table-shell">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Reservation</th>
                            <th>User</th>
                            <th>Room</th>
                            <th>Schedule</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReservations as $reservation)
                            <tr>
                                <td>
                                    <strong>{{ $reservation->reservation_code }}</strong>
                                    <div class="compact-meta">Created {{ $reservation->created_at->diffForHumans() }}</div>
                                </td>
                                <td>{{ $reservation->user->name }}</td>
                                <td>{{ $reservation->room->name }}</td>
                                <td>
                                    <div class="compact-meta">
                                        <strong>{{ $reservation->reservation_date->format('M d, Y') }}</strong>
                                        <span>{{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</span>
                                    </div>
                                </td>
                                <td><span class="status-badge status-{{ $reservation->status }}">{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">No reservations have been created yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif(auth()->user()->isObserver())
        <section class="page-hero">
            <div>
                <div class="page-eyebrow">Observer Workspace</div>
                <h1 class="page-title">Monitor the live reservation board.</h1>
                <p class="page-copy">
                    Stay focused on what is happening today and what is coming next so check-ins and room handoffs stay smooth.
                </p>
                <div class="page-actions">
                    <a href="{{ route('reservations.index') }}" class="btn btn-primary">
                        <i class="fas fa-calendar-check me-2"></i>View Schedule
                    </a>
                    <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-door-open me-2"></i>Browse Rooms
                    </a>
                </div>
            </div>
            <div class="hero-panel">
                <div class="hero-mini-card">
                    <span>Bookings today</span>
                    <strong>{{ $todayReservations }}</strong>
                </div>
                <div class="hero-mini-card">
                    <span>Checked in today</span>
                    <strong>{{ $checkedInToday }}</strong>
                </div>
            </div>
        </section>

        <div class="metric-grid">
            <div class="metric-card">
                <div class="metric-label">Upcoming Reservations</div>
                <div class="metric-value">{{ $upcomingReservations->count() }}</div>
                <div class="metric-note">Nearest reservations on the operations board.</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Today's Activity</div>
                <div class="metric-value">{{ $todayReservations }}</div>
                <div class="metric-note">All bookings scheduled for the current day.</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Successful Check-ins</div>
                <div class="metric-value">{{ $checkedInToday }}</div>
                <div class="metric-note">Reservations already confirmed on-site.</div>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-heading">
                <div>
                    <div class="panel-title">Upcoming reservations</div>
                    <span class="panel-subtitle">Use this board for schedule oversight and venue monitoring.</span>
                </div>
            </div>
            <div class="list-stack">
                @forelse($upcomingReservations as $reservation)
                    <div class="schedule-card">
                        <div>
                            <strong>{{ $reservation->reservation_code }} • {{ $reservation->room->name }}</strong>
                            <div class="compact-meta">
                                <span>{{ $reservation->user->name }}</span>
                                <span>{{ $reservation->reservation_date->format('M d, Y') }} • {{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</span>
                            </div>
                        </div>
                        <span class="status-badge status-{{ $reservation->status }}">{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</span>
                    </div>
                @empty
                    <div class="empty-state">No upcoming reservations are queued right now.</div>
                @endforelse
            </div>
        </div>
    @else
        <section class="page-hero">
            <div>
                <div class="page-eyebrow">Requester Workspace</div>
                <h1 class="page-title">Reserve a room without losing track of the details.</h1>
                <p class="page-copy">
                    Create a booking, watch its approval status, and keep the QR check-in slip ready on any device.
                </p>
                <div class="page-actions">
                    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
                        <i class="fas fa-calendar-plus me-2"></i>Make Reservation
                    </a>
                    <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-compass me-2"></i>Explore Rooms
                    </a>
                </div>
            </div>
            <div class="hero-panel">
                <div class="hero-mini-card">
                    <span>Upcoming bookings</span>
                    <strong>{{ $upcomingCount }}</strong>
                </div>
                <div class="hero-mini-card">
                    <span>Pending approvals</span>
                    <strong>{{ $pendingCount }}</strong>
                </div>
            </div>
        </section>

        <div class="metric-grid">
            <div class="metric-card">
                <div class="metric-label">Recent Reservations</div>
                <div class="metric-value">{{ $myReservations->count() }}</div>
                <div class="metric-note">Latest bookings tied to your account.</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Upcoming</div>
                <div class="metric-value">{{ $upcomingCount }}</div>
                <div class="metric-note">Reservations that are still upcoming or in progress.</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Awaiting Approval</div>
                <div class="metric-value">{{ $pendingCount }}</div>
                <div class="metric-note">Requests still waiting on admin confirmation.</div>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-heading">
                <div>
                    <div class="panel-title">My recent reservations</div>
                    <span class="panel-subtitle">Quick access to your latest room requests and slips.</span>
                </div>
            </div>
            <div class="list-stack">
                @forelse($myReservations as $reservation)
                    <div class="schedule-card">
                        <div>
                            <strong>{{ $reservation->room->name }}</strong>
                            <div class="compact-meta">
                                <span>{{ $reservation->reservation_code }}</span>
                                <span>{{ $reservation->reservation_date->format('M d, Y') }} • {{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</span>
                            </div>
                        </div>
                        <div class="action-group">
                            <span class="status-badge status-{{ $reservation->status }}">{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</span>
                            <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-sm btn-outline-primary">Open</a>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        You have not created a reservation yet.
                        <div class="mt-3">
                            <a href="{{ route('reservations.create') }}" class="btn btn-primary">Create your first reservation</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
@endsection
