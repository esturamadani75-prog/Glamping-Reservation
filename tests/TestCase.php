<?php

namespace Tests;

use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\GlampingUnit;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function createUnit(array $overrides = []): GlampingUnit
    {
        return GlampingUnit::create(array_replace([
            'name' => 'Unit Pengujian',
            'slug' => 'unit-test-'.Str::lower(Str::random(12)),
            'category' => 'Standard',
            'capacity' => '2 Dewasa',
            'stock_total' => 5,
            'price_per_night' => 500000,
            'facilities' => ['AC', 'WiFi'],
            'description' => 'Unit untuk pengujian otomatis.',
            'is_active' => true,
        ], $overrides));
    }

    protected function createBooking(GlampingUnit $unit, array $overrides = []): Booking
    {
        $data = array_replace([
            'booking_code' => Booking::generateCode(),
            'user_id' => null,
            'glamping_unit_id' => $unit->id,
            'guest_name' => 'Tamu Pengujian',
            'guest_email' => 'tamu-test@example.com',
            'guest_phone' => '081234567890',
            'check_in_date' => today()->addDays(5)->toDateString(),
            'check_out_date' => today()->addDays(7)->toDateString(),
            'unit_qty' => 1,
            'has_insurance' => false,
            'status' => 'confirmed',
        ], $overrides);

        $nights = (int) Carbon::parse($data['check_in_date'])->diffInDays(Carbon::parse($data['check_out_date']));
        $data['room_total'] = $overrides['room_total'] ?? ($nights * $data['unit_qty'] * $unit->price_per_night);
        $data['insurance_fee'] = $overrides['insurance_fee'] ?? ($data['has_insurance'] ? Booking::INSURANCE_FEE : 0);
        $data['total_price'] = $overrides['total_price'] ?? ($data['room_total'] + $data['insurance_fee']);
        if (!array_key_exists('paid_at', $data)) {
            $data['paid_at'] = $data['status'] === 'pending' ? null : now();
        }

        return Booking::create($data);
    }

    protected function createCancellation(Booking $booking, array $overrides = []): Cancellation
    {
        $percentage = !$booking->paid_at || !$booking->has_insurance ? 0 :
            (today()->diffInDays($booking->check_in_date, false) > 3 ? 100 : 50);
        $percentage = $overrides['refund_percentage'] ?? $percentage;

        return Cancellation::create(array_replace([
            'booking_id' => $booking->id,
            'reason' => 'Perubahan jadwal perjalanan untuk pengujian.',
            'refund_percentage' => $percentage,
            'refund_amount' => (int) round($booking->room_total * $percentage / 100),
            'status' => 'pending',
        ], $overrides));
    }
}
