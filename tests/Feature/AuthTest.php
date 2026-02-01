<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_for_valid_credentials(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->postJson('api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
            'device_name' => 'test-device',
        ])
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure(['token']);
    }

    public function test_login_returns_validation_errors_for_invalid_credentials(): void
    {
        User::factory()->create(['email' => 'user@example.com']);

        $this->postJson('api/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
            'device_name' => 'test-device',
        ])
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonStructure(['message', 'errors' => ['email']]);
    }

    public function test_login_requires_email_password_and_device_name(): void
    {
        $this->postJson('api/login', [])
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['email', 'password', 'device_name']);
    }
}
