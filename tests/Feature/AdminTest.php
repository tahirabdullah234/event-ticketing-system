<?php

namespace Tests\Feature;

use App\Models\BlacklistedIp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_blacklist_ip()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->postJson('/api/admin/blacklist', [
            'ip_address' => '1.2.3.4',
        ]);

        $response->assertStatus(201)
                 ->assertJson(['message' => 'IP Address blacklisted successfully']);

        $this->assertDatabaseHas('blacklisted_ips', ['ip_address' => '1.2.3.4']);
    }

    public function test_admin_can_unblacklist_ip()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        BlacklistedIp::create(['ip_address' => '1.2.3.4']);

        $response = $this->deleteJson('/api/admin/blacklist/1.2.3.4');

        $response->assertStatus(200)
                 ->assertJson(['message' => 'IP removed from blacklist']);

        $this->assertDatabaseMissing('blacklisted_ips', ['ip_address' => '1.2.3.4']);
    }

    public function test_admin_can_view_fraud_logs()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->getJson('/api/admin/fraud-logs');

        $response->assertStatus(200);
    }
}
