<?php

namespace App\Observers;

use App\Models\Reservation;
use App\Mail\ReservationConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ReservationObserver
{
    public function created(Reservation $reservation): void
    {
        // Generate QR Code
        $qrCodePath = storage_path("app/public/qrcodes/{$reservation->reservation_code}.png");
        
        if (!is_dir(dirname($qrCodePath))) {
            mkdir(dirname($qrCodePath), 0755, true);
        }
        
\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
    ->size(200)
    ->imageBackend('gd')
    ->generate(
        route('reservations.checkin', $reservation->reservation_code),
        $qrCodePath
    );
        
        $reservation->qrcode_path = "qrcodes/{$reservation->reservation_code}.png";
        $reservation->saveQuietly();

        // Send email confirmation
        Mail::to($reservation->user->email)->send(new ReservationConfirmation($reservation));
    }

    public function updated(Reservation $reservation): void
    {
        if ($reservation->status === 'confirmed' && $reservation->wasChanged('status')) {
            Mail::to($reservation->user->email)->send(new ReservationConfirmation($reservation));
        }
    }
}