<?php

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new
#[Title('Projects')]
#[Layout('layouts::app', ['description' => 'Data and web projects by Humphrey Yeboah.'])]
class extends Component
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
    <x-site-header />

    <main>
        <div class="band pt-[clamp(48px,7vw,104px)] pb-[clamp(48px,5vw,72px)]">
            <h1 class="title-page">Projects</h1>
            <div class="part pb-0">
                <p class="text-(--soft)">Everything I've written up, from work and from my own time.</p>
                <label class="flex max-w-xl flex-col gap-1.5 text-[17px]">
                    Search
                    <input type="search" wire:model.live.debounce="search" class="field">
                </label>
            </div>
        </div>

        <div class="band band-light py-[clamp(56px,7vw,104px)]">
            <div class="grid gap-x-[clamp(32px,5vw,80px)] gap-y-[clamp(48px,6vw,88px)] wide:grid-cols-2">
                @forelse ($this->projects as $project)
                    <article class="card" wire:key="{{ $project->id }}">
                        @if ($project->photo)
                            <a href="{{ route('projects.show', $project) }}" tabindex="-1" aria-hidden="true"
                                class="mb-6 block overflow-hidden rounded-[14px] border border-fill">
                                <img src="{{ asset('storage/'.$project->photo[0]) }}" alt="" loading="lazy"
                                    class="aspect-8/5 w-full object-cover object-top">
                            </a>
                        @endif
                        <h2 class="title-part"><a href="{{ route('projects.show', $project) }}" class="link-large">{{ $project->title }}</a></h2>
                        <p class="mt-3 max-w-[36em] text-(--soft)">{{ $project->summary }}</p>
                        <p class="mt-3 text-[17px] text-(--quiet)">{{ $project->types->pluck('title')->prepend($project->stage->name)->join(', ') }}</p>
                    </article>
                @empty
                    <p>No projects match that search.</p>
                @endforelse
            </div>
        </div>
    </main>
</div>
