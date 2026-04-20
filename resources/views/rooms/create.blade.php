@extends('layouts.app')

@section('title', 'Create Room')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Admin Setup</div>
            <h1 class="page-title">Add a new room to the reservation inventory.</h1>
            <p class="page-copy">
                Capture capacity, facilities, visuals, and location details so requesters and observers see the same up-to-date room information.
            </p>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>New inventory item</span>
                <strong>Room</strong>
            </div>
            <div class="hero-mini-card">
                <span>Connected features</span>
                <strong>Booking + QR</strong>
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('rooms.store') }}" enctype="multipart/form-data">
        @csrf
        @include('rooms._form')
    </form>
@endsection
