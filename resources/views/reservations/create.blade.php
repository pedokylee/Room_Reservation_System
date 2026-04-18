@extends('layouts.app')

@section('title', 'Create Reservation')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-calendar-plus"></i> Create New Reservation</h4>
            </div>
            <div class="card-body">
                <form id="reservationForm" method="POST" action="{{ route('reservations.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="room_id" class="form-label">Room</label>
                        <select class="form-control @error('room_id') is-invalid @enderror" 
                                id="room_id" name="room_id" required>
                            <option value="">Select Room</option>
                            @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                {{ $room->name }} (Capacity: {{ $room->capacity }})
                            </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="reservation_date" class="form-label">Date</label>
                        <input type="date" class="form-control @error('reservation_date') is-invalid @enderror" 
                               id="reservation_date" name="reservation_date" 
                               value="{{ old('reservation_date') }}" min="{{ date('Y-m-d') }}" required>
                        @error('reservation_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <label for="start_time" class="form-label">Start Time</label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="end_time" class="form-label">End Time</label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                   id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                        </div>
                    </div>
                    <div id="availabilityMsg" class="mt-2"></div>
                    
                    <div class="mb-3 mt-3">
                        <label for="purpose" class="form-label">Purpose</label>
                        <textarea class="form-control @error('purpose') is-invalid @enderror" 
                                  id="purpose" name="purpose" rows="3" required>{{ old('purpose') }}</textarea>
                        @error('purpose')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Submit Reservation
                    </button>
                    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#room_id, #reservation_date, #start_time, #end_time').change(function() {
        const room_id = $('#room_id').val();
        const date = $('#reservation_date').val();
        const start_time = $('#start_time').val();
        const end_time = $('#end_time').val();
        
        if (room_id && date && start_time && end_time) {
            $.post('{{ route("reservations.check-availability") }}', {
                room_id: room_id,
                date: date,
                start_time: start_time,
                end_time: end_time,
                _token: '{{ csrf_token() }}'
            }, function(data) {
                if (data.available) {
                    $('#availabilityMsg').html('<div class="alert alert-success">Room is available!</div>');
                } else {
                    $('#availabilityMsg').html('<div class="alert alert-danger">Room is not available for this time slot!</div>');
                }
            });
        }
    });
</script>
@endpush