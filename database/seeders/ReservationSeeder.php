<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        // Only seed if no reservations exist
        if (Reservation::count() > 0) {
            return;
        }

        $baseDate = Carbon::today();

        $users = [
            'john@example.com',
            'jane@example.com', 
            'bob@example.com',
            'user@example.com',
            'observer@example.com',
            'admin@example.com',
        ];

        $rooms = [
            'Conference Room A',
            'Meeting Room B',
            'Classroom 101',
            'Training Room',
            'Executive Boardroom',
            'Small Meeting Pod',
            'Lecture Hall',
        ];

        $reservations = [
            [
                'user_email' => $users[0],
                'room_name' => $rooms[0],
                'date' => $baseDate->copy()->toDateString(),
                'start' => '09:00:00',
                'end' => '11:00:00',
                'purpose' => 'Weekly Team Meeting',
                'status' => 'confirmed',
            ],
            [
                'user_email' => $users[1],
                'room_name' => $rooms[1],
                'date' => $baseDate->copy()->toDateString(),
                'start' => '14:00:00',
                'end' => '15:30:00',
                'purpose' => 'Client Discussion',
                'status' => 'checked_in',
            ],
            [
                'user_email' => $users[2],
                'room_name' => $rooms[2],
                'date' => $baseDate->copy()->subDay()->toDateString(),
                'start' => '10:00:00',
                'end' => '12:00:00',
                'purpose' => 'Mathematics Class',
                'status' => 'completed',
            ],
            [
                'user_email' => $users[3],
                'room_name' => $rooms[3],
                'date' => $baseDate->copy()->addDay()->toDateString(),
                'start' => '13:00:00',
                'end' => '17:00:00',
                'purpose' => 'Software Training Workshop',
                'status' => 'pending',
            ],
            [
                'user_email' => $users[0],
                'room_name' => $rooms[4],
                'date' => $baseDate->copy()->addDays(2)->toDateString(),
                'start' => '08:30:00',
                'end' => '10:30:00',
                'purpose' => 'Executive Board Meeting',
                'status' => 'confirmed',
            ],
            [
                'user_email' => $users[1],
                'room_name' => $rooms[5],
                'date' => $baseDate->copy()->addDays(2)->toDateString(),
                'start' => '11:00:00',
                'end' => '12:00:00',
                'purpose' => 'Quick Sync with Team Leads',
                'status' => 'cancelled',
            ],
            [
                'user_email' => $users[4],
                'room_name' => $rooms[0],
                'date' => $baseDate->copy()->toDateString(),
                'start' => '15:00:00',
                'end' => '16:30:00',
                'purpose' => 'Performance Review Meeting',
                'status' => 'checked_in',
            ],
            [
                'user_email' => $users[5],
                'room_name' => $rooms[6],
                'date' => $baseDate->copy()->subDays(2)->toDateString(),
                'start' => '09:00:00',
                'end' => '11:30:00',
                'purpose' => 'Annual General Meeting',
                'status' => 'completed',
            ],
            [
                'user_email' => $users[2],
                'room_name' => $rooms[2],
                'date' => $baseDate->copy()->addDays(5)->toDateString(),
                'start' => '14:00:00',
                'end' => '16:00:00',
                'purpose' => 'Science Lecture',
                'status' => 'pending',
            ],
            [
                'user_email' => $users[3],
                'room_name' => $rooms[3],
                'date' => $baseDate->copy()->addDays(6)->toDateString(),
                'start' => '09:30:00',
                'end' => '12:30:00',
                'purpose' => 'Advanced Excel Training',
                'status' => 'confirmed',
            ],
        ];

        foreach ($reservations as $data) {
            $user = User::where('email', $data['user_email'])->first();
            $room = Room::where('name', $data['room_name'])->first();

            if ($user && $room) {
                Reservation::create([
                    'reservation_code' => Reservation::generateReservationCode(),
                    'user_id' => $user->id,
                    'room_id' => $room->id,
                    'reservation_date' => $data['date'],
                    'start_time' => $data['start'],
                    'end_time' => $data['end'],
                    'purpose' => $data['purpose'],
                    'status' => $data['status'],
                ]);
            }
        }
    }
}

