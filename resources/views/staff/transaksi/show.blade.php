{{-- [Anggota 4] Detail transaksi --}}
@extends('layouts.panel')
@section('title', 'Detail '.$booking->booking_code)

@section('content')
<a href="{{ route('staff.transaksi.index') }}" class="text-sm font-semibold text-paddy hover:underline">← Semua transaksi</a>

<div class="mt-4 grid gap-6 lg:grid-cols-3">
    <div class="card p-6 lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-widest text-slate-500">Kode Booking</p>
                <p class="font-mono text-2xl font-bold tracking-wider">{{ $booking->booking_code }}</p>
            </div>
            <x-status-badge :status="$booking->status" class="text-sm" />
        </div>
        <dl class="mt-6 grid gap-5 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">Nama tamu</dt><dd class="font-semibold">{{ $booking->guest_name }}</dd></div>
            <div><dt class="text-slate-500">Akun</dt><dd>{{ $booking->user?->email ?? 'Tamu tanpa akun' }}</dd></div>
            <div><dt class="text-slate-500">Email</dt><dd>{{ $booking->guest_email }}</dd></div>
            <div><dt class="text-slate-500">Telepon</dt><dd>{{ $booking->guest_phone }}</dd></div>
            <div><dt class="text-slate-500">Unit</dt><dd class="font-semibold">{{ $booking->unit->name }} × {{ $booking->unit_qty }}</dd></div>
            <div><dt class="text-slate-500">Lama menginap</dt><dd>{{ $booking->nights() }} malam</dd></div>
            <div><dt class="text-slate-500">Check-in</dt><dd>{{ tanggal($booking->check_in_date, 'l, d M Y') }} · 14:00</dd></div>
            <div><dt class="text-slate-500">Check-out</dt><dd>{{ tanggal($booking->check_out_date, 'l, d M Y') }} · 12:00</dd></div>
            <div><dt class="text-slate-500">Dibuat</dt><dd>{{ tanggal($booking->created_at, 'd M Y H:i') }}</dd></div>
            <div><dt class="text-slate-500">Dibayar</dt><dd>{{ $booking->paid_at ? tanggal($booking->paid_at, 'd M Y H:i') : 'Belum' }}</dd></div>
        </dl>
    </div>

    <div class="space-y-6">
        <div class="card p-6 text-sm">
            <h2 class="font-semibold">Rincian biaya</h2>
            <dl class="mt-4 space-y-2">
                <div class="flex justify-between"><dt class="text-slate-500">Biaya kamar</dt><dd>{{ rupiah($booking->room_total) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Asuransi</dt><dd>{{ $booking->has_insurance ? rupiah($booking->insurance_fee) : '-' }}</dd></div>
                <div class="flex justify-between border-t pt-2 font-semibold"><dt>Total</dt><dd class="text-paddy">{{ rupiah($booking->total_price) }}</dd></div>
            </dl>
        </div>
        @if ($booking->status === 'confirmed')
            <form method="POST" action="{{ route('staff.transaksi.complete', $booking) }}" onsubmit="return confirm('Tandai booking ini selesai (tamu sudah check-out)?')">
                @csrf @method('PATCH')
                <button class="btn-primary w-full">✔ Tandai Selesai (Check-out)</button>
            </form>
        @endif
    </div>
</div>

@if ($booking->cancellations->isNotEmpty())
    <div class="card mt-6 p-6">
        <h2 class="font-semibold">Riwayat pengajuan pembatalan</h2>
        <ul class="mt-4 space-y-4">
            @foreach ($booking->cancellations as $c)
                <li class="rounded-xl border border-slate-100 p-4 text-sm">
                    <div class="flex flex-wrap items-center gap-3"><x-status-badge :status="$c->status" /> <span class="text-slate-500">{{ tanggal($c->created_at, 'd M Y H:i') }}</span> <span>Refund {{ $c->refund_percentage }}% · {{ rupiah($c->refund_amount) }}</span></div>
                    <p class="mt-2"><b>Alasan:</b> {{ $c->reason }}</p>
                    @if ($c->processor)<p class="mt-1 text-slate-600"><b>Diproses</b> {{ $c->processor->name }} · {{ tanggal($c->processed_at, 'd M Y H:i') }} — {{ $c->staff_note ?: 'tanpa catatan' }}</p>@endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
@endsection
