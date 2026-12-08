<?php

namespace Tests;

use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\GlampingUnit;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    protected function createUnit(array $overrides = []): GlampingUnit
    {
        $name = $overrides['name'] ?? 'Tenda Merapi '.Str::random(4);

        return GlampingUnit::create(array_merge([
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'category' => 'Deluxe',
            'capacity' => '2-4 Dewasa',
            'stock_total' => 5,
            'price_per_night' => 500000,
            'facilities' => ['WiFi', 'Air Panas', 'Sarapan'],
            'description' => 'Unit glamping dengan pemandangan sawah dan Gunung Merapi.',
            'is_active' => true,
        ], $overrides));
    }

    protected function createBooking(GlampingUnit $unit, array $overrides = []): Booking
    {
        $checkIn = $overrides['check_in_date'] ?? today()->addDays(5)->toDateString();
        $checkOut = $overrides['check_out_date'] ?? today()->addDays(7)->toDateString();
        $qty = $overrides['unit_qty'] ?? 1;
        $nights = (int) now()->parse($checkIn)->diffInDays(now()->parse($checkOut));
        $roomTotal = $overrides['room_total'] ?? ($unit->price_per_night * $qty * max(1, $nights));
        $hasInsurance = $overrides['has_insurance'] ?? false;
        $insuranceFee = $overrides['insurance_fee'] ?? ($hasInsurance ? Booking::INSURANCE_FEE : 0);

        return Booking::create(array_merge([
            'booking_code' => Booking::generateCode(),
            'user_id' => null,
            'glamping_unit_id' => $unit->id,
            'guest_name' => 'Budi Santoso',
            'guest_email' => 'budi@example.com',
            'guest_phone' => '081234567890',
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'unit_qty' => $qty,
            'room_total' => $roomTotal,
            'has_insurance' => $hasInsurance,
            'insurance_fee' => $insuranceFee,
            'total_price' => $roomTotal + $insuranceFee,
            'status' => 'confirmed',
            'paid_at' => now(),
        ], $overrides));
    }

    protected function createCancellation(Booking $booking, array $overrides = []): Cancellation
    {
        return Cancellation::create(array_merge([
            'booking_id' => $booking->id,
            'reason' => 'Ada agenda keluarga mendadak yang tidak bisa ditinggalkan.',
            'refund_percentage' => 100,
            'refund_amount' => $booking->room_total,
            'status' => 'pending',
        ], $overrides));
    }
}