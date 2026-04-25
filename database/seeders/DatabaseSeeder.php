<?php

namespace Database\Seeders;
use App\Models\rooms;
use App\Models\guests;
use App\Models\reservations;
use App\Models\payments;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create rooms first
    Room::factory(10)->create();

    // 2. Then guests
    Guest::factory(15)->create();

    // 3. Then reservations (needs rooms + guests)
    Reservation::factory(20)->create();

    // 4. Then payments (needs reservations)
    Payment::factory(10)->create();
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
