@php
    $boxes = [
        ['Dashboard', 'Next.js', 0, 0],
        ['API', 'Go', 256, 0],
        ['Database', 'Postgres', 512, 0],
        ['Finished file', 'fetched via the API', 0, 152],
        ['Export worker', 'Go and Temporal', 256, 152],
    ];
    $arrows = ['M184 40H249', 'M440 40H505', 'M348 80V145', 'M440 192H604V87', 'M256 192H191'];
@endphp

<div class="panel overflow-x-auto" tabindex="0">
    <svg viewBox="-1 -1 698 234" class="mx-auto block w-174 max-w-none" role="img"
        aria-label="The dashboard, built with Next.js, talks to an API written in Go. The API reads from a Postgres database and starts an export worker built with Go and Temporal. The worker reads from the database and makes a finished file, which is fetched through the API.">
        <defs>
            <marker id="arrow" orient="auto" markerWidth="5" markerHeight="5" refX="1" refY="2">
                <path d="M0 0 4 2 0 4Z" fill="#92adc9" />
            </marker>
        </defs>
        @foreach ($arrows as $arrow)
            <path d="{{ $arrow }}" fill="none" stroke="#92adc9" stroke-width="2" marker-end="url(#arrow)" />
        @endforeach
        @foreach ($boxes as [$name, $detail, $x, $y])
            @php($main = $name === 'API')
            <g text-anchor="middle" fill="currentColor" font-size="{{ $main ? 19 : 16 }}">
                <rect x="{{ $x }}" y="{{ $y }}" width="184" height="80" rx="8" fill="{{ $main ? '#137fec' : '#1a2734' }}" stroke="{{ $main ? '#137fec' : '#6f8ca9' }}" />
                <text x="{{ $x + 92 }}" y="{{ $y + 35 }}" font-weight="700">{{ $name }}</text>
                <text x="{{ $x + 92 }}" y="{{ $y + ($main ? 60 : 57) }}" @if ($main) font-weight="700" @endif>{{ $detail }}</text>
            </g>
        @endforeach
    </svg>
</div>
