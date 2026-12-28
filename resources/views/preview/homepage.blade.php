<x-layouts::app title="Homepage section">
    <main>
        @if ($project->section === \App\Enums\HomepageSection::Main)
            <x-work-band :$project />
        @elseif ($project->section === \App\Enums\HomepageSection::Side)
            <div class="band band-light py-[clamp(80px,9vw,128px)]">
                <x-side-project :$project />
            </div>
        @else
            <p class="band py-16">This project isn't on the homepage. Pick a homepage section and save to see it here.</p>
        @endif
    </main>
</x-layouts::app>
