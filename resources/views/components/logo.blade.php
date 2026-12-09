@props(['light' => false])
<span {{ $attributes->merge(['class' => 'brand-lockup inline-flex items-center gap-3']) }}>
    <span class="brand-mark-wrap inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $light ? 'bg-white/10 ring-1 ring-white/10' : 'bg-white ring-1 ring-slate-200 shadow-sm' }}">
        <img src="{{ asset('images/brand-mark.svg') }}" class="brand-mark h-10 w-10 shrink-0" alt="" width="40" height="40">
    </span>
    <span class="min-w-0 leading-tight">
        <span class="block font-display text-[1.05rem] font-semibold tracking-[-0.03em] {{ $light ? 'text-white' : 'text-merapi' }}">Merapi Glamping</span>
        <span class="block text-[10px] font-bold uppercase tracking-[0.28em] {{ $light ? 'text-paddy-100' : 'text-paddy' }}">Tengah Sawah</span>
    </span>
</span>
