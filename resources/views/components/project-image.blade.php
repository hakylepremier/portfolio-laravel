@props(['project', 'image' => '', 'caption' => 'bottom-[7%] md:bottom-[10%] lg:bottom-16 lg:text-xl'])

@if ($project->photo)
    <img src="{{ asset('storage/'.$project->photo[0]) }}" alt="" class="w-full rounded-xl {{ $image }}">
@else
    <div class="relative w-full">
        <img src="{{ Vite::asset('resources/images/no-project-image.webp') }}" alt="" class="w-full rounded-xl">
        <p class="absolute left-0 w-full text-sm font-bold text-center text-gray-700 uppercase md:text-base {{ $caption }}">
            Project Image Unavailable
        </p>
    </div>
@endif
