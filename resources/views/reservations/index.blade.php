@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">{{ auth()->user()->isAdmin() ? 'Reservation Control' : (auth()->user()->isObserver() ? 'Reservation Monitoring' : 'My Reservations') }}</div>
            <h1 class="page-title">Stay on top of room bookings and status changes.</h1>
            <p class="page-copy">
                Review every reservation from one responsive board, with direct access to slips, QR codes, and approval details.
            </p>
            <div class="page-actions">
                <a href="{{ route('reservations.create') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-plus me-2"></i>New Reservation
                </a>
                <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-door-open me-2"></i>Browse Rooms
                </a>
            </div>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Visible reservations</span>
                <strong>{{ $reservations->total() }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Current page</span>
                <strong>{{ $reservations->currentPage() }}</strong>
            </div>
        </div>
    </section>

    <div class="panel-card">
        <div class="panel-heading">
            <div>
                <div class="panel-title">Reservation board</div>
                <span class="panel-subtitle">Track schedule, owner, and next actions for each booking.</span>
            </div>
        </div>

        <div class="table-shell">
            <table class="table">
                <thead>
                    <tr>
                        <th>Reservation</th>
                        <th>Room</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isObserver())
                            <th>User</th>
                        @endif
                        <th>Schedule</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>
                                <strong>{{ $reservation->reservation_code }}</strong>
                                <div class="compact-meta">
                                    <span>{{ \Illuminate\Support\Str::limit($reservation->purpose, 60) }}</span>
                                </div>
                            </td>
                            <td>{{ $reservation->room->name }}</td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isObserver())
                                <td>{{ $reservation->user->name }}</td>
                            @endif
                            <td>
                                <div class="compact-meta">
                                    <strong>{{ $reservation->reservation_date->format('M d, Y') }}</strong>
                                    <span>{{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $reservation->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-sm btn-primary">Open</a>
                                    <a href="{{ route('reservations.pdf', $reservation) }}" class="btn btn-sm btn-outline-primary">Slip</a>

                                    @if($reservation->status === 'pending' || (auth()->user()->isAdmin() && $reservation->status === 'confirmed'))
                                        <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Cancel this reservation?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() || auth()->user()->isObserver() ? 6 : 5 }}">
                                <div class="empty-state">
                                    No reservations matched your current access scope.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $reservations->links() }}
    </div>
@endsection
