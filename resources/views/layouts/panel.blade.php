<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    @stack('head')
</head>
<body class="bg-canvas font-sans text-merapi antialiased" x-data="{ sidebar: false }">
@php
    $pendingCount = \App\Models\Cancellation::where('status', 'pending')->count();
    $menu = [
        ['Dashboard', 'staff.dashboard', 'M3 12l9-9 9 9M5 10v10h14V10', null],
        ['Transaksi', 'staff.transaksi.index', 'M4 6h16M4 12h16M4 18h10', null],
        ['Pembatalan', 'staff.pembatalan.index', 'M6 18 18 6M6 6l12 12', $pendingCount],
        ['Unit Glamping', 'staff.unit.index', 'M3 20 12 4l9 16H3Zm9-6v6', null],
        ['Artikel', 'staff.artikel.index', 'M7 4h10l3 3v13H4V4h3m0 6h10M7 14h10', null],
    ];
    $adminMenu = [
        ['Manajemen Akun', 'admin.akun.index', 'M16 14a4 4 0 1 0-8 0m8 0v1H8v-1m8 0a4 4 0 0 1 4 4v2H4v-2a4 4 0 0 1 4-4m4-4a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z'],
        ['Audit Log Staff', 'admin.audit.index', 'M9 5h10M9 12h10M9 19h10M5 5h.01M5 12h.01M5 19h.01'],
    ];
    $isActive = fn ($name) => str_ends_with($name, '.index')
        ? request()->routeIs(\Illuminate\Support\Str::beforeLast($name, '.').'.*')
        : request()->routeIs($name);
@endphp

<div x-cloak x-show="sidebar" @click="sidebar = false" class="fixed inset-0 z-30 bg-slate-950/40 backdrop-blur-sm lg:hidden"></div>

<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col border-r border-white/10 bg-panel text-slate-300 shadow-2xl transition-transform lg:translate-x-0">
    <div class="flex h-20 items-center border-b border-white/10 px-5">
        <a href="{{ route('staff.dashboard') }}"><x-logo light /></a>
    </div>
    <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-5">
        <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">Operasional</p>
        @foreach ($menu as [$label, $route, $icon, $badge])
            <a href="{{ route($route) }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ $isActive($route) ? 'bg-white/12 text-white shadow-lg shadow-black/10 ring-1 ring-white/10' : 'hover:bg-white/5 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                <span class="flex-1">{{ $label }}</span>
                @if ($badge)
                    <span class="rounded-full bg-harvest px-2 py-0.5 text-xs font-bold text-white">{{ $badge }}</span>
                @endif
            </a>
        @endforeach

        @if (auth()->user()->isAdmin())
            <p class="px-3 pb-2 pt-6 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">Khusus Admin</p>
            @foreach ($adminMenu as [$label, $route, $icon])
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ $isActive($route) ? 'bg-harvest/20 text-white ring-1 ring-harvest/20' : 'hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    {{ $label }}
                </a>
            @endforeach
        @endif
    </nav>
    <div class="space-y-3 border-t border-white/10 p-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-2xl bg-white/5 px-4 py-3 text-sm transition hover:bg-white/10 hover:text-white">↗ Lihat Situs Publik</a>
    </div>
</aside>

<div class="lg:pl-72">
    <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-canvas/85 backdrop-blur-xl">
        <div class="flex h-20 items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button @click="sidebar = true" class="rounded-xl border border-slate-200 bg-white p-2 shadow-sm lg:hidden" aria-label="Buka menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Panel Operasional</p>
                    <h1 class="mt-1 font-display text-2xl font-semibold tracking-[-0.03em]">@yield('title', 'Panel')</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden rounded-2xl border border-slate-200 bg-white px-4 py-2 text-right shadow-sm sm:block">
                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs uppercase tracking-[0.2em] {{ auth()->user()->isAdmin() ? 'text-harvest' : 'text-paddy' }}">{{ auth()->user()->role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn-outline btn-sm rounded-full">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="min-w-0 px-4 py-6 sm:px-6 lg:px-8">
        @include('partials.flash', ['inner' => true])
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
