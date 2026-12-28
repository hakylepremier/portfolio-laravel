<div class="panel">
    <div role="img" aria-label="Twelve reports, one of them amber" class="grid grid-cols-12 gap-[clamp(4px,.8vw,12px)]">
        @for ($report = 1; $report <= 12; $report++)
            <span @class(['aspect-3/4 rounded', $report === 8 ? 'bg-amber' : 'bg-bar'])></span>
        @endfor
    </div>
</div>
