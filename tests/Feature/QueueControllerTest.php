<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueueControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_antrean_pro_ui(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Panel Admin Antrean Pro');
        $response->assertSee('Antrean Pro');
    }

    public function test_register_and_login_flow(): void
    {
        $weakPassResponse = $this->postJson('/api/register', [
            'email' => 'weak@example.com',
            'password' => '123',
        ]);
        $weakPassResponse->assertStatus(422);

        $registerResponse = $this->postJson('/api/register', [
            'email' => 'Operator@Example.com',
            'password' => 'secret123',
        ]);

        $registerResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $duplicateResponse = $this->postJson('/api/register', [
            'email' => 'operator@example.com',
            'password' => 'secret123',
        ]);

        $duplicateResponse->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Email sudah terdaftar!',
            ]);

        $loginSuccess = $this->postJson('/api/login', [
            'email' => 'OPERATOR@example.com',
            'password' => 'secret123',
        ]);

        $loginSuccess->assertStatus(200)
            ->assertJson([
                'success' => true,
                'email' => 'operator@example.com',
            ]);
        $this->assertAuthenticated();

        $loginFail = $this->postJson('/api/login', [
            'email' => 'operator@example.com',
            'password' => 'wrong-pass',
        ]);

        $loginFail->assertStatus(200)
            ->assertJson(['success' => false]);
    }

    public function test_unauthenticated_requests_to_protected_endpoints_are_rejected(): void
    {
        $this->getJson('/api/latest-number?prefix=A')->assertStatus(401);
        $this->postJson('/api/next-queue', ['prefix' => 'A'])->assertStatus(401);
        $this->postJson('/api/clear-data')->assertStatus(401);
        $this->postJson('/api/logout')->assertStatus(401);
    }

    public function test_authenticated_queue_counter_dashboard_and_idor_isolation(): void
    {
        $user1 = User::create([
            'name' => 'kasir1',
            'email' => 'kasir@resto.com',
            'password' => 'secret123',
        ]);
        $user2 = User::create([
            'name' => 'kasir2',
            'email' => 'kasir2@resto.com',
            'password' => 'secret123',
        ]);

        $this->actingAs($user2)
            ->postJson('/api/next-queue', ['prefix' => 'A'])
            ->assertStatus(200)
            ->assertJson(['number' => 1, 'formatted' => 'A001']);

        $this->actingAs($user1);

        $this->getJson('/api/latest-number?prefix=A')
            ->assertStatus(200)
            ->assertJson(['number' => 0]);

        $this->get('/api/dashboard?email=' . urlencode($user1->email))
            ->assertStatus(200)
            ->assertContent('{}');

        $this->postJson('/api/next-queue', ['prefix' => '<script>'])
            ->assertStatus(422);

        $this->postJson('/api/next-queue', ['prefix' => 'A'])
            ->assertStatus(200)
            ->assertJson(['number' => 1, 'formatted' => 'A001']);

        $this->postJson('/api/next-queue', ['prefix' => 'A'])
            ->assertStatus(200)
            ->assertJson(['number' => 2, 'formatted' => 'A002']);

        $this->postJson('/api/next-queue', ['prefix' => 'B'])
            ->assertStatus(200)
            ->assertJson(['number' => 1, 'formatted' => 'B001']);

        $this->getJson('/api/latest-number?prefix=A')
            ->assertStatus(200)
            ->assertJson(['number' => 2]);

        $this->getJson('/api/dashboard?email=' . urlencode($user1->email))
            ->assertStatus(200)
            ->assertExactJson([
                'A' => 'A002',
                'B' => 'B001',
            ]);

        // Clear only prefix A; prefix B must remain intact
        $this->postJson('/api/clear-data', ['prefix' => 'A'])
            ->assertStatus(200)
            ->assertJson(['success' => true, 'prefix' => 'A']);

        $this->getJson('/api/latest-number?prefix=A')
            ->assertStatus(200)
            ->assertJson(['number' => 0]);

        $this->getJson('/api/dashboard?email=' . urlencode($user1->email))
            ->assertStatus(200)
            ->assertExactJson([
                'B' => 'B001',
            ]);

        // Invalid prefix is rejected
        $this->postJson('/api/clear-data', ['prefix' => '<script>'])
            ->assertStatus(422);

        // Even if user1 sends user2's email in payload, server ignores it and only clears user1's data
        $this->postJson('/api/clear-data', ['email' => $user2->email])
            ->assertStatus(200)
            ->assertJson(['success' => true, 'prefix' => null]);

        $this->get('/api/dashboard?email=' . urlencode($user1->email))
            ->assertStatus(200)
            ->assertContent('{}');

        $this->getJson('/api/dashboard?email=' . urlencode($user2->email))
            ->assertStatus(200)
            ->assertExactJson(['A' => 'A001']);

        $this->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJson(['success' => true]);
        $this->assertGuest();
    }
}
