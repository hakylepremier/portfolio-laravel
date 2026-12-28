@props(['data'])

<figure>
    <img src="{{ asset('storage/'.$data['file']) }}" alt="{{ $data['alt'] ?? '' }}" class="w-full rounded-xl" loading="lazy">
    @if ($data['caption'] ?? null)
        <figcaption class="caption mt-[18px]">{{ $data['caption'] }}</figcaption>
    @endif
</figure>
