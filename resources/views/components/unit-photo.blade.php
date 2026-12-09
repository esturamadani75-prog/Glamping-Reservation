@props(['unit'])
@php
    $slug = $unit->slug;
    $candidates = [
        public_path('images/merapi/'.$slug.'.png'),
        public_path('images/merapi/'.$slug.'.jpg'),
    ];
    $assetPath = collect($candidates)->first(fn ($path) => is_file($path));
    $src = $assetPath ? asset(str_replace(public_path().DIRECTORY_SEPARATOR, '', $assetPath)) : $unit->image_url;
@endphp
@if($src)
    <img src="{{ $src }}" alt="{{ $unit->name }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
    <div hidden class="photo-unavailable">Foto belum tersedia</div>
@else
    <div class="photo-unavailable"><span>{{ $unit->name }}</span><small>Foto unit belum tersedia</small></div>
@endif
