@extends('layouts.app')

@section('title', 'Rooms')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-door-open"></i> Rooms</h2>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Room
    </a>
    @endif
</div>

<div class="row">
    @foreach($rooms as $room)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            @if($room->primary_image)
            <img src="{{ $room->primary_image }}" class="card-img-top" alt="{{ $room->name }}" style="height: 200px; object-fit: cover;">
            @else
            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                <i class="fas fa-image fa-3x"></i>
            </div>
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $room->name }}</h5>
                <p class="card-text">
                    <small class="text-muted">
                        <i class="fas fa-tag"></i> {{ ucfirst($room->type) }}<br>
                        <i class="fas fa-users"></i> Capacity: {{ $room->capacity }}<br>
                        <i class="fas fa-location-dot"></i> {{ $room->location }}
                    </small>
                </p>
                <p class="card-text">{{ Str::limit($room->facilities, 100) }}</p>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i> View
                    </a>
                    @if(auth()->user()->isAdmin())
                    <div>
                        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection