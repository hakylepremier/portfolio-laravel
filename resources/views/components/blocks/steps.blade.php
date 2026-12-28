@props(['data'])

<figure>
    <ol class="flex flex-col gap-1 overflow-hidden rounded-md text-base text-paper">
        @foreach ($data['items'] ?? [] as $item)
            @php($main = $item['highlight'] ?? false)
            <li @class(['flex flex-wrap items-baseline justify-between gap-x-4 px-4 py-3', $main ? 'bg-blue text-[19px] font-bold text-white' : 'bg-panel'])>
                <span>{{ $item['label'] }}</span>
                <span @class(['font-mono', 'text-[15px] text-soft' => ! $main])>{{ $item['detail'] ?? '' }}</span>
            </li>
        @endforeach
    </ol>
    @if ($data['caption'] ?? null)
        <figcaption class="caption mt-[18px]">{{ $data['caption'] }}</figcaption>
    @endif
</figure>
