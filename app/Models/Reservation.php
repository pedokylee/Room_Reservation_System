<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_code',
        'user_id',
        'room_id',
        'reservation_date',
        'start_time',
        'end_time',
        'purpose',
        'status',
        'qrcode_path',
        'admin_notes',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'checked_in_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public static function generateReservationCode()
    {
        return 'RES-' . strtoupper(uniqid());
    }

    public function ensureQrCodeExists(): string
    {
        $path = "qrcodes/{$this->reservation_code}.svg";

        if ($this->qrcode_path !== $path || !Storage::disk('public')->exists($path)) {
            $qrMarkup = QrCode::format('svg')
                ->size(280)
                ->margin(1)
                ->generate(route('reservations.checkin', $this->reservation_code));

            Storage::disk('public')->put($path, $qrMarkup);

            $this->forceFill(['qrcode_path' => $path])->saveQuietly();
        }

        return $path;
    }

    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('reservation_date', [$startDate, $endDate]);
    }

    public static function getRoomUsageStats($startDate, $endDate)
    {
        return self::with('room')
            ->whereBetween('reservation_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->groupBy('room_id')
            ->map(function ($reservations) {
                $first = $reservations->first();
                $hours = $reservations->sum(function (Reservation $reservation) {
                    return Carbon::parse($reservation->start_time)
                        ->diffInMinutes(Carbon::parse($reservation->end_time)) / 60;
                });

                return (object) [
                    'room' => $first->room,
                    'total_reservations' => $reservations->count(),
                    'total_hours' => number_format($hours, 1),
                ];
            })
            ->values();
    }
}
