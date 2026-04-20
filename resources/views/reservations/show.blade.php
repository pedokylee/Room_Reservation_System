@extends('layouts.app')

@section('title', 'Reservation Details')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Reservation Details</div>
            <h1 class="page-title">{{ $reservation->reservation_code }}</h1>
            <p class="page-copy">
                Review booking details, reservation status, QR check-in, and administrative notes from a single connected record.
            </p>
            <div class="page-actions">
                <a href="{{ route('reservations.pdf', $reservation) }}" class="btn btn-primary">
                    <i class="fas fa-file-pdf me-2"></i>Download Slip
                </a>
                @if(auth()->user()->isAdmin())
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#statusModal">
                        <i class="fas fa-pen me-2"></i>Update Status
                    </button>
                @endif
            </div>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Reservation date</span>
                <strong>{{ $reservation->reservation_date->format('M d') }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Current status</span>
                <strong>{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</strong>
            </div>
        </div>
    </section>

    <div class="content-grid">
        <div>
            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Reservation information</div>
                        <span class="panel-subtitle">Connected room, time, and requester details.</span>
                    </div>
                </div>

                <table class="detail-table">
                    <tr>
                        <th>Room</th>
                        <td>{{ $reservation->room->name }} ({{ ucfirst($reservation->room->type) }})</td>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <td>{{ $reservation->reservation_date->format('F d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Time</th>
                        <td>{{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</td>
                    </tr>
                    <tr>
                        <th>Purpose</th>
                        <td>{{ $reservation->purpose }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><span class="status-badge status-{{ $reservation->status }}">{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</span></td>
                    </tr>
                    <tr>
                        <th>Reserved By</th>
                        <td>{{ $reservation->user->name }} ({{ $reservation->user->email }})</td>
                    </tr>
                    @if($reservation->admin_notes)
                        <tr>
                            <th>Admin Notes</th>
                            <td>{{ $reservation->admin_notes }}</td>
                        </tr>
                    @endif
                    @if($reservation->checked_in_at)
                        <tr>
                            <th>Checked In At</th>
                            <td>{{ $reservation->checked_in_at->format('F d, Y g:i A') }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="stack-grid">
            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">QR check-in</div>
                        <span class="panel-subtitle">Scan this code on the reservation date to mark attendance.</span>
                    </div>
                </div>

                <div class="qr-preview">
                    @if($reservation->qrcode_path && file_exists(storage_path('app/public/' . $reservation->qrcode_path)))
                        <img src="{{ asset('storage/' . $reservation->qrcode_path) }}" alt="Reservation QR code">
                        <p class="muted-copy mt-3 mb-0">Direct check-in link: <a href="{{ route('reservations.checkin', $reservation->reservation_code) }}" class="text-decoration-none">open check-in page</a></p>
                    @else
                        <div class="empty-state">QR code is not available for this reservation yet.</div>
                    @endif
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Quick actions</div>
                    </div>
                </div>
                <div class="action-group">
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline-primary">Back to Reservations</a>
                    @if($reservation->status === 'pending' || (auth()->user()->isAdmin() && $reservation->status === 'confirmed'))
                        <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Cancel this reservation?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Cancel Reservation</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->isAdmin())
        <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 rounded-4">
                    <form method="POST" action="{{ route('reservations.status', $reservation) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 pb-0">
                            <div>
                                <h5 class="modal-title fw-bold">Update reservation status</h5>
                                <div class="text-muted small">Adjust the booking state and leave operational notes.</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    @foreach(['pending', 'confirmed', 'cancelled', 'completed'] as $status)
                                        <option value="{{ $status }}" @selected($reservation->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="admin_notes" class="form-label">Admin notes</label>
                                <textarea class="form-control" id="admin_notes" name="admin_notes" rows="4">{{ $reservation->admin_notes }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
