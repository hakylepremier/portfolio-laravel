{{-- Three working weeks each. By hand took two to three weeks, so the last one is lighter. --}}
@php
    $calendars = [
        ['By hand', '2–3 weeks', 'A three-week calendar with every working day filled in'],
        ['With the tool', '10 minutes', 'The same calendar, empty except for a thin blue strip on the first Monday'],
    ];
@endphp

<div class="grid gap-x-[clamp(32px,5vw,80px)] gap-y-14 wide:grid-cols-2">
    @foreach ($calendars as [$label, $time, $description])
        <div>
            <div class="title-small">{{ $label }}</div>
            <div @class(['number mt-1 text-[clamp(40px,5.2vw,76px)] leading-[1.05] font-medium tracking-[-0.06em]', 'text-blue' => $loop->last])>{{ $time }}</div>
            <div class="mt-7 grid grid-cols-5 gap-1.5" role="img" aria-label="{{ $description }}">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri'] as $day)
                    <span class="pb-1 text-base text-(--soft)">{{ $day }}</span>
                @endforeach
                @for ($day = 0; $day < 15; $day++)
                    <span @class(['aspect-4/3 overflow-hidden rounded', $loop->last ? 'bg-fill' : ($day < 10 ? 'bg-bar' : 'bg-bar-light')])>
                        @if ($loop->last && $day === 0)
                            <span class="block h-[9%] bg-blue"></span>
                        @endif
                    </span>
                @endfor
            </div>
        </div>
    @endforeach
</div>
