<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \App\Models\Event::create([
            'title' => 'Laravel Super Summit',
            'description' => 'An amazing event for Laravel developers.',
            'event_date' => now()->addDays(30),
            'ticket_price' => 50.00,
            'total_tickets' => 10,
            'available_tickets' => 10,
            'created_by' => $user->id,
        ]);

        \App\Models\FraudSetting::create([
            'key' => 'max_velocity_per_hour',
            'value' => '5',
        ]);
    }
}
