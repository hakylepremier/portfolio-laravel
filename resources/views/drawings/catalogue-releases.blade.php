{{-- Three releases of a small catalogue. The names and ids are made up. --}}
@php
    $names = ['FBC', 'FULL BLOOD COUNT', 'CBC (AUTO)', 'CHEST XRAY PA', 'X-RAY CHEST', 'SCAN'];
    $blood = ['T-01', 'Full blood count'];
    $chest = ['T-02', 'Chest X-ray'];
    $releases = [
        [
            'items' => [$blood, $blood, null, $chest, null, null],
            'changes' => [['Added', 'T-01 Full blood count'], ['Added', 'T-02 Chest X-ray'], ['Held back', '3 names']],
        ],
        [
            'items' => [$blood, $blood, $blood, $chest, ['T-03', 'X-ray, chest'], null],
            'changes' => [['Added', 'CBC (AUTO) to T-01'], ['Added', 'T-03 X-ray, chest'], ['Held back', '1 name']],
        ],
        [
            'items' => [$blood, $blood, $blood, $chest, $chest, null],
            'changes' => [['Merged', 'T-03 into T-02, same test'], ['Old id kept', 'T-03 points to T-02'], ['Held back', '1 name']],
        ],
    ];
@endphp

<div class="flex flex-wrap overflow-hidden rounded-[14px] bg-raised text-paper" x-data="catalogueReleases(@js($releases))">
    <div class="min-w-0 flex-[999_1_460px] p-[clamp(20px,3vw,44px)]">
        <div class="grid grid-cols-2 gap-x-6 pb-3 text-[17px] text-soft" aria-hidden="true">
            <span>Name on the bill</span>
            <span>What it is</span>
        </div>
        <ul x-ref="names">
            @foreach ($names as $i => $name)
                <li class="grid min-h-17 grid-cols-2 items-center gap-x-6 border-t border-line py-2 leading-[1.3]">
                    <span class="number min-w-0 text-[clamp(15px,1.5vw,19px)]">{{ $name }}</span>
                    <span class="min-w-0">
                        <span @class(['font-semibold', 'text-amber' => ! $releases[0]['items'][$i]]) :class="{ 'text-amber': ! releases[release].items[{{ $i }}] }"
                            x-text="releases[release].items[{{ $i }}]?.[1] ?? 'Not sure yet'">{{ $releases[0]['items'][$i][1] ?? 'Not sure yet' }}</span>
                        <span class="number block text-base text-soft"
                            x-text="releases[release].items[{{ $i }}]?.[0] ?? ''">{{ $releases[0]['items'][$i][0] ?? '' }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="flex min-w-0 flex-[1_1_330px] flex-col gap-[18px] bg-panel p-[clamp(20px,3vw,44px)] max-wide:order-first">
        <div class="title-small">Pick a version</div>
        <div role="group" aria-label="Version" class="flex gap-2">
            @foreach ($releases as $i => $release)
                <button type="button" class="pill flex-1" @click="release = {{ $i }}" aria-label="Version {{ $i + 1 }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}" :aria-pressed="release === {{ $i }}">{{ $i + 1 }}</button>
            @endforeach
        </div>
        <div class="mt-3" aria-live="polite">
            <div class="text-soft">What changed in version <span x-text="release + 1">1</span></div>
            <dl class="mt-4 flex flex-col gap-4">
                @foreach ($releases[0]['changes'] as $i => [$kind, $change])
                    <div>
                        <dt class="text-[17px] text-soft" x-text="releases[release].changes[{{ $i }}][0]">{{ $kind }}</dt>
                        <dd class="font-semibold" x-text="releases[release].changes[{{ $i }}][1]">{{ $change }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</div>
