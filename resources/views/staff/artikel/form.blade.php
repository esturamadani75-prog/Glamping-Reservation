{{-- [Anggota 4] Form tambah / edit artikel (satu view untuk create & edit) --}}
@extends('layouts.panel')
@section('title', $article->exists ? 'Edit Artikel' : 'Tulis Artikel')

@section('content')
<a href="{{ route('staff.artikel.index') }}" class="text-sm font-semibold text-paddy hover:underline">← Daftar artikel</a>

<form method="POST" action="{{ $article->exists ? route('staff.artikel.update', $article) : route('staff.artikel.store') }}" class="mt-4 grid gap-6 lg:grid-cols-3">
    @csrf
    @if ($article->exists) @method('PUT') @endif

    <div class="card space-y-5 p-6 lg:col-span-2">
        <div>
            <label class="label">Judul</label>
            <input name="title" value="{{ old('title', $article->title) }}" class="input text-lg @error('title') input-error @enderror" required>
            @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label">Ringkasan <span class="font-normal text-slate-400">(opsional, maks. 300 karakter)</span></label>
            <textarea name="excerpt" rows="2" class="input @error('excerpt') input-error @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
            @error('excerpt')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label">Isi artikel <span class="font-normal text-slate-400">(mendukung Markdown: ## Judul, **tebal**, - daftar)</span></label>
            <textarea name="content" rows="18" class="input font-mono text-sm @error('content') input-error @enderror" required>{{ old('content', $article->content) }}</textarea>
            @error('content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-6">
        <div class="card space-y-5 p-6">
            <div>
                <label class="label">Kategori</label>
                <input name="category" list="kategori" value="{{ old('category', $article->category) }}" class="input @error('category') input-error @enderror" required>
                <datalist id="kategori"><option value="Tips"><option value="Persiapan"><option value="Inspirasi"><option value="Wisata Sekitar"><option value="Kuliner"></datalist>
                @error('category')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label">URL gambar sampul <span class="font-normal text-slate-400">(opsional)</span></label>
                <input name="cover_image" value="{{ old('cover_image', $article->cover_image) }}" placeholder="https://…" class="input @error('cover_image') input-error @enderror">
                @error('cover_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                <p class="mt-1 text-xs text-slate-500">Kosongkan untuk memakai ilustrasi bawaan.</p>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->published_at !== null)) class="rounded border-slate-300 text-paddy focus:ring-paddy">
                Terbitkan (tampil di situs publik)
            </label>
        </div>
        <button class="btn-primary w-full py-3">{{ $article->exists ? 'Simpan Perubahan' : 'Simpan Artikel' }}</button>
    </div>
</form>
@endsection
