<x-layouts::app title="Drawing">
    <main class="band band-{{ $theme->value }} py-10">
        @include('drawings.'.$drawing)
    </main>
</x-layouts::app>
