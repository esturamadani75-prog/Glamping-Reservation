{{-- [Anggota 4] Form tambah / edit unit glamping --}}
@extends('layouts.panel')
@section('title', $unit->exists ? 'Edit Unit' : 'Tambah Unit')

@section('content')
<a href="{{ route('staff.unit.index') }}" class="text-sm font-semibold text-paddy hover:underline">← Daftar unit</a>

<form method="POST" action="{{ $unit->exists ? route('staff.unit.update', $unit) : route('staff.unit.store') }}" class="card mt-4 grid max-w-4xl gap-5 p-6 sm:grid-cols-2">
    @csrf
    @if ($unit->exists) @method('PUT') @endif

    <div class="sm:col-span-2">
        <label class="label">Nama unit / tenda</label>
        <input name="name" value="{{ old('name', $unit->name) }}" class="input @error('name') input-error @enderror" required>
        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Kategori</label>
        <input name="category" list="kategori-unit" value="{{ old('category', $unit->category) }}" class="input @error('category') input-error @enderror" required>
        <datalist id="kategori-unit"><option value="Couple/Standard"><option value="Deluxe"><option value="Family/Rombongan"></datalist>
        @error('category')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Kapasitas</label>
        <input name="capacity" value="{{ old('capacity', $unit->capacity) }}" placeholder="contoh: 2 Dewasa" class="input @error('capacity') input-error @enderror" required>
        @error('capacity')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Stok total (unit)</label>
        <input type="number" name="stock_total" min="0" value="{{ old('stock_total', $unit->stock_total) }}" class="input @error('stock_total') input-error @enderror" required>
        @error('stock_total')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Tarif harian (Rp / malam)</label>
        <input type="number" name="price_per_night" min="10000" step="1000" value="{{ old('price_per_night', $unit->price_per_night) }}" class="input @error('price_per_night') input-error @enderror" required>
        @error('price_per_night')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label class="label">Fasilitas <span class="font-normal text-slate-400">(satu per baris)</span></label>
        <textarea name="facilities_text" rows="6" class="input @error('facilities') input-error @enderror">{{ old('facilities_text', implode("\n", $unit->facilities ?? [])) }}</textarea>
        @error('facilities')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label class="label">Deskripsi</label>
        <textarea name="description" rows="3" class="input @error('description') input-error @enderror">{{ old('description', $unit->description) }}</textarea>
    </div>
    <div class="sm:col-span-2">
        <label class="label">URL gambar <span class="font-normal text-slate-400">(opsional)</span></label>
        <input name="image_url" value="{{ old('image_url', $unit->image_url) }}" placeholder="https://…" class="input @error('image_url') input-error @enderror">
        @error('image_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $unit->is_active)) class="rounded border-slate-300 text-paddy focus:ring-paddy">
        Aktif (dapat dipesan pengunjung)
    </label>
    <div class="sm:col-span-2">
        <button class="btn-primary">{{ $unit->exists ? 'Simpan Perubahan' : 'Tambah Unit' }}</button>
        @if ($unit->exists)<p class="mt-2 text-xs text-slate-500">Perubahan stok & tarif tercatat otomatis di audit log.</p>@endif
    </div>
</form>
@endsection
