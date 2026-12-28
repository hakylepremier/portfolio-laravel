@props(['text'])

@php
    // Wide tables scroll sideways inside their own box.
    $html = str_replace(
        ['<table>', '</table>'],
        ['<div class="data-table" tabindex="0"><table>', '</table></div>'],
        Str::markdown($text ?? ''),
    );
@endphp

<div {{ $attributes->class('reading') }}>{!! $html !!}</div>
