@props(['width' => 'max-w-5xl'])

<footer class="py-12 bg-gray-300 dark:bg-gray-950">
    <div class="m-auto md:px-8 {{ $width }}">
        <div class="flex gap-4 px-8 pb-6 border-b border-gray-600 md:px-0">
            <article class="flex-1">
                <h2 class="pb-2 text-lg font-bold uppercase dark:text-white">Humphrey Yeboah</h2>
                <p>A full stack and mobile developer ready to help to bring your business online.</p>
            </article>
            <article>
                <h2 class="pb-2 text-lg font-bold uppercase dark:text-white">Socials</h2>
                <x-social-links class="grid grid-cols-2 sm:block"
                    link="p-2 hover:bg-gray-400 hover:text-white dark:hover:bg-gray-800" />
            </article>
        </div>
        <p class="px-8 pt-6 text-center">
            &copy; Copyright {{ now()->year }}, Made by
            <a href="{{ route('home') }}"
                class="pb-1 font-bold border-b border-gray-600 hover:text-[#0d6a87] dark:text-white dark:border-white dark:hover:text-gray-300">Humphrey
                Yeboah</a>
        </p>
    </div>

    {{ $slot }}
</footer>
