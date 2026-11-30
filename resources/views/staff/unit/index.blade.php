{{-- [Anggota 4] Daftar unit glamping (CRUD) --}}
@extends('layouts.panel')
@section('title', 'Unit Glamping')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('staff.unit.create') }}" class="btn-accent">+ Tambah Unit</a>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
    @forelse ($units as $unit)
        <div class="card flex flex-col overflow-hidden {{ $unit->is_active ? '' : 'opacity-60' }}">
            <div class="relative h-32 bg-gradient-to-br {{ $unit->themeGradient() }}">
                @if ($unit->image_url)<img src="{{ $unit->image_url }}" alt="" class="h-full w-full object-cover">@else<x-landscape :variant="['day', 'dusk', 'night'][$loop->index % 3]" />@endif
                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-xs font-semibold">{{ $unit->category }}</span>
                @unless ($unit->is_active)<span class="absolute right-3 top-3 rounded-full bg-merapi px-2.5 py-0.5 text-xs font-semibold text-white">Nonaktif</span>@endunless
            </div>
            <div class="flex flex-1 flex-col p-5">
                <h3 class="font-display text-lg font-semibold">{{ $unit->name }}</h3>
                <p class="text-sm text-slate-500">👥 {{ $unit->capacity }}</p>
                <dl class="mt-4 grid grid-cols-3 gap-2 text-center text-sm">
                    <div class="rounded-lg bg-canvas p-2"><dt class="text-[11px] uppercase text-slate-500">Tarif</dt><dd class="font-bold">{{ number_format($unit->price_per_night / 1000, 0, ',', '.') }}rb</dd></div>
                    <div class="rounded-lg bg-canvas p-2"><dt class="text-[11px] uppercase text-slate-500">Stok</dt><dd class="font-bold">{{ $unit->stock_total }}</dd></div>
                    <div class="rounded-lg bg-canvas p-2"><dt class="text-[11px] uppercase text-slate-500">Sisa malam ini</dt><dd class="font-bold text-paddy">{{ $unit->remaining_today }}</dd></div>
                </dl>
                <p class="mt-3 text-xs text-slate-500">{{ $unit->active_bookings_count }} booking aktif · {{ count($unit->facilities ?? []) }} fasilitas</p>
                <div class="mt-auto flex gap-2 pt-5">
                    <a href="{{ route('staff.unit.edit', $unit) }}" class="btn-outline btn-sm flex-1">Edit</a>
                    <form method="POST" action="{{ route('staff.unit.destroy', $unit) }}" onsubmit="return confirm('Hapus unit {{ $unit->name }}?')">
                        @csrf @method('DELETE')
                        <button class="btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="card col-span-full p-10 text-center text-slate-500">Belum ada unit.</p>
    @endforelse
</div>
@endsection
