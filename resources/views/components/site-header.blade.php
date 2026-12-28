@props(['links' => null])

@php
    $home = route('home');
    $links ??= [
        'Work' => $home.'#work',
        'Side projects' => $home.'#side',
        'About' => $home.'#about',
        'Contact' => $home.'#contact',
    ];
@endphp

<header class="band flex flex-wrap items-center justify-between gap-x-8 gap-y-1 py-4">
    <a href="{{ $home }}" class="flex min-h-11 items-center gap-3 font-semibold no-underline">
        <img src="{{ Vite::asset('resources/images/logo/haky-logo-small-dark.svg') }}" alt="" width="38" height="44">
        Humphrey Yeboah
    </a>
    <nav aria-label="Main" class="flex flex-wrap gap-x-7 text-[17px]">
        @foreach ($links as $label => $url)
            <a href="{{ $url }}" class="link-quiet py-[9px]">{{ $label }}</a>
        @endforeach
    </nav>
</header>
