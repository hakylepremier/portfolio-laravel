@props(['data'])

<x-blocks.panel :caption="$data['caption'] ?? null">
    @if (filled($data['markers'] ?? null))
        <div class="relative h-14 font-mono text-[15px]">
            @foreach ($data['markers'] as $marker)
                <div class="absolute inset-y-0 border-l-2 border-paper pl-2.5 leading-[1.4]" style="left: {{ (float) $marker['position'] }}%">
                    <b>{{ $marker['label'] }}</b><br>{{ $marker['date'] ?? '' }}
                </div>
            @endforeach
        </div>
    @endif
    <div class="flex gap-1">
        @foreach ($data['segments'] ?? [] as $segment)
            <div class="min-w-0" style="flex: {{ (float) $segment['size'] }} 1 0%">
                <div @class([
                    'p-4 text-[19px] font-bold',
                    'rounded-l-md' => $loop->first,
                    'rounded-r-md' => $loop->last,
                    ($segment['highlight'] ?? false) ? 'bg-blue text-white' : 'bg-quiet text-ink',
                ])>{{ $segment['label'] }}</div>
                <div class="mt-2.5 font-mono text-sm text-soft">{{ $segment['dates'] ?? '' }}</div>
            </div>
        @endforeach
    </div>
</x-blocks.panel>
