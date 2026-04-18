@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-calendar-check"></i> Reservations</h2>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Reservation
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Room</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isObserver())
                        <th>User</th>
                        @endif
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                    <tr>
                        <td>{{ $res->reservation_code }}</td>
                        <td>{{ $res->room->name }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isObserver())
                        <td>{{ $res->user->name }}</td>
                        @endif
                        <td>{{ date('M d, Y', strtotime($res->reservation_date)) }}</td>
                        <td>{{ date('g:i A', strtotime($res->start_time)) }} - {{ date('g:i A', strtotime($res->end_time)) }}</td>
                        <td><span class="status-badge status-{{ $res->status }}">{{ ucfirst($res->status) }}</span></td>
                        <td>
                            <a href="{{ route('reservations.show', $res) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($res->status === 'pending' && (auth()->user()->isAdmin() || auth()->user()->isObserver() || auth()->id() === $res->user_id))
                            <form action="{{ route('reservations.destroy', $res) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel this reservation?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-warning" title="Cancel">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('reservations.pdf', $res) }}" class="btn btn-sm btn-danger">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $reservations->links() }}
    </div>
</div>
@endsection