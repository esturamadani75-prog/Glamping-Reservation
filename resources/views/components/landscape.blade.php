{{-- Foto properti Merapi Glamping Tengah Sawah; variant dipertahankan untuk kompatibilitas. --}}
@props(['variant' => 'day'])
@php
    $map = [
        'day' => 'images/merapi/exterior-garden.png',
        'dusk' => 'images/merapi/lounge.png',
        'night' => 'images/merapi/hall.png',
    ];
    $src = asset($map[$variant] ?? $map['day']);
@endphp
<img src="{{ $src }}" alt="Suasana Merapi Glamping Tengah Sawah" {{ $attributes->class(['h-full w-full object-cover object-center']) }}>
