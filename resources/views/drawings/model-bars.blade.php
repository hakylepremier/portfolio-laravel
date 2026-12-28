{{-- Share of names each model could label on its own. Drawn for the blue background. --}}
@php
    $models = [
        ['Compare how it\'s spelt', '44%', 44.1, 'bg-paper text-ink'],
        ['Compare what it means', '25%', 24.8, 'bg-ink text-paper'],
    ];
@endphp

<div class="flex flex-col gap-3.5">
    @foreach ($models as [$label, $share, $width, $colours])
        <div class="flex items-center gap-6">
            <div class="{{ $colours }} flex h-[clamp(88px,10vw,148px)] flex-none items-center px-[clamp(12px,2vw,28px)]" style="width: {{ $width }}%">
                <span class="number text-[clamp(30px,6vw,84px)] font-medium tracking-[-0.03em]">{{ $share }}</span>
            </div>
            <div class="text-[clamp(24px,2.2vw,30px)] leading-[1.2] font-semibold">{{ $label }}</div>
        </div>
    @endforeach
</div>
