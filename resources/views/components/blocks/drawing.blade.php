@props(['data'])

{{-- The name must be one of the files in resources/views/drawings. --}}
@if (array_key_exists($data['name'] ?? '', \App\Filament\Blocks\CaseStudyBlocks::drawings()))
    <figure>
        @include('drawings.'.$data['name'])
        @if ($data['caption'] ?? null)
            <figcaption class="caption mt-[18px]">{{ $data['caption'] }}</figcaption>
        @endif
    </figure>
@endif
