@extends('layouts.app')

@section('title', 'Create Reservation')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Reservation Request</div>
            <h1 class="page-title">Create a booking that is fully connected to room availability.</h1>
            <p class="page-copy">
                Pick a room, choose a valid schedule, confirm the purpose, and let the system verify conflicts before the request is submitted.
            </p>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Available rooms</span>
                <strong>{{ $rooms->count() }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Instant check</span>
                <strong>Live</strong>
            </div>
        </div>
    </section>

    <div class="content-grid">
        <div class="panel-card form-card">
            <div class="panel-heading">
                <div>
                    <div class="panel-title">Reservation form</div>
                    <span class="panel-subtitle">Fields update against current room availability in real time.</span>
                </div>
            </div>

            <form id="reservationForm" method="POST" action="{{ route('reservations.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label for="room_id" class="form-label">Room</label>
                        <select class="form-select @error('room_id') is-invalid @enderror" id="room_id" name="room_id" required>
                            <option value="">Select a room</option>
                            @foreach($rooms as $room)
                                <option
                                    value="{{ $room->id }}"
                                    data-capacity="{{ $room->capacity }}"
                                    data-location="{{ $room->location }}"
                                    data-type="{{ ucfirst($room->type) }}"
                                    @selected(old('room_id', $selectedRoomId) == $room->id)
                                >
                                    {{ $room->name }} • {{ ucfirst($room->type) }} • {{ $room->capacity }} seats
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="reservation_date" class="form-label">Date</label>
                        <input type="date" class="form-control @error('reservation_date') is-invalid @enderror" id="reservation_date" name="reservation_date" value="{{ old('reservation_date') }}" min="{{ now()->toDateString() }}" required>
                        @error('reservation_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="start_time" class="form-label">Start time</label>
                        <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                        @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="end_time" class="form-label">End time</label>
                        <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                        @error('end_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div id="availabilityMsg" class="form-helper"></div>
                    </div>

                    <div class="col-12">
                        <label for="purpose" class="form-label">Purpose</label>
                        <textarea class="form-control @error('purpose') is-invalid @enderror" id="purpose" name="purpose" rows="5" required placeholder="Describe the meeting, class, workshop, or event purpose in at least 10 characters.">{{ old('purpose') }}</textarea>
                        @error('purpose')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="action-group mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Submit Reservation
                    </button>
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>

        <div class="stack-grid">
            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Selected room summary</div>
                        <span class="panel-subtitle">Context updates as you choose a room.</span>
                    </div>
                </div>
                <div id="roomSummary" class="empty-state">
                    Select a room to preview its type, location, and capacity.
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">What happens next?</div>
                    </div>
                </div>
                <div class="list-stack">
                    <div class="list-item">The system checks for schedule conflicts before accepting the booking.</div>
                    <div class="list-item">Admins create confirmed reservations immediately, while regular users submit requests for approval.</div>
                    <div class="list-item">Once generated, the reservation slip includes a QR code for check-in.</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function updateRoomSummary() {
            const option = document.querySelector('#room_id option:checked');
            const summary = document.getElementById('roomSummary');

            if (!option || !option.value) {
                summary.className = 'empty-state';
                summary.innerHTML = 'Select a room to preview its type, location, and capacity.';
                return;
            }

            summary.className = 'list-stack';
            summary.innerHTML = `
                <div class="list-item"><strong>Room type</strong><div class="compact-meta mt-2"><span>${option.dataset.type}</span></div></div>
                <div class="list-item"><strong>Capacity</strong><div class="compact-meta mt-2"><span>${option.dataset.capacity} seats</span></div></div>
                <div class="list-item"><strong>Location</strong><div class="compact-meta mt-2"><span>${option.dataset.location}</span></div></div>
            `;
        }

        function checkAvailability() {
            const roomId = $('#room_id').val();
            const date = $('#reservation_date').val();
            const startTime = $('#start_time').val();
            const endTime = $('#end_time').val();

            if (!(roomId && date && startTime && endTime)) {
                $('#availabilityMsg').html('Complete room, date, and time details to run the availability check.');
                return;
            }

            $.post('{{ route('reservations.check-availability') }}', {
                room_id: roomId,
                date: date,
                start_time: startTime,
                end_time: endTime,
                _token: '{{ csrf_token() }}'
            }).done(function (data) {
                if (data.available) {
                    $('#availabilityMsg').html('<span class="text-success fw-semibold"><i class="fas fa-circle-check me-2"></i>This room is available for the selected time.</span>');
                } else {
                    $('#availabilityMsg').html('<span class="text-danger fw-semibold"><i class="fas fa-circle-xmark me-2"></i>This time slot is already occupied.</span>');
                }
            });
        }

        document.getElementById('room_id').addEventListener('change', function () {
            updateRoomSummary();
            checkAvailability();
        });

        $('#reservation_date, #start_time, #end_time').on('change', checkAvailability);
        updateRoomSummary();
        checkAvailability();
    </script>
@endpush
