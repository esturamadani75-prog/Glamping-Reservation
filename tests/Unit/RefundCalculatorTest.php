<?php

namespace Tests\Unit;

use App\Services\RefundCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RefundCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_berasuransi_lebih_dari_h_minus_3_dapat_refund_100_persen_biaya_kamar(): void
    {
        $unit = $this->createUnit(['price_per_night' => 500000]);
        $booking = $this->createBooking($unit, [
            'check_in_date' => today()->addDays(5)->toDateString(),
            'check_out_date' => today()->addDays(7)->toDateString(), // 2 malam = 1.000.000
            'has_insurance' => true,
            'insurance_fee' => 50000,
            'total_price' => 1050000,
            'paid_at' => now(),
        ]);

        $estimate = RefundCalculator::estimate($booking, today());

        $this->assertEquals(100, $estimate['percentage']);
        // Biaya asuransi Rp 50.000 tidak ikut di-refund, hanya room_total (1.000.000)
        $this->assertEquals(1000000, $estimate['amount']);
    }

    public function test_booking_berasuransi_tepat_h_minus_3_atau_kurang_dapat_refund_50_persen(): void
    {
        $unit = $this->createUnit(['price_per_night' => 400000]);
        $booking = $this->createBooking($unit, [
            'check_in_date' => today()->addDays(3)->toDateString(),
            'check_out_date' => today()->addDays(4)->toDateString(),
            'has_insurance' => true,
            'paid_at' => now(),
        ]);

        $estimate = RefundCalculator::estimate($booking, today());

        $this->assertEquals(50, $estimate['percentage']);
        $this->assertEquals(200000, $estimate['amount']);
    }

    public function test_booking_tanpa_asuransi_dapat_refund_0_persen(): void
    {
        $unit = $this->createUnit(['price_per_night' => 500000]);
        $booking = $this->createBooking($unit, [
            'check_in_date' => today()->addDays(10)->toDateString(),
            'check_out_date' => today()->addDays(12)->toDateString(),
            'has_insurance' => false,
            'paid_at' => now(),
        ]);

        $estimate = RefundCalculator::estimate($booking, today());

        $this->assertEquals(0, $estimate['percentage']);
        $this->assertEquals(0, $estimate['amount']);
    }

    public function test_booking_belum_dibayar_dapat_refund_0_persen(): void
    {
        $unit = $this->createUnit(['price_per_night' => 500000]);
        $booking = $this->createBooking($unit, [
            'has_insurance' => true,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $estimate = RefundCalculator::estimate($booking, today());

        $this->assertFalse($estimate['paid']);
        $this->assertEquals(0, $estimate['percentage']);
        $this->assertEquals(0, $estimate['amount']);
    }

    public function test_can_cancel_menolak_booking_yang_sudah_lewat_check_in_atau_sudah_ada_pengajuan(): void
    {
        $unit = $this->createUnit();

        $pastBooking = $this->createBooking($unit, [
            'check_in_date' => today()->subDay()->toDateString(),
            'check_out_date' => today()->addDay()->toDateString(),
        ]);
        $this->assertFalse(RefundCalculator::canCancel($pastBooking));

        $activeBooking = $this->createBooking($unit);
        $this->assertTrue(RefundCalculator::canCancel($activeBooking));

        $this->createCancellation($activeBooking, ['status' => 'pending']);
        $this->assertFalse(RefundCalculator::canCancel($activeBooking->fresh()));
    }
}