@props(['project'])

{{-- One main project on the homepage. The background also decides where the summary goes. --}}
@php
    $theme = $project->theme->value;
    $url = $project->hasStory() ? route('projects.show', $project) : null;
@endphp

<section class="band band-{{ $theme }} py-[clamp(80px,10vw,152px)]">
    <div class="grid gap-x-8 gap-y-6 wide:grid-cols-12 wide:items-end">
        <h2 @class(['title-band', $theme === 'dark' ? 'wide:col-span-7' : 'max-w-[17ch] wide:col-span-12'])>
            @if ($url)
                <a href="{{ $url }}" class="link-large link-quiet">{{ $project->title }}</a>
            @else
                {{ $project->title }}
            @endif
        </h2>
        @if ($theme === 'dark')
            <p class="text-(--soft) wide:col-span-5">{{ $project->summary }}</p>
        @elseif ($theme === 'blue')
            <p class="max-w-[34ch] text-[clamp(24px,2.2vw,30px)] leading-[1.35] font-medium wide:col-span-12">{{ $project->summary }}</p>
        @endif
    </div>

    @if ($project->cover)
        <div class="mt-[clamp(40px,5vw,72px)]">
            <x-blocks :blocks="$project->cover" />
        </div>
    @elseif ($project->photo)
        <img src="{{ asset('storage/'.$project->photo[0]) }}" alt="" class="mt-[clamp(40px,5vw,72px)] w-full rounded-[14px]" loading="lazy">
    @endif

    @if ($theme === 'light')
        <p class="mt-[clamp(40px,4.5vw,64px)] max-w-[52em] text-(--soft)">{{ $project->summary }}</p>
    @endif

    @if ($url)
        <a href="{{ $url }}" class="button mt-10">{{ $project->button_text ?: 'Read more' }}</a>
    @endif
</section>
