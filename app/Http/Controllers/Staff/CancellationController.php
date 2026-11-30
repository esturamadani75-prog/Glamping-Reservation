<?php

// [Anggota 4] Manajemen pembatalan: lihat alasan, Terima / Tolak, catatan refund

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ProcessCancellationRequest;
use App\Models\Cancellation;
use App\Models\StaffAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CancellationController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->status, Cancellation::STATUSES, true) ? $request->status : 'pending';

        $cancellations = Cancellation::with(['booking.unit', 'processor'])
            ->where('status', $status)
            ->orderBy('created_at', $status === 'pending' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

        $counts = Cancellation::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('staff.pembatalan.index', compact('cancellations', 'status', 'counts'));
    }

    public function process(ProcessCancellationRequest $request, Cancellation $cancellation): RedirectResponse
    {
        if ($cancellation->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $booking = $cancellation->booking;
        $approve = $request->decision === 'approve';

        DB::transaction(function () use ($cancellation, $booking, $approve, $request) {
            $cancellation->update([
                'status' => $approve ? 'approved' : 'rejected',
                'staff_note' => $request->staff_note,
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
            ]);

            if ($approve) {
                // Status cancelled -> booking tidak lagi dihitung di ReservationService,
                // sehingga stok unit otomatis tersedia kembali untuk tanggal tersebut.
                $booking->update(['status' => 'cancelled']);

                StaffAuditLog::record('cancellation.approve', sprintf(
                    'Menyetujui pembatalan %s (%s). Refund %d%% = %s. Stok %d unit %s dikembalikan untuk %s s/d %s.%s',
                    $booking->booking_code, $booking->guest_name, $cancellation->refund_percentage, rupiah($cancellation->refund_amount),
                    $booking->unit_qty, $booking->unit->name, tanggal($booking->check_in_date), tanggal($booking->check_out_date),
                    $request->staff_note ? ' Catatan: '.$request->staff_note : ''
                ));
            } else {
                StaffAuditLog::record('cancellation.reject', sprintf(
                    'Menolak pembatalan %s (%s). Catatan: %s',
                    $booking->booking_code, $booking->guest_name, $request->staff_note
                ));
            }
        });

        return redirect()->route('staff.pembatalan.index')->with('success', $approve
            ? "Pembatalan {$booking->booking_code} disetujui. Refund ".rupiah($cancellation->refund_amount).' dicatat & stok dikembalikan.'
            : "Pembatalan {$booking->booking_code} ditolak.");
    }
}
