{{-- [Anggota 4] Daftar artikel (CRUD) --}}
@extends('layouts.panel')
@section('title', 'Artikel')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari judul…" class="input w-56">
        <button class="btn-outline">Cari</button>
    </form>
    <a href="{{ route('staff.artikel.create') }}" class="btn-accent">+ Tulis Artikel</a>
</div>

<div class="card mt-6 overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-100">
        <thead class="bg-canvas"><tr><th class="table-th">Judul</th><th class="table-th">Kategori</th><th class="table-th">Penulis</th><th class="table-th">Status</th><th class="table-th text-right">Aksi</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($articles as $a)
                <tr class="hover:bg-canvas">
                    <td class="table-td max-w-sm whitespace-normal">
                        <p class="font-semibold text-merapi">{{ $a->title }}</p>
                        <p class="text-xs text-slate-500">/artikel/{{ $a->slug }}</p>
                    </td>
                    <td class="table-td">{{ $a->category }}</td>
                    <td class="table-td">{{ $a->author->name ?? '-' }}</td>
                    <td class="table-td">
                        @if ($a->published_at && $a->published_at->lte(now()))
                            <span class="rounded-full bg-paddy-50 px-2.5 py-0.5 text-xs font-semibold text-paddy-700">Terbit {{ tanggal($a->published_at) }}</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Draf</span>
                        @endif
                    </td>
                    <td class="table-td">
                        <div class="flex justify-end gap-2">
                            @if ($a->published_at)<a href="{{ route('artikel.show', $a) }}" target="_blank" class="btn-outline btn-sm">Lihat</a>@endif
                            <a href="{{ route('staff.artikel.edit', $a) }}" class="btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('staff.artikel.destroy', $a) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="border-t border-slate-100 p-4">{{ $articles->links() }}</div>
</div>
@endsection
