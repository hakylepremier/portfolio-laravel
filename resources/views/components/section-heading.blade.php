@props(['title', 'size' => 'text-3xl'])

<div {{ $attributes->class('flex flex-col items-center justify-center gap-3 sm:gap-6') }}>
    <h2 class="font-bold text-center uppercase {{ $size }}">{{ $title }}</h2>
    <div class="w-8 h-1 bg-red-500 rounded"></div>
    <h3 class="max-w-4xl text-center">{{ $slot }}</h3>
</div>
