<?php

namespace Tests\Feature;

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

        $loginFail = $this->postJson('/api/login', [
            'email' => 'operator@example.com',
            'password' => 'wrong-pass',
        ]);

        $loginFail->assertStatus(200)
            ->assertJson(['success' => false]);
    }

    public function test_queue_counter_dashboard_and_clear_data_flow(): void
    {
        $email = 'kasir@resto.com';
        $otherEmail = 'kasir2@resto.com';

        $this->getJson('/api/latest-number?email=' . urlencode($email) . '&prefix=A')
            ->assertStatus(200)
            ->assertJson(['number' => 0]);

        $this->get('/api/dashboard?email=' . urlencode($email))
            ->assertStatus(200)
            ->assertContent('{}');

        $this->postJson('/api/next-queue', ['email' => $email, 'prefix' => 'A'])
            ->assertStatus(200)
            ->assertJson(['number' => 1, 'formatted' => 'A001']);

        $this->postJson('/api/next-queue', ['email' => $email, 'prefix' => 'A'])
            ->assertStatus(200)
            ->assertJson(['number' => 2, 'formatted' => 'A002']);

        $this->postJson('/api/next-queue', ['email' => $email, 'prefix' => 'B'])
            ->assertStatus(200)
            ->assertJson(['number' => 1, 'formatted' => 'B001']);

        $this->postJson('/api/next-queue', ['email' => $otherEmail, 'prefix' => 'A'])
            ->assertStatus(200)
            ->assertJson(['number' => 1, 'formatted' => 'A001']);

        $this->getJson('/api/latest-number?email=' . urlencode($email) . '&prefix=A')
            ->assertStatus(200)
            ->assertJson(['number' => 2]);

        $this->getJson('/api/dashboard?email=' . urlencode($email))
            ->assertStatus(200)
            ->assertExactJson([
                'A' => 'A002',
                'B' => 'B001',
            ]);

        $this->postJson('/api/clear-data', ['email' => $email])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->get('/api/dashboard?email=' . urlencode($email))
            ->assertStatus(200)
            ->assertContent('{}');

        $this->getJson('/api/dashboard?email=' . urlencode($otherEmail))
            ->assertStatus(200)
            ->assertExactJson(['A' => 'A001']);
    }
}
