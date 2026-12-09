@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="px-4">
<div class="mx-auto grid max-w-6xl overflow-hidden rounded-[2rem] border border-slate-200/70 bg-white shadow-xl shadow-slate-900/5 md:grid-cols-[1.05fr_.95fr]">
    <div class="relative hidden min-h-[640px] md:block">
        <x-landscape variant="day" class="absolute inset-0" />
        <div class="absolute inset-0 bg-gradient-to-br from-merapi/85 via-merapi/55 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 p-10 text-white">
            <div class="hero-pill inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm backdrop-blur">
                <span class="inline-flex h-2 w-2 rounded-full bg-emerald-300"></span>
                Welcome back
            </div>
            <h1 class="mt-5 font-display text-4xl font-semibold leading-tight">Nikmati staycation yang lebih mudah dan terasa premium.</h1>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-200">Masuk ke akun Anda untuk memesan unit, melihat riwayat booking, dan mengakses kartu check-in digital.</p>
            <div class="mt-8 grid max-w-md grid-cols-3 gap-3">
                <div class="rounded-2xl bg-white/10 p-3 text-center ring-1 ring-white/10 backdrop-blur"><p class="font-display text-2xl">3</p><p class="text-xs uppercase tracking-[0.2em] text-white/70">Tipe</p></div>
                <div class="rounded-2xl bg-white/10 p-3 text-center ring-1 ring-white/10 backdrop-blur"><p class="font-display text-2xl">Easy</p><p class="text-xs uppercase tracking-[0.2em] text-white/70">Booking</p></div>
                <div class="rounded-2xl bg-white/10 p-3 text-center ring-1 ring-white/10 backdrop-blur"><p class="font-display text-2xl">QR</p><p class="text-xs uppercase tracking-[0.2em] text-white/70">Check-in</p></div>
            </div>
        </div>
    </div>

    <div class="p-8 sm:p-10 lg:p-12">
        <p class="eyebrow">Selamat datang kembali</p>
        <h2 class="mt-2 font-display text-3xl font-semibold tracking-[-0.03em]">Masuk ke akun</h2>
        <p class="mt-2 text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-paddy hover:underline">Daftar di sini</a></p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input rounded-2xl @error('email') input-error @enderror">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div x-data="{ show: false }">
                <label for="password" class="label">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required class="input rounded-2xl pr-20">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-4 text-xs font-semibold text-slate-500" x-text="show ? 'Sembunyi' : 'Lihat'"></button>
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-paddy focus:ring-paddy"> Ingat saya
            </label>
            <button class="btn-primary w-full rounded-2xl py-3">Masuk</button>
        </form>

        <div x-data class="mt-8 rounded-[1.5rem] border border-slate-200 bg-canvas p-5 text-xs shadow-inner shadow-white">
            <p class="mb-3 font-semibold text-slate-600">Akun demo — klik untuk mengisi otomatis:</p>
            <div class="grid gap-2 sm:grid-cols-3">
                @foreach ([['Admin', 'admin@demo.test', 'Admin#2026'], ['Staff', 'staff@demo.test', 'Staff#2026'], ['User', 'user@demo.test', 'User#2026']] as [$role, $mail, $pass])
                    <button type="button" class="rounded-2xl border border-slate-200 bg-white px-3 py-3 text-left transition hover:border-paddy hover:shadow-sm"
                            @click="document.getElementById('email').value='{{ $mail }}'; document.getElementById('password').value='{{ $pass }}'">
                        <span class="block font-bold text-paddy">{{ $role }}</span>
                        <span class="block truncate text-slate-500">{{ $mail }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
@endsection
