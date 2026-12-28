{{-- Made-up numbers. The rate is claims paid divided by premium. --}}
@php
    $premium = 1_000_000;
    $months = collect([
        'January' => 62, 'February' => 58, 'March' => 66, 'April' => 71, 'May' => 64, 'June' => 69,
        'July' => 75, 'August' => 72, 'September' => 68, 'October' => 77, 'November' => 74, 'December' => 70,
    ])->map(fn ($rate, $name) => compact('name', 'rate'))->values();
@endphp

<div class="flex flex-wrap overflow-hidden rounded-[14px] bg-raised text-paper" x-data="claimsPlatform(@js($months), {{ $premium }})">
    <div class="min-w-0 flex-[999_1_460px] p-[clamp(20px,3vw,44px)]">
        <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
            <div>
                <div class="text-soft">Utilisation rate, <span x-text="monthName">October</span></div>
                <div class="number mt-2 text-[clamp(56px,7.5vw,108px)] leading-none font-medium tracking-[-0.06em]" x-text="rate">77.0%</div>
            </div>
            <dl class="grid grid-cols-[auto_auto] gap-x-6 gap-y-1 text-[17px]">
                <dt class="text-soft">Claims paid</dt>
                <dd class="number text-right" x-text="paid">770,000.00</dd>
                <dt class="text-soft">Premium</dt>
                <dd class="number text-right">{{ number_format($premium, 2) }}</dd>
            </dl>
        </div>
        <div class="mt-9 flex h-65 gap-[clamp(3px,.6vw,10px)]" role="group" aria-label="Pick a month">
            @foreach ($months as $i => $month)
                <button type="button" class="group flex h-full min-w-0 flex-1 items-end" @click="month = {{ $i }}"
                    aria-label="{{ $month['name'] }}, {{ $month['rate'] }}%" aria-pressed="{{ $i === 9 ? 'true' : 'false' }}" :aria-pressed="month === {{ $i }}">
                    <span class="block w-full rounded-t-[3px] bg-bar transition-colors group-hover:bg-bar-light group-aria-pressed:bg-blue" style="height: {{ $month['rate'] / 0.8 }}%"></span>
                </button>
            @endforeach
        </div>
        <div class="number mt-2.5 flex justify-between text-base text-soft"><span>Jan</span><span>Dec</span></div>
    </div>

    <div class="flex min-w-0 flex-[1_1_330px] flex-col gap-[18px] bg-panel p-[clamp(20px,3vw,44px)]">
        <div class="title-small">Export the year</div>
        <div role="group" aria-label="File format" class="flex gap-2">
            @foreach (['CSV', 'Excel', 'Parquet'] as $format)
                <button type="button" class="pill flex-1" @click="pickFormat('{{ $format }}')"
                    aria-pressed="{{ $format === 'Parquet' ? 'true' : 'false' }}" :aria-pressed="format === '{{ $format }}'">{{ $format }}</button>
            @endforeach
        </div>
        <ol class="mt-1.5 flex flex-1 flex-col gap-3.5">
            @foreach (['Start with an export id', 'Stream the rows', 'Upload the file', null] as $i => $step)
                <li class="group flex items-center gap-3.5 text-soft data-done:text-paper" :data-done="step > {{ $i }}">
                    <span aria-hidden="true" class="size-3.5 flex-none rounded-[3px] bg-bar transition-colors group-data-done:bg-green"></span>
                    @if ($step)
                        {{ $step }}
                    @else
                        <span><span x-text="format">Parquet</span> file ready</span>
                    @endif
                </li>
            @endforeach
        </ol>
        <p class="sr-only" role="status" x-text="finished ? format + ' file ready' : ''"></p>
        <button type="button" class="button-blue" @click="runExport" x-text="finished ? 'Run it again' : 'Run the export'">Run the export</button>
    </div>
</div>
