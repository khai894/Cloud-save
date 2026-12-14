<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_and_session_secret(): void
    {
        $user = User::factory()->create([
            'email' => 'player@crownofash.test',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'player@crownofash.test',
            'password' => 'secret123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'token',
                    'session_secret',
                    'expires_at',
                    'user' => ['id', 'name', 'email'],
                ],
                'request_id',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 1);
        $tokenRecord = $user->tokens()->first();
        $this->assertNotNull($tokenRecord->session_secret_encrypted);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'player@crownofash.test',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'player@crownofash.test',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401)
            ->assertJsonPath('error.code', 'UNAUTHENTICATED');
    }
}
