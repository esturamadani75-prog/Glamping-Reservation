<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('partials.head')
    @stack('head')
</head>
<body class="min-h-screen bg-canvas font-sans text-merapi antialiased selection:bg-paddy/15 selection:text-merapi">
<a href="#main-content" class="skip-link">Lewati ke konten</a>
<header x-data="{ open: false }" class="site-header print:hidden sticky top-0 z-40 border-b border-slate-200/70 bg-canvas/80 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center justify-between py-3.5">
            <a href="{{ route('home') }}" class="shrink-0"><x-logo /></a>

            @php
                $links = [
                    ['Beranda', route('home'), request()->routeIs('home')],
                    ['Unit Glamping', route('home').'#unit', false],
                    ['Artikel', route('artikel.index'), request()->routeIs('artikel.*')],
                    ['Statistik', route('statistik'), request()->routeIs('statistik')],
                    ['Cek Booking', route('booking.check'), request()->routeIs('booking.check*')],
                ];
            @endphp

            <div class="hidden items-center gap-1 rounded-full border border-slate-200/80 bg-white/85 p-1 shadow-sm lg:flex">
                @foreach ($links as [$label, $url, $active])
                    <a href="{{ $url }}" class="rounded-full px-4 py-2 text-sm font-medium transition {{ $active ? 'bg-paddy text-white shadow-sm' : 'text-slate-600 hover:bg-canvas-dark hover:text-merapi' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="hidden items-center gap-2 lg:flex">
                @auth
                    <div x-data="{ menu: false }" class="relative">
                        <button @click="menu = !menu" @click.outside="menu = false" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white py-1.5 pl-1.5 pr-3 text-sm font-medium shadow-sm transition hover:border-paddy-200 hover:shadow">
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-paddy text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-cloak x-show="menu" x-transition class="absolute right-0 mt-3 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white py-1.5 shadow-2xl shadow-slate-900/10">
                            @if (auth()->user()->canAccessPanel())
                                <a href="{{ route('staff.dashboard') }}" class="block px-4 py-2.5 text-sm hover:bg-canvas">Panel {{ ucfirst(auth()->user()->role) }}</a>
                            @else
                                <a href="{{ route('user.dashboard') }}" class="block px-4 py-2.5 text-sm hover:bg-canvas">Dashboard Saya</a>
                                <a href="{{ route('user.profile.edit') }}" class="block px-4 py-2.5 text-sm hover:bg-canvas">Profil</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="block w-full px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
                @endauth
                <a href="{{ route('booking.create') }}" class="btn-accent rounded-full px-5">Reservasi</a>
            </div>

            <button @click="open = !open" :aria-expanded="open.toString()" class="rounded-xl border border-slate-200 bg-white p-2 text-merapi shadow-sm lg:hidden" aria-label="Menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-cloak x-show="open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </nav>
    </div>

    <div x-cloak x-show="open" x-transition class="border-t border-slate-200 bg-canvas px-4 pb-5 lg:hidden">
        <div class="mx-auto max-w-7xl space-y-1 pt-4 sm:px-2">
            @foreach ($links as [$label, $url, $active])
                <a href="{{ $url }}" @click="open = false" class="block rounded-2xl px-4 py-3 text-sm font-medium {{ $active ? 'bg-paddy text-white' : 'text-slate-700 hover:bg-white' }}">{{ $label }}</a>
            @endforeach
            <div class="mt-4 grid grid-cols-2 gap-2">
                @auth
                    <a href="{{ auth()->user()->homeRoute() }}" class="btn-outline">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-outline w-full text-red-600">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-outline">Daftar</a>
                @endauth
                <a href="{{ route('booking.create') }}" class="btn-accent col-span-2">Reservasi Sekarang</a>
            </div>
        </div>
    </div>
</header>

<main id="main-content" class="flex-1 {{ trim($__env->yieldContent('flush')) ? '' : 'pt-8 pb-16' }}">
    @include('partials.flash')
    @yield('content')
</main>

@unless(request()->routeIs('login', 'register'))
<footer class="site-footer print:hidden">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1.2fr_.8fr_.8fr_.9fr]">
            <div>
                <x-logo light />
                <p class="mt-5 max-w-md font-display text-xl italic leading-relaxed text-paddy-100">“Bangun Pagi Disapa Merapi, Malam Tidur di Tengah Sawah.”</p>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-400">Glamping bernuansa alam di Cangkringan dengan view sawah, fasilitas lengkap, dan suasana yang cocok untuk pasangan maupun keluarga.</p>
                <div class="mt-5 flex flex-wrap gap-2 text-xs text-slate-300">
                    <span class="footer-chip">Kolam Renang</span>
                    <span class="footer-chip">BBQ Area</span>
                    <span class="footer-chip">View Merapi</span>
                    <span class="footer-chip">Sarapan</span>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Navigasi</h4>
                <ul class="mt-4 space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('home') }}" class="footer-link">Beranda</a></li>
                    <li><a href="{{ route('home') }}#unit" class="footer-link">Unit Glamping</a></li>
                    <li><a href="{{ route('artikel.index') }}" class="footer-link">Artikel</a></li>
                    <li><a href="{{ route('booking.check') }}" class="footer-link">Cek Booking</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Informasi</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li><span class="font-semibold text-slate-200">Check-in:</span> {{ config('glamping.check_in_time') }} WIB</li>
                    <li><span class="font-semibold text-slate-200">Check-out:</span> {{ config('glamping.check_out_time') }} WIB</li>
                    <li><span class="font-semibold text-slate-200">Telepon:</span> {{ config('glamping.phone') }}</li>
                    <li><span class="font-semibold text-slate-200">Email:</span> {{ config('glamping.email') }}</li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Lokasi</h4>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">{{ config('glamping.address') }}</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <a target="_blank" rel="noreferrer" href="https://www.instagram.com/merapiglamping.jogja/" class="btn-outline !border-white/15 !bg-white/5 !text-white hover:!bg-white/10">Instagram</a>
                    <a target="_blank" rel="noreferrer" href="https://maps.google.com/?q={{ urlencode(config('glamping.maps_query')) }}" class="btn-outline !border-white/15 !bg-white/5 !text-white hover:!bg-white/10">Google Maps</a>
                </div>
            </div>
        </div>
        <div class="mt-10 border-t border-white/10 pt-5 text-sm text-slate-500">© {{ now()->year }} Merapi Glamping Tengah Sawah. Seluruh hak cipta dilindungi.</div>
    </div>
</footer>
@endunless
@stack('scripts')

</body>
</html>
