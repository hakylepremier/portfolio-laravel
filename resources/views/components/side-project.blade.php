@props(['project'])

<div class="grid items-baseline gap-x-8 gap-y-2.5 wide:grid-cols-2">
    <h3 class="title-band"><a href="{{ route('projects.show', $project) }}" class="link-large">{{ $project->title }}</a></h3>
    <p class="text-(--soft)">{{ $project->summary }}</p>
</div>
