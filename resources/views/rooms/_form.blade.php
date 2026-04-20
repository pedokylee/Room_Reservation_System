@php
    $editing = isset($room);
@endphp

<div class="form-card panel-card">
    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Room name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $room->name ?? '') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="type" class="form-label">Room type</label>
            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                <option value="">Select type</option>
                @foreach(['classroom', 'meeting', 'conference', 'training'] as $type)
                    <option value="{{ $type }}" @selected(old('type', $room->type ?? '') === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="capacity" class="form-label">Capacity</label>
            <input type="number" min="1" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" value="{{ old('capacity', $room->capacity ?? '') }}" required>
            @error('capacity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $room->location ?? '') }}" required>
            @error('location')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="facilities" class="form-label">Facilities</label>
            <textarea class="form-control @error('facilities') is-invalid @enderror" id="facilities" name="facilities" rows="4" placeholder="Projector, whiteboard, WiFi, air conditioning...">{{ old('facilities', $room->facilities ?? '') }}</textarea>
            @error('facilities')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="images" class="form-label">{{ $editing ? 'Add more room images' : 'Room images' }}</label>
            <input type="file" class="form-control @error('images.*') is-invalid @enderror" id="images" name="images[]" accept="image/*" multiple>
            <div class="form-helper mt-2">Upload JPG, PNG, or GIF images up to 2MB each.</div>
            @error('images.*')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $room->is_active ?? true))>
                <label class="form-check-label ms-2" for="is_active">Room is active and available for reservations</label>
            </div>
        </div>
    </div>

    @if($editing && $room->images->count())
        <div class="section-spacer">
            <div class="panel-heading mb-3">
                <div>
                    <div class="panel-title">Current images</div>
                    <span class="panel-subtitle">Choose a primary image or remove outdated visuals.</span>
                </div>
            </div>

            <div class="row g-3">
                @foreach($room->images as $image)
                    <div class="col-md-6 col-lg-4">
                        <div class="soft-card p-3 h-100">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Room image" class="img-fluid rounded-4 mb-3" style="height: 170px; width: 100%; object-fit: cover;">
                            <div class="action-group">
                                @if(!$image->is_primary)
                                    <form method="POST" action="{{ route('room-images.primary', $image) }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Set Primary</button>
                                    </form>
                                @else
                                    <span class="soft-badge">Primary image</span>
                                @endif

                                <form method="POST" action="{{ route('room-images.destroy', $image) }}" onsubmit="return confirm('Delete this image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="action-group mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas {{ $editing ? 'fa-floppy-disk' : 'fa-plus' }} me-2"></i>{{ $editing ? 'Save Changes' : 'Create Room' }}
        </button>
        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>
