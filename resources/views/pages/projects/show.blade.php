<x-layouts::app>
    <header class="max-w-5xl px-4 m-auto md:px-8 lg:px-4">
        <x-navigation class="py-8" />

        <section class="relative flex flex-col gap-4 py-8 border-gray-200 border-y-2 dark:border-gray-700">
            <h1 class="text-3xl font-bold">{{ $project->title }}</h1>
            <p class="text-gray-600 dark:text-gray-400">{{ $project->description ?: $project->summary }}</p>
            <div>
                <h3 class="text-xl font-bold">Category</h3>
                <p class="text-gray-600 dark:text-gray-400">{{ $project->category->title }}</p>
            </div>
            <div>
                <h3 class="text-xl font-bold">Links</h3>
                <div class="flex gap-2">
                    @forelse ($project->links as $link)
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                            class="font-bold underline text-[#6895d2] underline-offset-2">{{ $link->title ?: $link->link_type->title }}</a>
                    @empty
                        <p class="text-sm font-bold text-gray-400">No links added</p>
                    @endforelse
                </div>
            </div>
            <div>
                <h3 class="text-xl font-bold">Stack</h3>
                <div class="flex flex-wrap gap-2 pt-2">
                    @forelse ($project->stacks as $stack)
                        <p class="px-2 py-1 text-xs text-white bg-red-500 rounded-3xl">{{ $stack->title }}</p>
                    @empty
                        <p class="text-sm font-bold text-gray-400">No stack added</p>
                    @endforelse
                </div>
            </div>
        </section>
    </header>

    <main class="max-w-5xl px-4 m-auto md:px-8 lg:px-4">
        <div class="py-4 border-b-2 border-gray-200 sm:py-8 dark:border-gray-700">
            <x-project-image :$project image="border border-gray-300" />

            @if ($project->content)
                <div
                    class="pt-8 dark:text-white prose-headings:pt-4 prose-headings:pb-2 prose-headings:text-xl prose-headings:font-bold prose-headings:text-gray-600 dark:prose-headings:text-white prose-h1:text-4xl prose-h2:text-3xl prose-h3:text-2xl prose-p:py-2 prose-a:border-b-2 prose-a:border-red-500 prose-a:hover:font-bold prose-a:hover:border-[#8ec7d2] prose-ol:list-decimal prose-ul:list-disc prose-li:ml-4 prose-pre:pt-2">
                    {!! Str::markdown($project->content) !!}
                </div>
            @else
                <p class="pt-8 text-gray-400">Information yet to be added</p>
            @endif
        </div>
    </main>

    <x-contact-section class="px-4 pt-8 pb-16 md:pt-16" />

    <x-site-footer />
</x-layouts::app>
