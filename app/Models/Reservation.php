<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('reservation_date', [$startDate, $endDate]);
    }

    public static function getRoomUsageStats($startDate, $endDate)
    {
        return self::whereBetween('reservation_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->selectRaw('room_id, COUNT(*) as total_reservations, SUM(TIMESTAMPDIFF(HOUR, start_time, end_time)) as total_hours')
            ->groupBy('room_id')
            ->with('room')
            ->get();
    }
}