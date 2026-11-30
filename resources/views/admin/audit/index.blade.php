{{-- [Anggota 4] Audit log aktivitas staff (khusus admin) --}}
@extends('layouts.panel')
@section('title', 'Audit Log Staff')

@section('content')
<form method="GET" class="card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
    <select name="action" class="input">
        <option value="">Semua aktivitas</option>
        @foreach (['cancellation' => 'Pembatalan', 'unit' => 'Unit (stok/tarif)', 'article' => 'Artikel', 'booking' => 'Booking', 'user' => 'Akun'] as $key => $label)
            <option value="{{ $key }}" @selected(request('action') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="user_id" class="input">
        <option value="">Semua staff</option>
        @foreach ($staffs as $s)<option value="{{ $s->id }}" @selected(request('user_id') == $s->id)>{{ $s->name }} ({{ $s->role }})</option>@endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="input">
    <input type="date" name="to" value="{{ request('to') }}" class="input">
    <div class="flex gap-2"><button class="btn-primary flex-1">Filter</button><a href="{{ route('admin.audit.index') }}" class="btn-outline">Reset</a></div>
</form>

<div class="card mt-6 overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-100">
        <thead class="bg-canvas"><tr><th class="table-th">Waktu</th><th class="table-th">Pelaku</th><th class="table-th">Aktivitas</th><th class="table-th">Deskripsi</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                @php
                    $color = match (\Illuminate\Support\Str::before($log->action, '.')) {
                        'cancellation' => 'bg-harvest-100 text-harvest-700',
                        'unit' => 'bg-paddy-50 text-paddy-700',
                        'article' => 'bg-sky-50 text-sky-700',
                        'user' => 'bg-purple-50 text-purple-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp
                <tr class="align-top hover:bg-canvas">
                    <td class="table-td">{{ tanggal($log->created_at, 'd M Y') }}<br><span class="text-xs text-slate-500">{{ $log->created_at->format('H:i') }} WIB</span></td>
                    <td class="table-td"><p class="font-medium text-merapi">{{ $log->user->name ?? 'Akun terhapus' }}</p><p class="text-xs text-slate-500">{{ $log->user->role ?? '' }}</p></td>
                    <td class="table-td"><span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $color }}">{{ $log->actionLabel() }}</span></td>
                    <td class="table-td min-w-[320px] whitespace-normal">{{ $log->description }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada aktivitas tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="border-t border-slate-100 p-4">{{ $logs->links() }}</div>
</div>
@endsection
