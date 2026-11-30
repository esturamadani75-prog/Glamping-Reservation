<?php

// [Anggota 4] Tabel seluruh transaksi + detail + tandai selesai (check-out)

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GlampingUnit;
use App\Models\StaffAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with('unit')
            ->when($request->q, function ($q, $term) {
                $q->where(fn ($w) => $w->where('booking_code', 'like', "%{$term}%")
                    ->orWhere('guest_name', 'like', "%{$term}%")
                    ->orWhere('guest_email', 'like', "%{$term}%"));
            })
            ->when(in_array($request->status, Booking::STATUSES, true), fn ($q) => $q->where('status', $request->status))
            ->when($request->unit, fn ($q, $unit) => $q->where('glamping_unit_id', $unit))
            ->when($request->from, fn ($q, $from) => $q->whereDate('check_in_date', '>=', $from))
            ->when($request->to, fn ($q, $to) => $q->whereDate('check_in_date', '<=', $to))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('staff.transaksi.index', [
            'bookings' => $bookings,
            'units' => GlampingUnit::orderBy('name')->get(),
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load('unit', 'user', 'cancellations.processor');

        return view('staff.transaksi.show', compact('booking'));
    }

    /** Tandai tamu sudah check-out -> status completed. */
    public function complete(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Hanya booking terkonfirmasi yang dapat ditandai selesai.');
        }

        $booking->update(['status' => 'completed']);
        StaffAuditLog::record('booking.complete', "Menandai booking {$booking->booking_code} ({$booking->guest_name}) selesai / check-out.");

        return back()->with('success', "Booking {$booking->booking_code} ditandai selesai.");
    }
}
