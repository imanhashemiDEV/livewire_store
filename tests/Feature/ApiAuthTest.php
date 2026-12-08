<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_an_api_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'API User',
            'mobile' => '09123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.mobile', '09123456789')
            ->assertJsonStructure(['user', 'token'])
            ->assertJsonMissingPath('user.password');

        $this->assertDatabaseHas('users', ['mobile' => '09123456789']);
    }

    public function test_user_can_login_view_their_profile_and_logout(): void
    {
        $user = User::factory()->create([
            'mobile' => '09123456789',
            'password' => 'password123',
        ]);

        $login = $this->postJson('/api/login', [
            'mobile' => '09123456789',
            'password' => 'password123',
        ]);

        $login->assertOk()->assertJsonPath('user.mobile', $user->mobile);
        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('mobile', $user->mobile);

        $this->withToken($token)->postJson('/api/logout')->assertNoContent();

        $this->assertDatabaseMissing('personal_access_tokens', ['tokenable_id' => $user->id]);

        Auth::forgetGuards();

        $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'mobile' => '09123456789',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'mobile' => '09123456789',
            'password' => 'wrong-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('mobile');
    }

    public function test_inactive_users_cannot_login(): void
    {
        User::factory()->create([
            'mobile' => '09123456789',
            'password' => 'password123',
            'is_active' => false,
        ]);

        $this->postJson('/api/login', [
            'mobile' => '09123456789',
            'password' => 'password123',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('mobile');
    }
}
