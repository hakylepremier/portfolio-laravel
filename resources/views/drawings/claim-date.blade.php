{{-- One member's year. They move from Basic to Plus on 1 July. --}}
<div x-data="claimDate">
    <div class="relative pt-19" :style="{ '--day': day / 364 }" style="--day: 0.198">
        <div class="relative z-1 mb-2.5 w-fit bg-(--band) pr-3 text-(--soft)">One row, updated each time</div>
        <div class="flex h-21 items-center justify-end rounded-md bg-line pr-5 text-2xl font-semibold text-paper">Plus</div>
        <div class="relative z-1 mt-6.5 mb-2.5 w-fit bg-(--band) pr-3 text-(--soft)">A dated record for every change</div>
        <div class="flex h-21 gap-1 text-2xl">
            <div class="flex w-[49.6%] items-center rounded-l-md bg-blue pl-5 font-bold text-white">Basic</div>
            <div class="flex flex-1 items-center justify-end rounded-r-md bg-line pr-5 font-semibold text-paper">Plus</div>
        </div>
        <div class="number relative mt-2.5 h-7 text-base text-(--soft)">
            <span class="absolute left-0">Jan</span>
            <span class="absolute left-[49.6%]">Jul</span>
            <span class="absolute right-0">Dec</span>
        </div>

        <input type="range" min="0" max="364" value="72" x-model.number="day" :aria-valuetext="date" class="scrub inset-0 size-full"
            aria-label="Day of the claim">
        <div class="grip pointer-events-none absolute top-0 left-[calc(var(--day)*100%)] translate-x-[calc(var(--day)*-100%)] rounded-md bg-paper px-4 py-2 font-semibold whitespace-nowrap text-ink"
            aria-hidden="true">Claim on <span class="number" x-text="date">14 Mar</span></div>
        <div class="pointer-events-none absolute top-11 bottom-8.5 left-[calc(var(--day)*100%)] -ml-0.5 w-1 bg-paper" aria-hidden="true"></div>
    </div>

    <div class="mt-10 grid gap-x-8 gap-y-5 text-[clamp(22px,2.2vw,30px)] leading-[1.3] tracking-[-0.015em] wide:grid-cols-2" aria-live="polite">
        <p>The updated row says <b>Plus</b>.
            <span class="text-amber" :class="{ 'text-amber': early }" x-text="early ? 'That\'s wrong.' : 'That\'s right.'">That's wrong.</span>
        </p>
        <p>The dated records say <b x-text="early ? 'Basic' : 'Plus'">Basic</b>. That's right.</p>
    </div>
</div>
