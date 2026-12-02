<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorChallengeTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmed_2fa_user_is_redirected_to_challenge(): void
    {
        $user = $this->createConfirmedTwoFactorUser();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecurePassword123!',
        ]);

        $response->assertRedirect('/two-factor-challenge');
        $response->assertSessionHas('login.id', $user->id);
        $this->assertGuest();

        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_pending_2fa_user_can_view_challenge_without_authentication(): void
    {
        $user = $this->createConfirmedTwoFactorUser();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecurePassword123!',
        ]);

        $this->get('/two-factor-challenge')
            ->assertOk()
            ->assertViewIs('auth.two-factor-challenge');
    }

    public function test_valid_totp_completes_login(): void
    {
        $this->freezeTime();
        $user = $this->createConfirmedTwoFactorUser();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecurePassword123!',
        ]);

        $secret = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
        $code = (new Google2FA)->getCurrentOtp($secret);

        $response = $this->post('/two-factor-challenge', ['code' => $code]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk();
    }

    public function test_invalid_totp_does_not_authenticate(): void
    {
        $user = $this->createConfirmedTwoFactorUser();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecurePassword123!',
        ]);

        $response = $this->post('/two-factor-challenge', ['code' => '000000']);

        $response->assertRedirect('/two-factor-challenge');
        $response->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_recovery_code_is_single_use(): void
    {
        $user = $this->createConfirmedTwoFactorUser();
        $recoveryCode = $user->recoveryCodes()[0];

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecurePassword123!',
        ]);

        $this->post('/two-factor-challenge', [
            'recovery_code' => $recoveryCode,
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $remainingCodes = $user->fresh()->recoveryCodes();
        $this->assertNotContains($recoveryCode, $remainingCodes);

        $this->post('/logout');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecurePassword123!',
        ]);

        $response = $this->post('/two-factor-challenge', [
            'recovery_code' => $recoveryCode,
        ]);

        $response->assertRedirect('/two-factor-challenge');
        $response->assertSessionHasErrors('recovery_code');
        $this->assertGuest();
    }

    public function test_2fa_challenge_is_rate_limited(): void
    {
        $user = $this->createConfirmedTwoFactorUser();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecurePassword123!',
        ]);

        $response = null;

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $response = $this->post('/two-factor-challenge', ['code' => '000000']);
        }

        $response->assertTooManyRequests();
        $this->assertGuest();
    }

    private function createConfirmedTwoFactorUser(): User
    {
        $secret = (new Google2FA)->generateSecretKey(16);

        return User::factory()->create([
            'email' => 'two-factor@example.com',
            'password' => 'SecurePassword123!',
            'two_factor_secret' => Fortify::currentEncrypter()->encrypt($secret),
            'two_factor_recovery_codes' => Fortify::currentEncrypter()->encrypt(json_encode([
                'RECOVERY-ONE',
                'RECOVERY-TWO',
                'RECOVERY-THREE',
            ])),
            'two_factor_confirmed_at' => now(),
        ]);
    }
}
