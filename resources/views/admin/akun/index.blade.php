{{-- [Anggota 4] Manajemen akun (khusus admin) --}}
@extends('layouts.panel')
@section('title', 'Manajemen Akun')

@section('content')
<div class="grid grid-cols-3 gap-4">
    @foreach (['admin' => 'text-harvest', 'staff' => 'text-paddy', 'user' => 'text-merapi'] as $role => $color)
        <a href="{{ route('admin.akun.index', ['role' => $role]) }}" class="card p-4 {{ request('role') === $role ? 'ring-2 ring-paddy' : '' }}">
            <p class="text-xs font-semibold uppercase text-slate-500">{{ ucfirst($role) }}</p>
            <p class="mt-1 text-2xl font-bold {{ $color }}">{{ $counts[$role] ?? 0 }}</p>
        </a>
    @endforeach
</div>

<div class="mt-6 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama / email" class="input w-56">
        <select name="role" class="input w-36">
            <option value="">Semua role</option>
            @foreach (\App\Models\User::ROLES as $r)<option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>@endforeach
        </select>
        <button class="btn-outline">Filter</button>
    </form>
    <a href="{{ route('admin.akun.create') }}" class="btn-accent">+ Tambah Akun</a>
</div>

<div class="card mt-6 overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-100">
        <thead class="bg-canvas"><tr><th class="table-th">Nama</th><th class="table-th">Email</th><th class="table-th">Telepon</th><th class="table-th">Role</th><th class="table-th">Booking</th><th class="table-th text-right">Aksi</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($users as $u)
                <tr class="hover:bg-canvas">
                    <td class="table-td font-medium text-merapi">{{ $u->name }} @if ($u->is(auth()->user()))<span class="text-xs text-slate-400">(Anda)</span>@endif</td>
                    <td class="table-td">{{ $u->email }}</td>
                    <td class="table-td">{{ $u->phone ?? '-' }}</td>
                    <td class="table-td">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ ['admin' => 'bg-harvest-100 text-harvest-700', 'staff' => 'bg-paddy-50 text-paddy-700', 'user' => 'bg-slate-100 text-slate-700'][$u->role] }}">{{ $u->role }}</span>
                    </td>
                    <td class="table-td">{{ $u->bookings_count }}</td>
                    <td class="table-td">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.akun.edit', $u) }}" class="btn-outline btn-sm">Edit</a>
                            @unless ($u->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.akun.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->email }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger btn-sm">Hapus</button>
                                </form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="border-t border-slate-100 p-4">{{ $users->links() }}</div>
</div>
@endsection
