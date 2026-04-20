@extends('layouts.app')

@section('title', $room->name)

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Room Details</div>
            <h1 class="page-title">{{ $room->name }}</h1>
            <p class="page-copy">
                Review facilities, recent reservation activity, and room readiness before creating or managing bookings.
            </p>
            <div class="page-actions">
                @if(!auth()->user()->isAdmin())
                    <a href="{{ route('reservations.create', ['room' => $room->id]) }}" class="btn btn-primary">
                        <i class="fas fa-calendar-plus me-2"></i>Book This Room
                    </a>
                @else
                    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-primary">
                        <i class="fas fa-pen me-2"></i>Edit Room
                    </a>
                @endif
                <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Rooms
                </a>
            </div>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Capacity</span>
                <strong>{{ $room->capacity }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Status</span>
                <strong>{{ $room->is_active ? 'Active' : 'Inactive' }}</strong>
            </div>
        </div>
    </section>

    <div class="content-grid">
        <div>
            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Gallery</div>
                        <span class="panel-subtitle">Current room visuals and the primary display image.</span>
                    </div>
                </div>

                @if($room->images->count() > 0)
                    <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-4 overflow-hidden">
                            @foreach($room->images as $key => $image)
                                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" class="d-block w-100" alt="{{ $room->name }}" style="height: 420px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                        @if($room->images->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        @endif
                    </div>
                @else
                    <div class="room-cover rounded-4" style="height: 360px;">
                        <i class="fas fa-image"></i>
                    </div>
                @endif
            </div>

            <div class="panel-card section-spacer">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Room details</div>
                        <span class="panel-subtitle">Essential room information connected to the booking system.</span>
                    </div>
                </div>

                <table class="detail-table">
                    <tr>
                        <th>Room Type</th>
                        <td>{{ ucfirst($room->type) }}</td>
                    </tr>
                    <tr>
                        <th>Capacity</th>
                        <td>{{ $room->capacity }} people</td>
                    </tr>
                    <tr>
                        <th>Location</th>
                        <td>{{ $room->location }}</td>
                    </tr>
                    <tr>
                        <th>Facilities</th>
                        <td>{{ $room->facilities ?: 'No facilities listed yet.' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><span class="soft-badge">{{ $room->is_active ? 'Active' : 'Inactive' }}</span></td>
                    </tr>
                </table>
            </div>
        </div>

        <div>
            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Recent reservations</div>
                        <span class="panel-subtitle">Latest activity recorded for this room.</span>
                    </div>
                </div>

                <div class="list-stack">
                    @forelse($room->reservations->sortByDesc('reservation_date')->take(5) as $reservation)
                        <div class="list-item">
                            <strong>{{ $reservation->reservation_code }}</strong>
                            <div class="compact-meta mt-2">
                                <span>{{ $reservation->reservation_date->format('M d, Y') }}</span>
                                <span>{{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</span>
                                <span>Booked by {{ $reservation->user->name }}</span>
                            </div>
                            <div class="mt-3">
                                <span class="status-badge status-{{ $reservation->status }}">{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">No reservations have been recorded for this room yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
