<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_baru_bisa_register_dan_masuk_ke_dashboard_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Estu Setyoadi',
            'email' => 'estu@example.com',
            'phone' => '081234567890',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'estu@example.com',
            'role' => 'user',
        ]);
    }

    public function test_login_mengarahkan_ke_dashboard_sesuai_role(): void
    {
        $user = User::factory()->create(['role' => 'user', 'password' => 'Password123']);
        $staff = User::factory()->create(['role' => 'staff', 'password' => 'Password123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'Password123'])
            ->assertRedirect(route('user.dashboard'));

        $this->post('/logout');

        $this->post('/login', ['email' => $staff->email, 'password' => 'Password123'])
            ->assertRedirect(route('staff.dashboard'));
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $user = User::factory()->create(['password' => 'Password123']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SalahPassword99',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_guest_diarahkan_ke_login_saat_mengakses_halaman_terproteksi(): void
    {
        $this->get('/akun')->assertRedirect(route('login'));
        $this->get('/staff')->assertRedirect(route('login'));
        $this->get('/admin/akun')->assertRedirect(route('login'));
    }

    public function test_user_biasa_dilarang_mengakses_panel_staff_dan_admin(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/akun')->assertOk();
        $this->actingAs($user)->get('/staff')->assertForbidden();
        $this->actingAs($user)->get('/admin/akun')->assertForbidden();
    }

    public function test_staff_bisa_akses_panel_staff_tapi_dilarang_akses_panel_admin(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get('/staff')->assertOk();
        $this->actingAs($staff)->get('/admin/akun')->assertForbidden();
        $this->actingAs($staff)->get('/admin/audit-log')->assertForbidden();
    }

    public function test_admin_bisa_mengakses_panel_staff_dan_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/staff')->assertOk();
        $this->actingAs($admin)->get('/admin/akun')->assertOk();
        $this->actingAs($admin)->get('/admin/audit-log')->assertOk();
    }
}