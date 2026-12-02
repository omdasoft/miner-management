<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_confirmation_is_required_to_enable_2fa(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/user/two-factor-authentication');

        $response->assertRedirect('/user/confirm-password');
        $this->assertNull($user->fresh()->two_factor_secret);
    }

    public function test_user_can_enable_and_confirm_2fa(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/user/two-factor-authentication')
            ->assertRedirect();

        $user->refresh();

        $this->assertNotNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_confirmed_at);

        $secret = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
        $code = (new Google2FA)->getCurrentOtp($secret);

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/user/confirmed-two-factor-authentication', ['code' => $code])
            ->assertRedirect();

        $this->assertNotNull($user->fresh()->two_factor_confirmed_at);
        $this->assertTrue($user->fresh()->hasEnabledTwoFactorAuthentication());
    }

    public function test_invalid_totp_cannot_confirm_enrollment(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/user/two-factor-authentication');

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->from('/security')
            ->post('/user/confirmed-two-factor-authentication', ['code' => '000000'])
            ->assertRedirect('/security')
            ->assertSessionHasErrors('code', null, 'confirmTwoFactorAuthentication');

        $this->assertNull($user->fresh()->two_factor_confirmed_at);
    }

    public function test_totp_secret_is_encrypted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/user/two-factor-authentication');

        $user->refresh();
        $encrypted = $user->getRawOriginal('two_factor_secret');

        $this->assertNotNull($encrypted);
        $this->assertNotSame(Fortify::currentEncrypter()->decrypt($encrypted), $encrypted);
    }

    public function test_user_can_disable_2fa_after_password_confirmation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/user/two-factor-authentication');
        $user->refresh();

        $secret = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
        $code = (new Google2FA)->getCurrentOtp($secret);

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/user/confirmed-two-factor-authentication', ['code' => $code]);

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->delete('/user/two-factor-authentication')
            ->assertRedirect();

        $user->refresh();
        $this->assertNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_recovery_codes);
        $this->assertNull($user->two_factor_confirmed_at);
    }
}
