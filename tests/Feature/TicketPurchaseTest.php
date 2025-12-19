<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use App\Models\FraudSetting;
use App\Models\BlacklistedIp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TicketPurchaseTest extends TestCase
{
use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

    }

    public function test_user_can_purchase_ticket_successfully()
    {
        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Test Event',
            'description' => 'Desc',
            'event_date' => now()->addDays(5),
            'ticket_price' => 50,
            'total_tickets' => 100,
            'available_tickets' => 100,
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->postJson("/api/events/{$event->id}/purchase", [
            'quantity' => 1,
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('message', 'Ticket purchased successfully');
        
        $this->assertDatabaseHas('tickets', [
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_velocity_limit_exceeded()
    {
        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Test Event',
            'description' => 'Desc',
            'event_date' => now()->addDays(5),
            'ticket_price' => 50,
            'total_tickets' => 100,
            'available_tickets' => 100,
            'created_by' => $user->id,
        ]);


        FraudSetting::create(['key' => 'max_velocity_per_hour', 'value' => '5']);


        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($user)->postJson("/api/events/{$event->id}/purchase", ['quantity' => 1])
                 ->assertStatus(201);
        }


        $response = $this->actingAs($user)->postJson("/api/events/{$event->id}/purchase", ['quantity' => 1]);

        $response->assertStatus(403)
                 ->assertJsonFragment(['message' => 'Fraud check failed: Transaction limit exceeded (Max 5/hr)']);
    }

    public function test_blacklisted_ip_cannot_purchase()
    {
        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Test Event',
            'description' => 'Desc',
            'event_date' => now()->addDays(5),
            'ticket_price' => 50,
            'total_tickets' => 100,
            'available_tickets' => 100,
            'created_by' => $user->id,
        ]);

        $blacklistedIp = '123.45.67.89';
        BlacklistedIp::create(['ip_address' => $blacklistedIp]);


        $response = $this->actingAs($user)
                         ->withServerVariables(['REMOTE_ADDR' => $blacklistedIp])
                         ->postJson("/api/events/{$event->id}/purchase", ['quantity' => 1]);

        $response->assertStatus(403)
                 ->assertJsonFragment(['message' => 'Fraud check failed: IP Address is blacklisted (DB)']);
    }
}
