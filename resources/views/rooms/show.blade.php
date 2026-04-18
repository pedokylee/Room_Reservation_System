@extends('layouts.app')

@section('title', $room->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>{{ $room->name }}</h4>
            </div>
            <div class="card-body">
                @if($room->images->count() > 0)
                <div id="roomCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($room->images as $key => $image)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="/storage/{{ $image->image_path }}" class="d-block w-100" alt="{{ $room->name }}" style="height: 400px; object-fit: cover;">
                            @if($image->is_primary)
                            <div class="carousel-caption">
                                <span class="badge bg-primary">Primary Image</span>
                            </div>
                            @endif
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
                @endif
                
                <h5>Room Details</h5>
                <table class="table">
                    <tr>
                        <th width="150">Type:</th>
                        <td>{{ ucfirst($room->type) }}</td>
                    </tr>
                    <tr>
                        <th>Capacity:</th>
                        <td>{{ $room->capacity }} people</td>
                    </tr>
                    <tr>
                        <th>Location:</th>
                        <td>{{ $room->location }}</td>
                    </tr>
                    <tr>
                        <th>Facilities:</th>
                        <td>{{ $room->facilities ?: 'No facilities listed' }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><span class="badge {{ $room->is_active ? 'bg-success' : 'bg-danger' }}">{{ $room->is_active ? 'Active' : 'Inactive' }}</span></td>
                    </tr>
                </table>
                
                @if(!auth()->user()->isAdmin())
                <a href="{{ route('reservations.create') }}?room={{ $room->id }}" class="btn btn-primary">
                    <i class="fas fa-calendar-plus"></i> Book This Room
                </a>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Recent Reservations</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @foreach($room->reservations->take(5) as $res)
                    <div class="list-group-item">
                        <strong>{{ $res->reservation_date }}</strong><br>
                        {{ date('g:i A', strtotime($res->start_time)) }} - {{ date('g:i A', strtotime($res->end_time)) }}<br>
                        <small>By: {{ $res->user->name }}</small>
                        <span class="status-badge status-{{ $res->status }} float-end">{{ ucfirst($res->status) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection