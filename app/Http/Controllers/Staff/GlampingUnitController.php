<?php

// [Anggota 4] CRUD unit glamping (jenis kamar/tenda, kategori, stok, tarif)

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GlampingUnitRequest;
use App\Models\Booking;
use App\Models\GlampingUnit;
use App\Models\StaffAuditLog;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GlampingUnitController extends Controller
{
    public function index(ReservationService $reservation): View
    {
        $units = GlampingUnit::withCount(['bookings as active_bookings_count' => fn ($q) => $q->active()])
            ->orderBy('price_per_night')
            ->get()
            ->each(fn ($u) => $u->remaining_today = $reservation->remainingStock($u, today(), today()->addDay()));

        return view('staff.unit.index', compact('units'));
    }

    public function create(): View
    {
        return view('staff.unit.form', ['unit' => new GlampingUnit(['is_active' => true, 'stock_total' => 1])]);
    }

    public function store(GlampingUnitRequest $request): RedirectResponse
    {
        $unit = GlampingUnit::create($request->validated() + ['slug' => $this->slug($request->name)]);

        StaffAuditLog::record('unit.create', sprintf('Menambahkan unit "%s" (%s), stok %d, tarif %s/malam.',
            $unit->name, $unit->category, $unit->stock_total, rupiah($unit->price_per_night)));

        return redirect()->route('staff.unit.index')->with('success', 'Unit glamping berhasil ditambahkan.');
    }

    public function edit(GlampingUnit $unit): View
    {
        return view('staff.unit.form', compact('unit'));
    }

    public function update(GlampingUnitRequest $request, GlampingUnit $unit, ReservationService $reservation): RedirectResponse
    {
        // Stok baru tidak boleh lebih kecil dari pemakaian tertinggi 90 hari ke depan
        $usage = $reservation->usagePerNight($unit, today(), today()->addDays(90));
        $peak = empty($usage) ? 0 : max($usage);
        if ($request->stock_total < $peak) {
            return back()->withInput()->withErrors(['stock_total' => "Stok tidak boleh kurang dari {$peak} karena sudah ada booking aktif sebanyak itu dalam 90 hari ke depan."]);
        }

        $before = $unit->only(['name', 'stock_total', 'price_per_night', 'category', 'is_active']);
        $unit->update($request->validated() + ['slug' => $unit->name === $request->name ? $unit->slug : $this->slug($request->name, $unit->id)]);

        // Ringkas perubahan penting untuk audit log
        $changes = [];
        if ($before['stock_total'] != $unit->stock_total) {
            $changes[] = "stok {$before['stock_total']} → {$unit->stock_total}";
        }
        if ($before['price_per_night'] != $unit->price_per_night) {
            $changes[] = 'tarif '.rupiah($before['price_per_night']).' → '.rupiah($unit->price_per_night);
        }
        if ($before['category'] !== $unit->category) {
            $changes[] = "kategori {$before['category']} → {$unit->category}";
        }
        if ($before['is_active'] !== $unit->is_active) {
            $changes[] = $unit->is_active ? 'diaktifkan' : 'dinonaktifkan';
        }
        StaffAuditLog::record('unit.update', sprintf('Mengubah unit "%s"%s.', $unit->name, $changes ? ': '.implode(', ', $changes) : ' (detail/fasilitas)'));

        return redirect()->route('staff.unit.index')->with('success', 'Unit glamping berhasil diperbarui.');
    }

    public function destroy(GlampingUnit $unit): RedirectResponse
    {
        if (Booking::where('glamping_unit_id', $unit->id)->exists()) {
            return back()->with('error', "Unit \"{$unit->name}\" memiliki riwayat booking sehingga tidak bisa dihapus. Nonaktifkan saja melalui menu Edit.");
        }

        $name = $unit->name;
        $unit->delete();
        StaffAuditLog::record('unit.delete', "Menghapus unit \"{$name}\".");

        return back()->with('success', 'Unit glamping dihapus.');
    }

    private function slug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;
        while (GlampingUnit::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
