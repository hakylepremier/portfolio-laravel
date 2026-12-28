@props(['panel' => 'bg-white dark:bg-[#1d232a]', 'link' => 'hover:bg-gray-100 dark:hover:bg-[#15191e]'])

@php
    $links = [
        'Home' => route('home'),
        'Projects' => route('projects.index'),
        'About' => route('home').'#about',
        'Contact' => '#contact',
    ];
@endphp

<nav {{ $attributes->class('flex items-center justify-between w-full') }} x-data="{ open: false }">
    <a href="{{ route('home') }}">
        <img src="{{ Vite::asset('resources/images/LOGO.svg') }}" alt="Humphrey Yeboah" class="w-8 h-8">
    </a>
    <div @click.outside="open = false">
        <button type="button" @click="open = ! open" aria-label="Open menu"
            class="block px-3 py-1 text-gray-500 rounded cursor-pointer dark:text-white dark:hover:text-accent sm:hidden {{ $link }}">
            <i class="fa-solid fa-bars"></i>
        </button>

        <ul class="fixed top-0 z-10 flex flex-col w-56 h-screen pt-2 transition-all border-l border-gray-200 divide-y divide-gray-200 dark:border-gray-900 dark:divide-gray-700 sm:static sm:z-auto sm:flex-row sm:w-auto sm:h-auto sm:gap-4 sm:pt-0 sm:border-l-0 sm:divide-y-0 {{ $panel }}"
            :class="open ? 'right-0' : '-right-56'" x-cloak>
            <li class="flex justify-end px-4 sm:hidden">
                <button type="button" @click="open = false" aria-label="Close menu"
                    class="p-2 px-4 text-gray-500 rounded cursor-pointer dark:text-white dark:hover:text-accent {{ $link }}">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </li>
            @foreach ($links as $label => $url)
                <li @click="open = false">
                    <a href="{{ $url }}"
                        class="block p-4 transition-colors sm:p-0 sm:hover:bg-transparent sm:hover:text-red-500 dark:sm:hover:bg-transparent dark:sm:hover:text-gray-400 {{ $link }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>
