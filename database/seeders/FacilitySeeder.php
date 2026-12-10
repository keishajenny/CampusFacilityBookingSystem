<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Insert sample campus facilities (safe to run more than once).
     */
    public function run(): void
    {
        $facilities = [
            ['name' => 'Main Auditorium', 'location' => 'Building A, Floor 1', 'capacity' => 500, 'description' => 'Auditorium for seminars, graduations and large events. Includes sound system and projector.', 'status' => 'available'],
            ['name' => 'Meeting Room 1', 'location' => 'Building B, Floor 2', 'capacity' => 20, 'description' => 'Air-conditioned meeting room with whiteboard and wide-screen TV.', 'status' => 'available'],
            ['name' => 'Meeting Room 2', 'location' => 'Building B, Floor 2', 'capacity' => 15, 'description' => 'Small meeting room for group discussions.', 'status' => 'available'],
            ['name' => 'Computer Laboratory 1', 'location' => 'Building C, Floor 3', 'capacity' => 40, 'description' => '40 computers, internet access and projector.', 'status' => 'available'],
            ['name' => 'Network Laboratory', 'location' => 'Building C, Floor 3', 'capacity' => 30, 'description' => 'Laboratory for computer network practicums.', 'status' => 'unavailable'],
            ['name' => 'Classroom 201', 'location' => 'Building D, Floor 2', 'capacity' => 50, 'description' => 'Standard classroom with projector.', 'status' => 'available'],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
