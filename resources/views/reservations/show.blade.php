@extends('layouts.app')

@section('title', 'Reservation Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Reservation Details: {{ $reservation->reservation_code }}</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="200">Reservation Code:</th>
                        <td>{{ $reservation->reservation_code }}</td>
                    </tr>
                    <tr>
                        <th>Room:</th>
                        <td>{{ $reservation->room->name }} ({{ ucfirst($reservation->room->type) }})</td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>{{ date('F d, Y', strtotime($reservation->reservation_date)) }}</td>
                    </tr>
                    <tr>
                        <th>Time:</th>
                        <td>{{ date('g:i A', strtotime($reservation->start_time)) }} - {{ date('g:i A', strtotime($reservation->end_time)) }}</td>
                    </tr>
                    <tr>
                        <th>Purpose:</th>
                        <td>{{ $reservation->purpose }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><span class="status-badge status-{{ $reservation->status }}">{{ ucfirst($reservation->status) }}</span></td>
                    </tr>
                    <tr>
                        <th>Reserved By:</th>
                        <td>{{ $reservation->user->name }} ({{ $reservation->user->email }})</td>
                    </tr>
                    @if($reservation->admin_notes)
                    <tr>
                        <th>Admin Notes:</th>
                        <td>{{ $reservation->admin_notes }}</td>
                    </tr>
                    @endif
                    @if($reservation->checked_in_at)
                    <tr>
                        <th>Checked In At:</th>
                        <td>{{ date('F d, Y g:i A', strtotime($reservation->checked_in_at)) }}</td>
                    </tr>
                    @endif
                </table>
                
                <div class="mt-3">
                    <a href="{{ route('reservations.pdf', $reservation) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Download Slip
                    </a>
                    
                    @if(auth()->user()->isAdmin())
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal">
                        <i class="fas fa-edit"></i> Update Status
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>QR Code for Check-in</h5>
            </div>
            <div class="card-body text-center">
                @if($reservation->qrcode_path && file_exists(storage_path('app/public/' . $reservation->qrcode_path)))
                <img src="{{ asset('storage/' . $reservation->qrcode_path) }}" alt="QR Code" class="img-fluid">
                <p class="mt-3">Scan this QR code at the venue for check-in</p>
                @else
                <p class="text-muted">QR code not available</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('reservations.status', $reservation) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Update Reservation Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="completed" {{ $reservation->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="admin_notes" class="form-label">Admin Notes</label>
                        <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3">{{ $reservation->admin_notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection