<?php

namespace Tests\Feature;

use App\Models\GlampingUnit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffUnitManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_bisa_menambah_unit_glamping_baru_dan_fasilitas_tersimpan_sebagai_array(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->post(route('staff.unit.store'), [
            'name' => 'Royal Safari Tent',
            'category' => 'Family/Rombongan',
            'capacity' => '4-6 Dewasa',
            'stock_total' => 4,
            'price_per_night' => 850000,
            'facilities_text' => "King Bed\nPrivate Jacuzzi\nBreakfast 4 Pax",
            'description' => 'Tenda luas untuk keluarga besar.',
            'is_active' => '1',
        ])->assertRedirect(route('staff.unit.index'));

        $unit = GlampingUnit::where('name', 'Royal Safari Tent')->first();
        $this->assertNotNull($unit);
        $this->assertEquals(['King Bed', 'Private Jacuzzi', 'Breakfast 4 Pax'], $unit->facilities);
        $this->assertDatabaseHas('staff_audit_logs', ['action' => 'unit.create']);
    }

    public function test_staff_ditolak_jika_menurunkan_stok_di_bawah_pemakaian_booking_aktif(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $unit = $this->createUnit(['stock_total' => 5]);

        // Ada booking aktif 3 unit pada 10 hari ke depan
        $this->createBooking($unit, [
            'check_in_date' => today()->addDays(10)->toDateString(),
            'check_out_date' => today()->addDays(12)->toDateString(),
            'unit_qty' => 3,
            'status' => 'confirmed',
        ]);

        // Coba turunkan stok_total menjadi 2 (< 3)
        $this->actingAs($staff)->put(route('staff.unit.update', $unit), [
            'name' => $unit->name,
            'category' => $unit->category,
            'capacity' => $unit->capacity,
            'stock_total' => 2,
            'price_per_night' => $unit->price_per_night,
            'facilities_text' => 'WiFi',
            'is_active' => '1',
        ])->assertSessionHasErrors(['stock_total']);

        $this->assertEquals(5, $unit->fresh()->stock_total);
    }

    public function test_unit_yang_memiliki_riwayat_booking_tidak_bisa_dihapus(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $unit = $this->createUnit();
        $this->createBooking($unit);

        $this->actingAs($staff)
            ->delete(route('staff.unit.destroy', $unit))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('glamping_units', ['id' => $unit->id]);
    }
}