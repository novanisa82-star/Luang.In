<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLoginCaptchaTest extends TestCase
{
    use RefreshDatabase;

    private function createSuperadmin(): User
    {
        return User::create([
            'name' => 'Superadmin LuangIn',
            'email' => 'superadmin@luangin.com',
            'whatsapp' => '081234567891',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
        ]);
    }

    public function test_captcha_appears_after_three_failed_login_attempts_and_blocks_without_valid_captcha(): void
    {
        $admin = $this->createSuperadmin();

        // Awalnya belum ada CAPTCHA
        $this->get('/login')
            ->assertOk()
            ->assertDontSee('login-captcha-canvas');

        // Percobaan 1: password salah
        $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'salah-1',
        ])->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('login-captcha-canvas');

        // Percobaan 2: email salah
        $this->from('/login')->post('/login', [
            'email' => 'tidakada@luangin.com',
            'password' => 'salah-2',
        ])->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('login-captcha-canvas');

        // Percobaan 3: password salah -> CAPTCHA harus muncul
        $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'salah-3',
        ])->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertSee('login-captcha-canvas')
            ->assertSee('name="captcha"', false);

        // Percobaan 4 tanpa CAPTCHA walau password benar harus ditolak
        $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('captcha');

        $this->assertGuest();

        // Percobaan 5 dengan CAPTCHA salah walau password benar harus ditolak
        $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
            'captcha' => 'ZZZZZ',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('captcha');

        $this->assertGuest();

        // Refresh CAPTCHA via endpoint & login dengan CAPTCHA benar (case-insensitive)
        $refreshResponse = $this->getJson('/login/captcha')->assertOk();
        $code = $refreshResponse->json('captcha_code');
        $this->assertSame(5, strlen($code));

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
            'captcha' => strtolower($code),
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);

        // Setelah berhasil login dan logout, counter percobaan direset (tidak muncul CAPTCHA lagi)
        $this->post('/logout')->assertRedirect('/');
        $this->get('/login')
            ->assertOk()
            ->assertDontSee('login-captcha-canvas');
    }
}
