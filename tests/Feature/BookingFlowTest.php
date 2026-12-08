<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoint_cek_ketersediaan_menghitung_harga_dan_sisa_stok_dengan_benar(): void
    {
        $unit = $this->createUnit(['stock_total' => 4, 'price_per_night' => 300000]);
        $checkIn = today()->addDays(3)->toDateString();
        $checkOut = today()->addDays(5)->toDateString();

        $this->createBooking($unit, [
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'unit_qty' => 1,
            'status' => 'confirmed',
        ]);

        $response = $this->getJson(route('booking.availability', [
            'unit' => $unit->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'qty' => 2,
            'insurance' => 1,
        ]));

        $response->assertOk()->assertJson([
            'remaining' => 3,
            'nights' => 2,
            'room_total' => 1200000, // 300.000 * 2 unit * 2 malam
            'insurance_fee' => 50000,
            'total_price' => 1250000,
        ]);
    }

    public function test_tamu_bisa_membuat_reservasi_dan_menyelesaikan_pembayaran_sandbox(): void
    {
        $unit = $this->createUnit(['stock_total' => 3, 'price_per_night' => 500000]);
        $checkIn = today()->addDays(2)->toDateString();
        $checkOut = today()->addDays(4)->toDateString();

        $response = $this->post('/reservasi', [
            'glamping_unit_id' => $unit->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'unit_qty' => 2,
            'guest_name' => 'Raka Pratama',
            'guest_email' => 'raka@example.com',
            'guest_phone' => '081298765432',
            'has_insurance' => '1',
        ]);

        $this->assertDatabaseHas('bookings', [
            'guest_email' => 'raka@example.com',
            'unit_qty' => 2,
            'room_total' => 2000000,
            'insurance_fee' => 50000,
            'total_price' => 2050000,
            'status' => 'pending',
        ]);

        $booking = \App\Models\Booking::first();
        $response->assertRedirect(route('booking.payment', $booking));

        // Lakukan pembayaran sandbox (session akses sudah otomatis tersimpan)
        $this->post(route('booking.pay', $booking))
            ->assertRedirect(route('booking.show', $booking));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_sistem_menolak_reservasi_jika_stok_pada_tanggal_tumpang_tindih_penuh(): void
    {
        $unit = $this->createUnit(['stock_total' => 2]);

        // Sudah dibooking 2 unit untuk tgl +5 s/d +8
        $this->createBooking($unit, [
            'check_in_date' => today()->addDays(5)->toDateString(),
            'check_out_date' => today()->addDays(8)->toDateString(),
            'unit_qty' => 2,
            'status' => 'confirmed',
        ]);

        // Coba pesan 1 unit pada tanggal yang bersinggungan (+7 s/d +9)
        $response = $this->post('/reservasi', [
            'glamping_unit_id' => $unit->id,
            'check_in_date' => today()->addDays(7)->toDateString(),
            'check_out_date' => today()->addDays(9)->toDateString(),
            'unit_qty' => 1,
            'guest_name' => 'Siti Aminah',
            'guest_email' => 'siti@example.com',
            'guest_phone' => '081234567890',
        ]);

        $response->assertSessionHasErrors(['unit_qty']);
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_reservasi_tanggal_bersebelahan_saat_checkout_sama_dengan_checkin_diperbolehkan(): void
    {
        $unit = $this->createUnit(['stock_total' => 1]);

        $this->createBooking($unit, [
            'check_in_date' => today()->addDays(2)->toDateString(),
            'check_out_date' => today()->addDays(4)->toDateString(),
            'unit_qty' => 1,
            'status' => 'confirmed',
        ]);

        // Check-in tepat di hari tamu sebelumnya check-out (+4)
        $this->post('/reservasi', [
            'glamping_unit_id' => $unit->id,
            'check_in_date' => today()->addDays(4)->toDateString(),
            'check_out_date' => today()->addDays(6)->toDateString(),
            'unit_qty' => 1,
            'guest_name' => 'Dewi Lestari',
            'guest_email' => 'dewi@example.com',
            'guest_phone' => '081234567890',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_validasi_gagal_jika_lama_menginap_melebihi_14_malam(): void
    {
        $unit = $this->createUnit(['stock_total' => 2]);

        $this->post('/reservasi', [
            'glamping_unit_id' => $unit->id,
            'check_in_date' => today()->addDay()->toDateString(),
            'check_out_date' => today()->addDays(17)->toDateString(), // 16 malam
            'unit_qty' => 1,
            'guest_name' => 'Andi Wijaya',
            'guest_email' => 'andi@example.com',
            'guest_phone' => '081234567890',
        ])->assertSessionHasErrors(['check_out_date']);
    }
    
    public function test_cek_booking_dengan_kode_dan_email_valid_membuka_akses_detail_booking(): void
    {
        $unit = $this->createUnit();
        $booking = $this->createBooking($unit, [
            'guest_email' => 'tamu@example.com',
        ]);

        // Sebelum cek booking, akses langsung ditolak 403
        $this->get(route('booking.show', $booking))->assertForbidden();

        // Submit form cek booking
        $this->post('/cek-booking', [
            'booking_code' => strtolower($booking->booking_code), // uji auto-uppercase
            'contact' => 'TAMU@EXAMPLE.COM',
        ])->assertRedirect(route('booking.show', $booking));

        // Sekarang boleh dibuka
        $this->get(route('booking.show', $booking))->assertOk();
    }

    public function test_cek_booking_gagal_jika_email_tidak_cocok(): void
    {
        $unit = $this->createUnit();
        $booking = $this->createBooking($unit, ['guest_email' => 'asli@example.com']);

        $this->post('/cek-booking', [
            'booking_code' => $booking->booking_code,
            'contact' => 'palsu@example.com',
        ])->assertSessionHas('error');

        $this->get(route('booking.show', $booking))->assertForbidden();
    }
}