<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@hotel.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'Regular User',
            'email' => 'user@hotel.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Room Types
        $standard = RoomType::create([
            'type_name' => 'Standard Room',
            'description' => 'Comfortable basic room',
            'base_price' => 500000,
        ]);

        $deluxe = RoomType::create([
            'type_name' => 'Deluxe Room',
            'description' => 'Spacious room with city view',
            'base_price' => 900000,
        ]);
        
        $suite = RoomType::create([
            'type_name' => 'Executive Suite',
            'description' => 'Luxury suite with living area',
            'base_price' => 1500000,
        ]);

        // Rooms
        Room::create([
            'room_number' => '101',
            'room_type_id' => $standard->id,
            'description' => 'Near lobby',
            'price_per_night' => 500000,
            'status' => 'available',
        ]);

         Room::create([
            'room_number' => '102',
            'room_type_id' => $standard->id,
            'description' => 'Quiet corner',
            'price_per_night' => 500000,
            'status' => 'available',
        ]);

        Room::create([
            'room_number' => '201',
            'room_type_id' => $deluxe->id,
            'description' => 'Upper floor',
            'price_per_night' => 900000,
            'status' => 'available',
        ]);
        
         Room::create([
            'room_number' => '301',
            'room_type_id' => $suite->id,
            'description' => 'Top floor, best view',
            'price_per_night' => 1500000,
            'status' => 'available',
        ]);
    }
}
