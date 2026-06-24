<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@exemplo.com',
        ]);

        $rooms = [
            ['name' => 'Sala Reunião 01', 'capacity' => 10, 'location' => 'Bloco A - 1º andar', 'status' => 'active'],
            ['name' => 'Sala Reunião 02', 'capacity' => 8,  'location' => 'Bloco A - 2º andar', 'status' => 'active'],
            ['name' => 'Auditório',       'capacity' => 80, 'location' => 'Bloco B - Térreo',   'status' => 'active'],
            ['name' => 'Laboratório',     'capacity' => 20, 'location' => 'Bloco C - 1º andar', 'status' => 'active'],
        ];

        foreach ($rooms as $roomData) {
            Room::create($roomData);
        }

        Reservation::create([
            'user_id'        => $user->id,
            'room_id'        => 1,
            'start_datetime' => now()->addDay()->setTime(9, 0),
            'end_datetime'   => now()->addDay()->setTime(11, 0),
            'status'         => 'confirmed',
            'notes'          => 'Reunião de planejamento',
        ]);

        Reservation::create([
            'user_id'        => $user->id,
            'room_id'        => 2,
            'start_datetime' => now()->addDay()->setTime(14, 0),
            'end_datetime'   => now()->addDay()->setTime(16, 0),
            'status'         => 'confirmed',
        ]);
    }
}
