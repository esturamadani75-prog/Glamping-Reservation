{{-- [Anggota 4] Manajemen pembatalan: Terima / Tolak + catatan refund --}}
@extends('layouts.panel')
@section('title', 'Pembatalan')

@section('content')
<div class="flex flex-wrap gap-1 rounded-xl bg-canvas-dark p-1 text-sm font-semibold sm:inline-flex">
    @foreach (\App\Models\Cancellation::STATUSES as $s)
        <a href="{{ route('staff.pembatalan.index', ['status' => $s]) }}"
           class="flex items-center gap-2 rounded-lg px-4 py-2 {{ $status === $s ? 'bg-white text-paddy shadow-sm' : 'text-slate-600' }}">
            {{ status_label($s) }} <span class="rounded-full bg-slate-200 px-2 text-xs text-slate-700">{{ $counts[$s] ?? 0 }}</span>
        </a>
    @endforeach
</div>

<div class="mt-6 space-y-4" x-data="{ modal: null, decision: 'approve' }">
    @forelse ($cancellations as $c)
        @php $b = $c->booking; @endphp
        <div class="card p-5">
            <div class="grid gap-5 lg:grid-cols-[1.2fr_1fr_auto]">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('staff.transaksi.show', $b) }}" class="font-mono font-bold text-paddy hover:underline">{{ $b->booking_code }}</a>
                        <x-status-badge :status="$c->status" />
                        <span class="text-xs text-slate-500">diajukan {{ $c->created_at->locale('id')->diffForHumans() }}</span>
                    </div>
                    <p class="mt-2 font-semibold">{{ $b->guest_name }} <span class="font-normal text-slate-500">· {{ $b->guest_phone }}</span></p>
                    <p class="text-sm text-slate-600">{{ $b->unit->name }} × {{ $b->unit_qty }} · {{ tanggal($b->check_in_date) }} → {{ tanggal($b->check_out_date) }}</p>
                    <blockquote class="mt-3 rounded-lg border-l-4 border-harvest bg-harvest-50 px-4 py-2 text-sm text-slate-700">“{{ $c->reason }}”</blockquote>
                </div>
                <dl class="grid grid-cols-2 gap-3 rounded-xl bg-canvas p-4 text-sm">
                    <div><dt class="text-xs text-slate-500">Asuransi</dt><dd class="font-semibold">{{ $b->has_insurance ? 'Ya' : 'Tidak' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Biaya kamar</dt><dd class="font-semibold">{{ rupiah($b->room_total) }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Refund</dt><dd class="text-lg font-bold text-paddy">{{ $c->refund_percentage }}%</dd></div>
                    <div><dt class="text-xs text-slate-500">Nominal refund</dt><dd class="text-lg font-bold text-paddy">{{ rupiah($c->refund_amount) }}</dd></div>
                </dl>
                <div class="flex flex-row gap-2 lg:flex-col lg:justify-center">
                    @if ($c->status === 'pending')
                        <button type="button" @click="modal = {{ $c->id }}; decision = 'approve'" class="btn-primary">Terima</button>
                        <button type="button" @click="modal = {{ $c->id }}; decision = 'reject'" class="btn-outline text-red-600">Tolak</button>
                    @else
                        <div class="text-xs text-slate-500">
                            <p>Oleh <b>{{ $c->processor->name ?? '-' }}</b></p>
                            <p>{{ tanggal($c->processed_at, 'd M Y H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>
            @if ($c->staff_note)
                <p class="mt-4 border-t border-slate-100 pt-3 text-sm text-slate-600"><b>Catatan administrasi:</b> {{ $c->staff_note }}</p>
            @endif

            {{-- Modal konfirmasi --}}
            @if ($c->status === 'pending')
                <div x-cloak x-show="modal === {{ $c->id }}" class="fixed inset-0 z-50 grid place-items-center bg-merapi/60 p-4" @keydown.escape.window="modal = null">
                    <form method="POST" action="{{ route('staff.pembatalan.process', $c) }}" @click.outside="modal = null" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                        @csrf @method('PATCH')
                        <input type="hidden" name="decision" :value="decision">
                        <h3 class="font-display text-xl font-semibold" x-text="decision === 'approve' ? 'Terima pembatalan {{ $b->booking_code }}?' : 'Tolak pembatalan {{ $b->booking_code }}?'"></h3>
                        <p class="mt-2 text-sm text-slate-600" x-show="decision === 'approve'">
                            Status booking menjadi <b>Dibatalkan</b>, stok {{ $b->unit_qty }} unit kembali tersedia, dan refund <b>{{ rupiah($c->refund_amount) }}</b> dicatat.
                        </p>
                        <p class="mt-2 text-sm text-slate-600" x-show="decision === 'reject'">Booking tetap aktif. Catatan penolakan wajib diisi.</p>
                        <label class="label mt-4">Catatan administrasi refund / deposit</label>
                        <textarea name="staff_note" rows="3" class="input" :required="decision === 'reject'"
                                  :placeholder="decision === 'approve' ? 'Contoh: Refund ditransfer ke BCA a.n. tamu, ref #123' : 'Alasan penolakan'"></textarea>
                        <div class="mt-5 flex justify-end gap-2">
                            <button type="button" @click="modal = null" class="btn-outline">Batal</button>
                            <button class="btn" :class="decision === 'approve' ? 'btn-primary' : 'btn-danger'" x-text="decision === 'approve' ? 'Ya, Terima' : 'Ya, Tolak'"></button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="card p-12 text-center text-slate-500">Tidak ada pengajuan dengan status “{{ status_label($status) }}”.</div>
    @endforelse

    <div>{{ $cancellations->links() }}</div>
</div>
@endsection
