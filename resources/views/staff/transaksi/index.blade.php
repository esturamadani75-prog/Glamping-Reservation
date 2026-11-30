{{-- [Anggota 4] Seluruh transaksi dengan filter --}}
@extends('layouts.panel')
@section('title', 'Transaksi')

@section('content')
<form method="GET" class="card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6">
    <input name="q" value="{{ request('q') }}" placeholder="Cari kode / nama / email" class="input lg:col-span-2">
    <select name="status" class="input">
        <option value="">Semua status</option>
        @foreach (\App\Models\Booking::STATUSES as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ status_label($s) }}</option>
        @endforeach
    </select>
    <select name="unit" class="input">
        <option value="">Semua unit</option>
        @foreach ($units as $u)
            <option value="{{ $u->id }}" @selected(request('unit') == $u->id)>{{ $u->name }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="input" title="Check-in dari">
    <input type="date" name="to" value="{{ request('to') }}" class="input" title="Check-in sampai">
    <div class="flex gap-2 lg:col-span-6">
        <button class="btn-primary">Terapkan Filter</button>
        <a href="{{ route('staff.transaksi.index') }}" class="btn-outline">Reset</a>
        <span class="ml-auto self-center text-sm text-slate-500">{{ $bookings->total() }} transaksi</span>
    </div>
</form>

<div class="card mt-6">
    @include('staff.transaksi._table')
    <div class="border-t border-slate-100 p-4">{{ $bookings->links() }}</div>
</div>
@endsection
