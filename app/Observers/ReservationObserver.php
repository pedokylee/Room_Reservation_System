<?php

namespace App\Observers;

use App\Mail\ReservationConfirmation;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;

class ReservationObserver
{
    public function created(Reservation $reservation): void
    {
        $reservation->ensureQrCodeExists();

        Mail::to($reservation->user->email)->send(new ReservationConfirmation($reservation));
    }

    public function updated(Reservation $reservation): void
    {
        if ($reservation->status === 'confirmed' && $reservation->wasChanged('status')) {
            Mail::to($reservation->user->email)->send(new ReservationConfirmation($reservation));
        }
    }
}
