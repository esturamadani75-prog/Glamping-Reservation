{{-- [Anggota 4] Dashboard staff --}}
@extends('layouts.panel')
@section('title', 'Dashboard')

@section('content')
{{-- Kartu ringkasan --}}
<div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Check-in hari ini</p>
        <p class="mt-2 text-3xl font-bold text-paddy">{{ $stats['checkins'] }} <span class="text-base font-medium text-slate-400">unit</span></p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['checkouts'] }} booking check-out hari ini</p>
    </div>
    <a href="{{ route('staff.pembatalan.index') }}" class="card p-5 transition hover:ring-2 hover:ring-harvest">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pembatalan menunggu</p>
        <p class="mt-2 text-3xl font-bold text-harvest">{{ $stats['pending_cancel'] }}</p>
        <p class="mt-1 text-xs text-slate-500">Perlu persetujuan →</p>
    </a>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pendapatan bulan ini</p>
        <p class="mt-2 text-lg font-bold text-merapi sm:text-2xl">{{ rupiah($stats['revenue_month']) }}</p>
        <p class="mt-1 text-xs text-slate-500">dummy · dari pembayaran sandbox</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total pendapatan bersih</p>
        <p class="mt-2 text-lg font-bold text-merapi sm:text-2xl">{{ rupiah($stats['revenue_all']) }}</p>
        <p class="mt-1 text-xs text-slate-500">setelah refund {{ rupiah($stats['refunded']) }}</p>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
    {{-- Check-in hari ini --}}
    <div class="card min-w-0 xl:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="font-semibold">Tamu check-in hari ini · {{ tanggal(today(), 'l, d M Y') }}</h2>
            <span class="text-xs text-slate-500">mulai 14:00 WIB</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-canvas"><tr><th class="table-th">Kode</th><th class="table-th">Tamu</th><th class="table-th">Unit</th><th class="table-th">Malam</th><th class="table-th">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($todayCheckIns as $b)
                        <tr class="hover:bg-canvas">
                            <td class="table-td"><a href="{{ route('staff.transaksi.show', $b) }}" class="font-mono font-semibold text-paddy hover:underline">{{ $b->booking_code }}</a></td>
                            <td class="table-td"><p class="font-medium text-merapi">{{ $b->guest_name }}</p><p class="text-xs text-slate-500">{{ $b->guest_phone }}</p></td>
                            <td class="table-td">{{ $b->unit->name }} × {{ $b->unit_qty }}</td>
                            <td class="table-td">{{ $b->nights() }}</td>
                            <td class="table-td"><x-status-badge :status="$b->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada check-in hari ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ketersediaan hari ini --}}
    <div class="card p-5">
        <h2 class="font-semibold">Sisa unit malam ini</h2>
        <ul class="mt-4 space-y-4">
            @foreach ($availability as $row)
                @php $pct = $row['unit']->stock_total ? ($row['unit']->stock_total - $row['remaining']) / $row['unit']->stock_total * 100 : 0; @endphp
                <li>
                    <div class="flex justify-between text-sm"><span class="font-medium">{{ $row['unit']->name }}</span><span class="text-slate-500">{{ $row['remaining'] }}/{{ $row['unit']->stock_total }} tersedia</span></div>
                    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full {{ $pct >= 90 ? 'bg-red-500' : 'bg-paddy' }}" style="width: {{ $pct }}%"></div></div>
                </li>
            @endforeach
        </ul>
        <div class="mt-6 rounded-xl bg-canvas p-4 text-sm">
            <p class="font-semibold">{{ $stats['pending_payment'] }} booking menunggu pembayaran</p>
            <p class="text-xs text-slate-500">Booking pending tetap menahan stok.</p>
        </div>
    </div>
</div>

{{-- Pembatalan pending --}}
@if ($pendingCancellations->isNotEmpty())
    <div class="card mt-6 p-5">
        <div class="flex items-center justify-between"><h2 class="font-semibold">Pengajuan pembatalan terlama</h2><a href="{{ route('staff.pembatalan.index') }}" class="text-sm font-semibold text-paddy">Proses →</a></div>
        <ul class="mt-3 divide-y divide-slate-100">
            @foreach ($pendingCancellations as $c)
                <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                    <span><span class="font-mono font-semibold">{{ $c->booking->booking_code }}</span> · {{ $c->booking->guest_name }} · {{ $c->booking->unit->name }}</span>
                    <span class="text-slate-500">refund {{ $c->refund_percentage }}% ({{ rupiah($c->refund_amount) }}) · {{ $c->created_at->locale('id')->diffForHumans() }}</span>
                </li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Seluruh transaksi (terbaru) --}}
<div class="card mt-6">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h2 class="font-semibold">Transaksi terbaru</h2>
        <a href="{{ route('staff.transaksi.index') }}" class="text-sm font-semibold text-paddy">Lihat semua transaksi →</a>
    </div>
    @include('staff.transaksi._table', ['bookings' => $latest])
</div>
@endsection
