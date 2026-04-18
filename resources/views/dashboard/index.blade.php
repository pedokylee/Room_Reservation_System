@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>

@if(auth()->user()->isAdmin())
<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Reservations</h5>
                <h2 class="display-4">{{ $totalReservations }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title">Pending Reservations</h5>
                <h2 class="display-4">{{ $pendingReservations }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Rooms</h5>
                <h2 class="display-4">{{ $totalRooms }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h5>Recent Reservations</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>User</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentReservations as $res)
                    <tr>
                        <td>{{ $res->reservation_code }}</td>
                        <td>{{ $res->user->name }}</td>
                        <td>{{ $res->room->name }}</td>
                        <td>{{ $res->reservation_date }}</td>
                        <td><span class="status-badge status-{{ $res->status }}">{{ ucfirst($res->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@elseif(auth()->user()->isObserver())
<div class="card mt-4">
    <div class="card-header">
        <h5>Upcoming Reservations</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>User</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($upcomingReservations as $res)
                    <tr>
                        <td>{{ $res->reservation_code }}</td>
                        <td>{{ $res->user->name }}</td>
                        <td>{{ $res->room->name }}</td>
                        <td>{{ $res->reservation_date }}</td>
                        <td>{{ date('g:i A', strtotime($res->start_time)) }} - {{ date('g:i A', strtotime($res->end_time)) }}</td>
                        <td><span class="status-badge status-{{ $res->status }}">{{ ucfirst($res->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@else
<div class="card mt-4">
    <div class="card-header">
        <h5>My Recent Reservations</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($myReservations as $res)
                    <tr>
                        <td>{{ $res->reservation_code }}</td>
                        <td>{{ $res->room->name }}</td>
                        <td>{{ $res->reservation_date }}</td>
                        <td>{{ date('g:i A', strtotime($res->start_time)) }} - {{ date('g:i A', strtotime($res->end_time)) }}</td>
                        <td><span class="status-badge status-{{ $res->status }}">{{ ucfirst($res->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">Make a Reservation</a>
    </div>
</div>
@endif
@endsection