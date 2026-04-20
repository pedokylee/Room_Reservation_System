@extends('layouts.app')

@section('title', 'Edit Room')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Admin Maintenance</div>
            <h1 class="page-title">Update {{ $room->name }}.</h1>
            <p class="page-copy">
                Refresh room details, upload new images, and keep the reservation catalog accurate across every user workspace.
            </p>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Room status</span>
                <strong>{{ $room->is_active ? 'Active' : 'Inactive' }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Current images</span>
                <strong>{{ $room->images->count() }}</strong>
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('rooms.update', $room) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('rooms._form', ['room' => $room])
    </form>
@endsection
