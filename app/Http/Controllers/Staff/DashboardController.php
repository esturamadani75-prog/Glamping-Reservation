<?php

// [Anggota 4] Dashboard staff: check-in hari ini, pembatalan pending, pendapatan, transaksi terbaru

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\GlampingUnit;
use App\Services\ReservationService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ReservationService $reservation): View
    {
        $todayCheckIns = Booking::with('unit')
            ->whereDate('check_in_date', today())
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('guest_name')
            ->get();

        $todayCheckOuts = Booking::whereDate('check_out_date', today())->where('status', 'confirmed')->count();

        $paid = Booking::whereIn('status', ['confirmed', 'completed']);
        $refunded = Cancellation::where('status', 'approved')->sum('refund_amount');
        // pendapatan booking yang dibatalkan tetap masuk, lalu dikurangi refund
        $revenueAll = Booking::whereNotNull('paid_at')->sum('total_price') - $refunded;

        $stats = [
            'checkins' => $todayCheckIns->sum('unit_qty'),
            'checkouts' => $todayCheckOuts,
            'pending_cancel' => Cancellation::where('status', 'pending')->count(),
            'pending_payment' => Booking::where('status', 'pending')->count(),
            'revenue_month' => (clone $paid)->whereNotNull('paid_at')->where('paid_at', '>=', now()->startOfMonth())->sum('total_price'),
            'revenue_all' => $revenueAll,
            'refunded' => $refunded,
        ];

        // Ketersediaan hari ini per unit
        $availability = GlampingUnit::orderBy('price_per_night')->get()->map(fn ($u) => [
            'unit' => $u,
            'remaining' => $reservation->remainingStock($u, today(), today()->addDay()),
        ]);

        $latest = Booking::with('unit')->latest()->take(10)->get();
        $pendingCancellations = Cancellation::with('booking.unit')->where('status', 'pending')->oldest()->take(5)->get();

        return view('staff.dashboard', compact('todayCheckIns', 'stats', 'availability', 'latest', 'pendingCancellations'));
    }
}
