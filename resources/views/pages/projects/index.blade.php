<?php

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    #[Url(as: 's', history: true)]
    public string $search = '';

    /**
     * @return Collection<int, Project>
     */
    #[Computed]
    public function projects(): Collection
    {
        return Project::published()
            ->with(['stage', 'types'])
            ->whereAny(['title', 'summary', 'description'], 'like', "%{$this->search}%")
            ->get();
    }
};
?>

<div>
    <header class="px-4 m-auto max-w-7xl md:px-8">
        <x-navigation class="py-8" />

        <section class="relative py-8 border-gray-200 border-y-2 dark:border-gray-700">
            <div class="flex justify-between gap-2 md:gap-0">
                <article>
                    <h1 class="text-3xl font-bold">The projects I've worked on</h1>
                    <p class="max-w-lg pt-4 pb-6 text-gray-500 lg:pb-8 dark:text-gray-400">
                        This is where you'll find all the projects I'm working on. I have split them up into groups to
                        make it easy to navigate.
                    </p>
                </article>
                <article class="flex flex-col items-start gap-2 bg-transparent md:flex-row md:gap-4" data-theme="mytheme">
                    <div class="tooltip tooltip-accent" data-tip="Github Profile">
                        <a href="https://github.com/hakylepremier" aria-label="Github Profile" target="_blank"
                            rel="noopener noreferrer"><i
                                class="text-[32px] hover:text-[36px] fa-brands fa-github transition-all"></i></a>
                    </div>
                    <div class="tooltip tooltip-accent" data-tip="Frontend Mentor Profile">
                        <a href="https://www.frontendmentor.io/profile/hakylepremier" target="_blank"
                            rel="noopener noreferrer"><img src="{{ Vite::asset('resources/images/fm-logo.jpeg') }}"
                                alt="Frontend Mentor Profile"
                                class="w-8 h-8 transition-all border border-gray-300 rounded-full hover:scale-110 dark:border-none"></a>
                    </div>
                </article>
            </div>
            <div class="flex flex-col gap-6 md:items-start">
                <div class="px-4 py-2 bg-red-500 rounded-3xl dark:bg-red-700 focus-within:ring-2 focus-within:ring-accent">
                    <input type="text" wire:model.live.debounce="search" placeholder="Search" aria-label="Search projects"
                        class="font-bold text-white outline-none placeholder:font-normal placeholder:text-white dark:placeholder:text-gray-200">
                </div>
            </div>
            <p
                class="absolute bottom-0 px-4 text-xl font-bold text-gray-300 -translate-x-1/2 translate-y-1/2 bg-white left-1/2 dark:text-gray-600 dark:bg-[#1d232a]">
                Projects
            </p>
        </section>
    </header>

    <main class="px-4 pb-8 m-auto max-w-7xl md:pt-8 md:px-8">
        <section
            class="gap-8 border-b-2 border-gray-200 divide-y divide-gray-600 md:grid md:grid-cols-2 md:pt-8 md:pb-20 md:divide-y-0 dark:border-gray-700">
            @forelse ($this->projects as $project)
                <article class="relative py-8 md:py-0" wire:key="{{ $project->id }}">
                    <div class="flex justify-between gap-2 pb-4">
                        <a href="{{ route('projects.show', $project) }}">
                            <h2 class="text-base font-semibold max-w-60 lg:max-w-xs lg:text-xl">{{ $project->title }}</h2>
                        </a>
                        <div class="flex flex-col items-end justify-end gap-2">
                            <p class="text-sm lg:text-base">{{ $project->stage->name }}</p>
                            <div class="flex flex-wrap items-end justify-end gap-2 max-w-64">
                                @forelse ($project->types as $type)
                                    <p class="px-2 py-1 text-sm text-white bg-red-500 rounded-[1.9rem] lg:text-base dark:bg-red-800">
                                        {{ $type->title }}</p>
                                @empty
                                    <p class="text-sm font-bold text-gray-600">No type added</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('projects.show', $project) }}">
                        <figure class="relative">
                            <x-project-image :$project caption="bottom-[7%] lg:bottom-8"
                                image="aspect-[8/5] object-cover border border-gray-300 dark:border-none" />

                            @if ($loop->odd)
                                <div
                                    class="absolute hidden w-px bg-gray-300 -translate-y-1/2 translate-x-1/2 md:block h-3/4 dark:bg-gray-600 top-1/2 -right-4">
                                </div>
                            @endif
                        </figure>
                        <p class="pt-4 text-sm lg:text-base">{{ $project->summary }}</p>
                    </a>
                    <div
                        class="absolute hidden w-3/4 h-px -translate-x-1/2 translate-y-1/2 bg-gray-300 md:block dark:bg-gray-600 -bottom-4 left-1/2">
                    </div>
                </article>
            @empty
                <h2 class="col-span-2 text-center">No projects</h2>
            @endforelse
        </section>

        <x-contact-section class="px-2 pt-8 pb-16 md:pt-16 md:px-8" />
    </main>

    <x-site-footer />
</div>
