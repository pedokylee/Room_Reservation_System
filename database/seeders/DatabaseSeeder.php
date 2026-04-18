<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Call RoleSeeder first
        $this->call(RoleSeeder::class);
        
        // Create rooms if none exist
        if (Room::count() == 0) {
            $rooms = [
                [
                    'name' => 'Conference Room A', 
                    'type' => 'conference', 
                    'capacity' => 20, 
                    'facilities' => 'Projector, Whiteboard, WiFi, Air Conditioning, Video Conferencing', 
                    'location' => '2nd Floor, Building A',
                    'is_active' => true
                ],
                [
                    'name' => 'Meeting Room B', 
                    'type' => 'meeting', 
                    'capacity' => 10, 
                    'facilities' => 'TV, Conference Phone, Whiteboard, WiFi', 
                    'location' => '1st Floor, Building A',
                    'is_active' => true
                ],
                [
                    'name' => 'Classroom 101', 
                    'type' => 'classroom', 
                    'capacity' => 40, 
                    'facilities' => 'Desks, Chairs, Whiteboard, Projector, Smart Board', 
                    'location' => 'Ground Floor, Building B',
                    'is_active' => true
                ],
                [
                    'name' => 'Training Room', 
                    'type' => 'training', 
                    'capacity' => 25, 
                    'facilities' => 'Computers (25 units), Projector, Smart Board, WiFi, Air Conditioning', 
                    'location' => '3rd Floor, Building B',
                    'is_active' => true
                ],
                [
                    'name' => 'Executive Boardroom', 
                    'type' => 'conference', 
                    'capacity' => 15, 
                    'facilities' => 'Video Conference, Premium Seating, Catering Available, Sound System', 
                    'location' => '5th Floor, Building A',
                    'is_active' => true
                ],
                [
                    'name' => 'Small Meeting Pod', 
                    'type' => 'meeting', 
                    'capacity' => 4, 
                    'facilities' => 'TV, Whiteboard, Phone', 
                    'location' => '1st Floor, Building C',
                    'is_active' => true
                ],
                [
                    'name' => 'Lecture Hall', 
                    'type' => 'classroom', 
                    'capacity' => 100, 
                    'facilities' => 'Stage, Projector, Sound System, Microphones', 
                    'location' => 'Ground Floor, Building D',
                    'is_active' => true
                ],
            ];
            
            foreach ($rooms as $room) {
                Room::create($room);
            }
        }
        
        // Create example reservations
        $this->call(ReservationSeeder::class);
    }
}
