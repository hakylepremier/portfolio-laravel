<x-filament-panels::page>
    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
        @foreach ($groups as [$heading, $description, $projects])
            <x-filament::section :$heading :$description>
                <ol class="-my-3 divide-y divide-gray-200 dark:divide-white/10">
                    @forelse ($projects as $project)
                        <li>
                            <a href="{{ route('filament.admin.resources.projects.edit', $project) }}"
                                class="group flex items-center gap-3 py-3 font-medium">
                                @if ($heading === 'Main work')
                                    <span aria-hidden="true" @class([
                                        'size-4 flex-none rounded border border-gray-300 dark:border-white/20',
                                        'bg-ink' => $project->theme === \App\Enums\Theme::Dark,
                                        'bg-paper' => $project->theme === \App\Enums\Theme::Light,
                                        'bg-blue' => $project->theme === \App\Enums\Theme::Blue,
                                    ])></span>
                                @endif
                                <span class="min-w-0 flex-1 truncate group-hover:underline">{{ $project->title }}</span>
                                @if (! $project->hasStory())
                                    <span class="text-sm font-normal text-amber-700 dark:text-amber">No write-up</span>
                                @endif
                                <span class="font-mono text-sm font-normal text-gray-500 dark:text-gray-400" title="Order">{{ $project->order }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="py-3 text-gray-500 dark:text-gray-400">None right now.</li>
                    @endforelse
                </ol>
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>
