@extends('layouts.app')

@section('title', 'Rooms')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">{{ auth()->user()->isAdmin() ? 'Room Administration' : 'Room Directory' }}</div>
            <h1 class="page-title">Browse spaces that are ready for reservation.</h1>
            <p class="page-copy">
                Review each room’s capacity, location, facilities, and recent usage before creating or approving reservations.
            </p>
            <div class="page-actions">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Room
                    </a>
                @endif
                <a href="{{ route('reservations.create') }}" class="btn btn-outline-primary">
                    <i class="fas fa-calendar-plus me-2"></i>Reserve a Room
                </a>
            </div>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Available room inventory</span>
                <strong>{{ $rooms->count() }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Active room types</span>
                <strong>{{ $rooms->pluck('type')->unique()->count() }}</strong>
            </div>
        </div>
    </section>

    <div class="room-grid">
        @forelse($rooms as $room)
            <article class="soft-card room-card">
                <div class="room-cover">
                    @if($room->primary_image)
                        <img src="{{ $room->primary_image }}" alt="{{ $room->name }}">
                    @else
                        <i class="fas fa-door-open"></i>
                    @endif
                </div>
                <div class="room-body">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <h3 class="panel-title">{{ $room->name }}</h3>
                            <div class="compact-meta mt-2">
                                <span>{{ ucfirst($room->type) }} room</span>
                                <span>{{ $room->location }}</span>
                            </div>
                        </div>
                        <span class="soft-badge"><i class="fas fa-users"></i>{{ $room->capacity }} seats</span>
                    </div>

                    <div class="info-chip-row">
                        <span class="info-chip"><i class="fas fa-location-dot"></i>{{ $room->location }}</span>
                        <span class="info-chip"><i class="fas fa-layer-group"></i>{{ ucfirst($room->type) }}</span>
                    </div>

                    <p class="muted-copy mt-3 mb-0">{{ \Illuminate\Support\Str::limit($room->facilities ?: 'Facilities information will be available soon.', 120) }}</p>

                    <div class="action-group mt-4">
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-2"></i>View
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('rooms.edit', $room) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-pen me-2"></i>Edit
                            </a>
                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Delete this room?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-trash me-2"></i>Delete
                                </button>
                            </form>
                        @else
                            <a href="{{ route('reservations.create', ['room' => $room->id]) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-calendar-plus me-2"></i>Reserve
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                No active rooms are available yet.
            </div>
        @endforelse
    </div>
@endsection
