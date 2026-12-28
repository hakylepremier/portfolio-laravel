@props(['caption' => null])

<figure class="panel">
    {{ $slot }}
    @if ($caption)
        <figcaption>{{ $caption }}</figcaption>
    @endif
</figure>
