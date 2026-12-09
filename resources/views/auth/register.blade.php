@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="px-4">
<div class="mx-auto grid max-w-6xl overflow-hidden rounded-[2rem] border border-slate-200/70 bg-white shadow-xl shadow-slate-900/5 md:grid-cols-[.85fr_1.15fr]">
    <div class="hidden bg-paddy-900 p-10 text-white md:flex md:flex-col md:justify-between">
        <div>
            <p class="hero-pill inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm backdrop-blur"><span class="inline-flex h-2 w-2 rounded-full bg-emerald-300"></span> New guest account</p>
            <h1 class="mt-5 font-display text-4xl font-semibold leading-tight">Buat akun dan simpan seluruh riwayat reservasi Anda.</h1>
            <p class="mt-4 text-sm leading-relaxed text-paddy-100">Akun memudahkan Anda untuk melihat status pemesanan, detail stay, dan proses booking berikutnya.</p>
        </div>
        <div class="overflow-hidden rounded-[1.75rem] ring-1 ring-white/10">
            <x-landscape variant="night" class="h-56 w-full object-cover" />
        </div>
    </div>

    <div class="p-8 sm:p-10 lg:p-12">
        <p class="eyebrow">Akun baru</p>
        <h2 class="mt-2 font-display text-3xl font-semibold tracking-[-0.03em]">Daftar & simpan riwayat sewa</h2>
        <p class="mt-2 text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-paddy hover:underline">Masuk</a></p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
            @csrf
            <div class="sm:col-span-2">
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required class="input rounded-2xl @error('name') input-error @enderror">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input rounded-2xl @error('email') input-error @enderror">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="phone">No. Telepon / WhatsApp</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required class="input rounded-2xl @error('phone') input-error @enderror">
                @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Kata sandi</label>
                <input id="password" type="password" name="password" required class="input rounded-2xl @error('password') input-error @enderror">
                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="input rounded-2xl">
            </div>
            <p class="text-xs text-slate-500 sm:col-span-2">Minimal 8 karakter, kombinasi huruf dan angka.</p>
            <button class="btn-primary rounded-2xl sm:col-span-2">Buat Akun</button>
        </form>
    </div>
</div>
</div>
@endsection
