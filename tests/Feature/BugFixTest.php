<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugFixTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_purchase_ticket_for_past_event()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $event = Event::forceCreate([
            'title' => 'Past Event',
            'description' => 'Old',
            'event_date' => now()->subDay(),
            'ticket_price' => 10,
            'total_tickets' => 10,
            'available_tickets' => 10,
            'created_by' => $user->id,
        ]);

        $response = $this->postJson("/api/events/{$event->id}/purchase", [
            'quantity' => 1,
        ]);

        $response->assertStatus(400)
                 ->assertJson(['message' => 'Event has already ended']);
    }
}
