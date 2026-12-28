@props(['link', 'icon' => 'text-lg'])

@php
    $links = [
        'linkedin' => ['LinkedIn', 'https://www.linkedin.com/in/humphrey-yeboah-9850881b3/'],
        'x-twitter' => ['X', 'https://www.twitter.com/hakylepremier'],
        'github' => ['GitHub', 'https://github.com/hakylepremier'],
        'facebook' => ['Facebook', 'https://facebook.com/humphrey.yeboah.5'],
    ];
@endphp

<div {{ $attributes }}>
    @foreach ($links as $name => [$label, $url])
        <a href="{{ $url }}" aria-label="{{ $label }}" class="transition-colors rounded {{ $link }}" target="_blank"
            rel="noopener noreferrer"><i class="fa-brands fa-{{ $name }} {{ $icon }}"></i></a>
    @endforeach
</div>
