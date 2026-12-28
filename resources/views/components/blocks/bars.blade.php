@props(['data'])

<x-blocks.panel :caption="$data['caption'] ?? null">
    <div class="flex flex-col gap-6 text-[18px]">
        @foreach ($data['items'] ?? [] as $item)
            <div>
                <div class="flex flex-wrap items-baseline justify-between gap-x-4">
                    <span>{{ $item['label'] }}</span>
                    <span class="font-mono text-[28px] font-semibold">{{ $item['value'] }}</span>
                </div>
                <div class="mt-2.5 h-7 overflow-hidden rounded-[3px] bg-ink">
                    <div @class(['h-full min-w-1 rounded-[3px]', ($item['highlight'] ?? false) ? 'bg-blue' : 'bg-quiet'])
                        style="width: {{ (float) $item['percent'] }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
</x-blocks.panel>
