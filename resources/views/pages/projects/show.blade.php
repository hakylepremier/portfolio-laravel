@php
    $lead = $project->description ?: $project->summary;
    $next = $project->next();
@endphp

<x-layouts::app :title="$project->title" :description="Str::limit($project->summary, 200)">
    <x-site-header :links="['All work' => route('projects.index'), 'Contact' => route('home').'#contact']" />

    <main>
        <div class="band pt-[clamp(64px,9vw,136px)] pb-[clamp(56px,6vw,88px)]">
            @unless ($project->published)
                <p class="mb-6 font-semibold text-amber">Draft. Only you can see this page.</p>
            @endunless
            <h1 class="title-page">{{ $project->title }}</h1>
            <div class="part pt-[clamp(36px,4vw,56px)] pb-0">
                <div class="text-[18px] text-(--soft)">
                    @if ($project->stacks->isNotEmpty())
                        <p>Built with {{ $project->stacks->pluck('title')->join(', ') }}</p>
                    @endif
                    @if ($project->links->isNotEmpty())
                        <p class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-paper">
                            @foreach ($project->links as $link)
                                <a href="{{ $link->url }}">{{ $link->title ?: $link->link_type->title }}</a>
                            @endforeach
                        </p>
                    @endif
                </div>
                <p class="max-w-[28em] text-[clamp(22px,2.2vw,32px)] leading-[1.35] tracking-[-0.015em]">{{ $lead }}</p>
            </div>
        </div>

        <div class="band band-light pt-[clamp(28px,3vw,48px)] pb-[clamp(64px,8vw,112px)] text-[20px] leading-[1.6]">
            @if ($project->blocks)
                @foreach ($project->parts() as $part)
                    <section class="part">
                        <div>
                            @if ($part['heading'])
                                <h2 class="title-part">{{ $part['heading'] }}</h2>
                            @endif
                        </div>
                        <div class="flex flex-col gap-8">
                            <x-blocks :blocks="$part['blocks']" />
                        </div>
                    </section>
                @endforeach
            @else
                <div class="py-[clamp(36px,4.4vw,64px)]">
                    @foreach ($project->photo ?? [] as $photo)
                        <img src="{{ asset('storage/'.$photo) }}" alt="" class="mb-8 w-full rounded-[14px] border border-fill" @if (! $loop->first) loading="lazy" @endif>
                    @endforeach
                    @if ($project->content)
                        <x-markdown :text="$project->content" class="mx-auto max-w-[36em]" />
                    @else
                        <p>I haven't written this one up yet.</p>
                    @endif
                </div>
            @endif

            <div class="part">
                <a href="{{ route('projects.index') }}" class="justify-self-start font-semibold">Back to all work</a>
                @if ($project->note())
                    <p class="max-w-[36em] text-[17px] text-(--quiet)">{{ $project->note() }}</p>
                @endif
            </div>
        </div>
    </main>

    @if ($next)
        <nav aria-label="Read next">
            <a href="{{ route('projects.show', $next) }}" class="band group block py-[clamp(48px,6vw,88px)] no-underline">
                <span class="block text-(--soft)">Read next</span>
                <span class="title-next link-large mt-2 block decoration-blue group-hover:underline">{{ $next->title }}</span>
            </a>
        </nav>
    @endif
</x-layouts::app>
