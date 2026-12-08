<?php

namespace Tests\Feature;

use App\Models\StaffAuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdditionalScenarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_u10_user_bisa_ubah_profil_dan_password_ter_hash(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'password' => 'PasswordLama1',
        ]);

        $this->actingAs($user)->put(route('user.profile.update'), [
            'name' => 'Estu Baru',
            'email' => $user->email,
            'phone' => '081234567899',
        ])->assertSessionHas('success');

        $this->actingAs($user)->put(route('user.password.update'), [
            'current_password' => 'PasswordLama1',
            'password' => 'PasswordBaru2',
            'password_confirmation' => 'PasswordBaru2',
        ])->assertSessionHas('success');

        $user->refresh();
        $this->assertEquals('Estu Baru', $user->name);
        $this->assertTrue(Hash::check('PasswordBaru2', $user->password));
    }

    public function test_s01_dan_s02_staff_tandai_selesai_booking(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $unit = $this->createUnit();

        $pendingBooking = $this->createBooking($unit, ['status' => 'pending', 'paid_at' => null]);
        $confirmedBooking = $this->createBooking($unit, ['status' => 'confirmed']);

        // S-01: Booking pending ditolak
        $this->actingAs($staff)
            ->patch(route('staff.transaksi.complete', $pendingBooking))
            ->assertSessionHas('error');
        $this->assertEquals('pending', $pendingBooking->fresh()->status);

        // S-02: Booking confirmed berhasil menjadi completed
        $this->actingAs($staff)
            ->patch(route('staff.transaksi.complete', $confirmedBooking))
            ->assertSessionHas('success');
        $this->assertEquals('completed', $confirmedBooking->fresh()->status);
        $this->assertDatabaseHas('staff_audit_logs', ['action' => 'booking.complete']);
    }

    public function test_s04_staff_menolak_pembatalan_tanpa_catatan_gagal_validasi(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $unit = $this->createUnit();
        $booking = $this->createBooking($unit);
        $cancellation = $this->createCancellation($booking);

        $this->actingAs($staff)
            ->patch(route('staff.pembatalan.process', $cancellation), [
                'decision' => 'reject',
                'staff_note' => '',
            ])
            ->assertSessionHasErrors(['staff_note']);

        $this->assertEquals('pending', $cancellation->fresh()->status);
    }

    public function test_a02_dan_a03_admin_tambah_staff_dan_validasi_duplikat_atau_role_invalid(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);

        // A-02: Tambah staff valid
        $this->actingAs($admin)->post(route('admin.akun.store'), [
            'name' => 'Staff Baru',
            'email' => 'staffbaru@example.com',
            'phone' => '081234567890',
            'role' => 'staff',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect(route('admin.akun.index'));

        $this->assertDatabaseHas('users', ['email' => 'staffbaru@example.com', 'role' => 'staff']);
        $this->assertDatabaseHas('staff_audit_logs', ['action' => 'user.create']);

        // A-03: Email duplikat & role tidak valid
        $this->actingAs($admin)->post(route('admin.akun.store'), [
            'name' => 'Akun Invalid',
            'email' => 'staffbaru@example.com',
            'role' => 'superadmin',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertSessionHasErrors(['email', 'role']);
    }

    public function test_a04_dan_a05_admin_dilarang_hapus_atau_ubah_role_akun_sendiri(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // A-04: Hapus akun sendiri ditolak
        $this->actingAs($admin)
            ->delete(route('admin.akun.destroy', $admin))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // A-05: Ubah role sendiri ditolak
        $this->actingAs($admin)
            ->put(route('admin.akun.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'staff',
            ])
            ->assertSessionHas('error');
        $this->assertEquals('admin', $admin->fresh()->role);
    }

    public function test_a06_admin_bisa_filter_audit_log(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        StaffAuditLog::create(['user_id' => $staff->id, 'action' => 'unit.create', 'description' => 'Tambah unit A']);
        StaffAuditLog::create(['user_id' => $admin->id, 'action' => 'user.create', 'description' => 'Tambah akun B']);

        $this->actingAs($admin)
            ->get(route('admin.audit.index', ['action' => 'unit', 'user_id' => $staff->id]))
            ->assertOk()
            ->assertViewHas('logs', fn ($logs) => $logs->total() === 1 && $logs->first()->action === 'unit.create');
    }
}