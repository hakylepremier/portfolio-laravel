{{-- One drawing as it looks on the website. The frame grows to fit it. --}}
<iframe title="{{ Str::headline($name) }}" loading="lazy" src="{{ route('preview.drawing', ['drawing' => $name, 'theme' => $theme], false) }}"
    wire:key="{{ $name }}-{{ $theme }}" x-data
    x-on:load="new ResizeObserver(([entry]) => $el.style.height = `${Math.ceil(entry.target.offsetHeight)}px`).observe($el.contentDocument.querySelector('main'))"
    style="display: block; width: 100%; height: 320px; border: 0; border-radius: 12px"></iframe>
