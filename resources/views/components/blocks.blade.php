@props(['blocks' => []])

{{-- Draws each saved block with the view of the same name. Unknown types are skipped. --}}
@foreach ($blocks ?? [] as $block)
    @if (view()->exists('components.blocks.'.$block['type']))
        <x-dynamic-component :component="'blocks.'.$block['type']" :data="$block['data']" />
    @endif
@endforeach
