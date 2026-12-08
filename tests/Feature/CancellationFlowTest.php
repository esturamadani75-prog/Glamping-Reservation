<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancellationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_pemilik_booking_bisa_mengajukan_pembatalan_dan_estimasi_refund_tersimpan(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $unit = $this->createUnit(['price_per_night' => 600000]);
        $booking = $this->createBooking($unit, [
            'user_id' => $user->id,
            'guest_email' => $user->email,
            'check_in_date' => today()->addDays(6)->toDateString(),
            'check_out_date' => today()->addDays(7)->toDateString(),
            'has_insurance' => true,
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($user)->post(route('user.cancel.store', $booking), [
            'reason' => 'Perubahan jadwal kerja mendadak dari kantor.',
            'agree' => '1',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('cancellations', [
            'booking_id' => $booking->id,
            'refund_percentage' => 100,
            'refund_amount' => 600000,
            'status' => 'pending',
        ]);
    }

    public function test_user_dilarang_mengajukan_pembatalan_untuk_booking_milik_orang_lain(): void
    {
        $pemilik = User::factory()->create(['role' => 'user', 'email' => 'pemilik@example.com']);
        $penyusup = User::factory()->create(['role' => 'user', 'email' => 'penyusup@example.com']);
        $unit = $this->createUnit();
        $booking = $this->createBooking($unit, [
            'user_id' => $pemilik->id,
            'guest_email' => $pemilik->email,
        ]);

        $this->actingAs($penyusup)
            ->post(route('user.cancel.store', $booking), [
                'reason' => 'Coba membatalkan reservasi milik akun lain.',
                'agree' => '1',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('cancellations', 0);
    }

    public function test_staff_menyetujui_pembatalan_mengembalikan_stok_unit_dan_mencatat_audit_log(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $unit = $this->createUnit(['stock_total' => 2]);
        $checkIn = today()->addDays(5)->toDateString();
        $checkOut = today()->addDays(7)->toDateString();

        $booking = $this->createBooking($unit, [
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'unit_qty' => 2,
            'status' => 'confirmed',
        ]);
        $cancellation = $this->createCancellation($booking);

        // Sebelum disetujui, sisa stok = 0
        $service = app(ReservationService::class);
        $this->assertEquals(0, $service->remainingStock($unit, $checkIn, $checkOut));

        $this->actingAs($staff)
            ->patch(route('staff.pembatalan.process', $cancellation), [
                'decision' => 'approve',
                'staff_note' => 'Dokumen pendukung valid.',
            ])
            ->assertRedirect(route('staff.pembatalan.index'));

        $this->assertDatabaseHas('cancellations', [
            'id' => $cancellation->id,
            'status' => 'approved',
            'processed_by' => $staff->id,
        ]);
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
        $this->assertDatabaseHas('staff_audit_logs', [
            'user_id' => $staff->id,
            'action' => 'cancellation.approve',
        ]);

        // Setelah disetujui, sisa stok otomatis kembali menjadi 2
        $this->assertEquals(2, $service->remainingStock($unit, $checkIn, $checkOut));
    }

    public function test_staff_menolak_pembatalan_membuat_booking_tetap_confirmed(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $unit = $this->createUnit();
        $booking = $this->createBooking($unit, ['status' => 'confirmed']);
        $cancellation = $this->createCancellation($booking);

        $this->actingAs($staff)
            ->patch(route('staff.pembatalan.process', $cancellation), [
                'decision' => 'reject',
                'staff_note' => 'Alasan tidak memenuhi syarat.',
            ])
            ->assertRedirect(route('staff.pembatalan.index'));

        $this->assertDatabaseHas('cancellations', [
            'id' => $cancellation->id,
            'status' => 'rejected',
        ]);
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);
    }
}