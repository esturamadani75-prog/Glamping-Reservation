@extends('layouts.app')
@section('flush', true)

@section('content')
<section class="resort-hero relative overflow-hidden text-white">
    <div class="absolute inset-0">
        <x-landscape variant="day" class="h-full w-full object-cover" />
        <div class="hero-shade absolute inset-0"></div>
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>
    </div>

    <div class="relative mx-auto grid min-h-[620px] max-w-7xl items-center gap-10 px-4 pb-28 pt-16 sm:px-6 lg:grid-cols-[1.15fr_.85fr] lg:px-8 lg:pb-24 lg:pt-20">
        <div class="max-w-2xl">
            <div class="hero-pill inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm text-white/90 backdrop-blur">
                <span class="inline-flex h-2 w-2 rounded-full bg-emerald-300"></span>
                Nature stay · lereng Merapi · suasana sawah
            </div>
            <h1 class="mt-6 font-display text-4xl font-semibold leading-[1.02] tracking-[-0.05em] sm:text-5xl lg:text-7xl">
                Glamping yang <span class="text-harvest-200 italic">tenang</span>, nyaman, dan estetik.
            </h1>
            <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-200 sm:text-lg">
                Rasakan pengalaman menginap yang lebih berkesan di Merapi Glamping Tengah Sawah — pemandangan alam, udara sejuk, fasilitas lengkap, dan suasana premium untuk quality time bersama orang tersayang.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="btn-accent px-6 py-3 text-base">Reservasi Sekarang</a>
                <a href="#unit" class="btn border border-white/35 bg-white/5 px-6 py-3 text-base text-white hover:bg-white/10">Lihat Unit</a>
            </div>
            <div class="mt-8 flex flex-wrap gap-3 text-sm text-white/85">
                <span class="hero-badge">AC & Smart TV</span>
                <span class="hero-badge">Kolam Renang</span>
                <span class="hero-badge">BBQ Area</span>
                <span class="hero-badge">View Sawah & Merapi</span>
            </div>
        </div>

        <div class="hidden lg:block">
            <div class="glass-panel mx-auto max-w-md rounded-[2rem] p-5 shadow-2xl shadow-slate-950/20">
                <div class="overflow-hidden rounded-[1.5rem]">
                    <x-landscape variant="dusk" class="h-64 w-full object-cover" />
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3">
                    @foreach ([[$stats['types'], 'Tipe'], [$stats['units'], 'Unit'], [$stats['guests'].'+', 'Tamu']] as [$num, $label])
                        <div class="rounded-2xl bg-white/10 p-3 text-center ring-1 ring-white/10 backdrop-blur-sm">
                            <p class="font-display text-2xl font-semibold">{{ $num }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.2em] text-white/70">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 space-y-3">
                    <div class="feature-line"><span>✓</span><span>Lokasi nyaman untuk healing, staycation, dan quality time keluarga.</span></div>
                    <div class="feature-line"><span>✓</span><span>Proses booking praktis, cek ketersediaan real-time, dan kartu check-in digital.</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="relative z-10 mx-auto -mt-16 max-w-6xl px-4 sm:px-6">
    <form action="{{ route('booking.create') }}" method="GET" x-data="{ ci: '{{ today()->addDay()->toDateString() }}', co: '{{ today()->addDays(2)->toDateString() }}' }"
          class="booking-search grid gap-4 rounded-[1.8rem] border border-white/60 bg-white/90 p-5 shadow-2xl shadow-slate-900/10 backdrop-blur sm:grid-cols-2 xl:grid-cols-[1.1fr_1fr_1fr_auto] xl:items-end">
        <div>
            <label for="quick-unit" class="label">Tipe unit</label>
            <select id="quick-unit" name="unit" class="input rounded-2xl">
                @foreach ($units as $u)
                    <option value="{{ $u->slug }}">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="quick-in" class="label">Check-in</label>
            <input id="quick-in" required type="date" name="check_in" x-model="ci" min="{{ today()->toDateString() }}" class="input rounded-2xl">
        </div>
        <div>
            <label for="quick-out" class="label">Check-out</label>
            <input id="quick-out" required type="date" name="check_out" x-model="co" :min="ci" class="input rounded-2xl">
        </div>
        <div class="flex items-end">
            <button class="btn-primary w-full rounded-2xl py-3">Cek Ketersediaan</button>
        </div>
    </form>
</section>

<section class="mx-auto mt-14 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid gap-4 md:grid-cols-3">
        @foreach ([
            ['Tempat lebih estetik', 'Arsitektur glamping yang hangat dengan nuansa kayu, sawah, dan udara segar.'],
            ['Nyaman untuk keluarga', 'Pilihan unit yang cocok untuk couple, keluarga kecil, hingga rombongan.'],
            ['Mudah di-booking', 'Pilih unit, cek stok, bayar, dan lihat detail booking langsung dari website.'],
        ] as [$title, $desc])
            <div class="soft-card p-6">
                <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-paddy-50 text-paddy ring-1 ring-paddy-100">✦</div>
                <h2 class="text-lg font-semibold text-merapi">{{ $title }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $desc }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="unit" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="max-w-2xl">
            <p class="eyebrow">Pilihan Menginap</p>
            <h2 class="section-title mt-2">Unit glamping dengan karakter berbeda</h2>
            <p class="mt-3 text-slate-600">Setiap unit kami tampilkan dengan foto yang berbeda agar calon tamu bisa merasakan suasananya secara lebih nyata.</p>
        </div>
        <a href="{{ route('booking.create') }}" class="btn-outline rounded-full">Cek unit tersedia</a>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($units as $unit)
            <article class="unit-card group flex h-full flex-col overflow-hidden">
                <div class="relative h-64 overflow-hidden bg-gradient-to-br {{ $unit->themeGradient() }}">
                    <x-unit-photo :unit="$unit" />
                    <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-slate-950/45 to-transparent"></div>
                    <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-merapi shadow-sm">{{ $unit->category }}</span>
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-display text-2xl font-semibold tracking-[-0.03em]">{{ $unit->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $unit->capacity }} · {{ $unit->stock_total }} unit</p>
                        </div>
                        <span class="rounded-2xl bg-harvest-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-harvest">Stay</span>
                    </div>
                    <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $unit->description }}</p>
                    <ul class="mt-5 grid gap-2 text-sm text-slate-600">
                        @foreach (collect($unit->facilities ?? [])->take(4) as $f)
                            <li class="flex items-center gap-2"><span class="grid h-5 w-5 place-items-center rounded-full bg-paddy-50 text-[11px] text-paddy">✓</span><span>{{ $f }}</span></li>
                        @endforeach
                    </ul>
                    <div class="mt-auto flex items-end justify-between gap-4 pt-6">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Mulai dari</p>
                            <p class="mt-1 text-2xl font-bold text-merapi">{{ rupiah($unit->price_per_night) }}</p>
                            <p class="text-sm text-slate-500">per malam</p>
                        </div>
                        <a href="{{ route('booking.create', ['unit' => $unit->slug]) }}" class="btn-primary rounded-full">Pesan</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
    <div class="grid items-stretch gap-6 lg:grid-cols-[1.1fr_.9fr]">
        <div class="soft-card overflow-hidden p-4 sm:p-5">
            <div class="grid gap-4 md:grid-cols-[1.2fr_.8fr]">
                <div class="overflow-hidden rounded-[1.75rem]">
                    <x-landscape variant="day" class="h-full min-h-[280px] w-full object-cover" />
                </div>
                <div class="grid gap-4">
                    <div class="overflow-hidden rounded-[1.5rem]"><x-landscape variant="dusk" class="h-40 w-full object-cover" /></div>
                    <div class="overflow-hidden rounded-[1.5rem]"><x-landscape variant="night" class="h-40 w-full object-cover" /></div>
                </div>
            </div>
        </div>
        <div class="soft-card p-8">
            <p class="eyebrow">Suasana Properti</p>
            <h2 class="section-title mt-2 !text-[2rem] sm:!text-[2.5rem]">Lebih hangat, lebih nyaman, lebih memorable</h2>
            <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">Area glamping dirancang untuk memberi pengalaman menginap yang santai namun tetap nyaman. Mulai dari eksterior yang unik, ruang unit bernuansa kayu, hingga area komunal yang cocok untuk ngobrol santai.</p>
            <div class="mt-6 grid gap-3 text-sm text-slate-700">
                <div class="info-row"><span>01</span><p>Eksterior unit yang ikonik dan mudah dikenali.</p></div>
                <div class="info-row"><span>02</span><p>Interior hangat dengan fasilitas modern seperti AC dan TV.</p></div>
                <div class="info-row"><span>03</span><p>Area komunal yang cocok untuk santai, acara kecil, atau keluarga.</p></div>
            </div>
        </div>
    </div>
</section>

<section class="experience-section py-20 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-[.95fr_1.05fr]">
            <div>
                <p class="eyebrow !text-harvest-200">Fasilitas Bersama</p>
                <h2 class="mt-2 font-display text-3xl font-semibold tracking-[-0.03em] sm:text-5xl">Bukan cuma tempat tidur, tapi pengalaman menginap.</h2>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-paddy-100/85 sm:text-base">Merapi Glamping cocok untuk tamu yang ingin rehat, menikmati pemandangan, dan menghabiskan waktu santai dengan suasana yang nyaman.</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ([
                    ['🏊', 'Kolam Renang', 'Berenang santai sambil menikmati suasana sekitar.'],
                    ['🎣', 'Pemancingan', 'Pilihan aktivitas sederhana untuk quality time yang tenang.'],
                    ['🔥', 'Area BBQ', 'Cocok untuk kumpul malam dan makan bersama.'],
                    ['🌄', 'View Sawah & Merapi', 'Nuansa alam yang jadi daya tarik utama lokasi.'],
                ] as [$icon, $name, $desc])
                    <div class="experience-card rounded-[1.75rem] border border-white/10 bg-white/5 p-6 backdrop-blur-sm">
                        <span class="text-3xl">{{ $icon }}</span>
                        <h3 class="mt-4 text-lg font-semibold">{{ $name }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-paddy-100/80">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="text-center">
        <p class="eyebrow">Mudah & Cepat</p>
        <h2 class="section-title mt-2">Alur reservasi yang simpel</h2>
    </div>
    <ol class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Pilih unit & tanggal', 'Tentukan unit glamping, tanggal check-in dan check-out sesuai rencana perjalanan Anda.'],
            ['Isi data pemesanan', 'Lengkapi identitas tamu, jumlah unit, dan kebutuhan tambahan bila diperlukan.'],
            ['Lakukan pembayaran', 'Selesaikan pembayaran agar booking terkonfirmasi dan stok unit otomatis terkunci.'],
            ['Datang & nikmati stay', 'Tunjukkan detail booking saat check-in lalu nikmati pengalaman menginap Anda.'],
        ] as $i => [$step, $desc])
            <li class="step-card rounded-[1.8rem] p-6">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-harvest text-lg font-semibold text-white shadow-lg shadow-harvest/25">{{ $i + 1 }}</span>
                <h3 class="mt-5 text-lg font-semibold">{{ $step }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $desc }}</p>
            </li>
        @endforeach
    </ol>
</section>

<section class="bg-canvas-dark py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Tips & Inspirasi</p>
                <h2 class="section-title mt-2">Artikel terbaru</h2>
            </div>
            <a href="{{ route('artikel.index') }}" class="text-sm font-semibold text-paddy hover:underline">Semua artikel →</a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($articles as $article)
                @include('publik.artikel._card', ['article' => $article])
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto grid max-w-7xl gap-10 px-4 py-20 sm:px-6 lg:grid-cols-[.95fr_1.05fr] lg:px-8">
    <div>
        <p class="eyebrow">Lokasi & Kontak</p>
        <h2 class="section-title mt-2">Mudah dijangkau, suasananya tetap tenang</h2>
        <p class="mt-4 text-slate-600">{{ config('glamping.address') }}</p>
        <dl class="mt-8 grid gap-4 sm:grid-cols-2">
            <div class="soft-card p-5"><dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Check-in</dt><dd class="mt-1 text-2xl font-bold text-paddy">{{ config('glamping.check_in_time') }} WIB</dd></div>
            <div class="soft-card p-5"><dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Check-out</dt><dd class="mt-1 text-2xl font-bold text-harvest">{{ config('glamping.check_out_time') }} WIB</dd></div>
            <div class="soft-card p-5"><dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Telepon / WhatsApp</dt><dd class="mt-1 font-semibold">{{ config('glamping.phone') }}</dd></div>
            <div class="soft-card p-5"><dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Email</dt><dd class="mt-1 break-all font-semibold">{{ config('glamping.email') }}</dd></div>
        </dl>
    </div>
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-2 shadow-sm">
        <iframe title="Peta lokasi" class="h-full min-h-[360px] w-full rounded-[1.5rem]" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q={{ urlencode(config('glamping.maps_query')) }}&z=14&output=embed"></iframe>
    </div>
</section>
@endsection
