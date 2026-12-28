@php
    $title = 'I build data pipelines and the web apps on top of them';
    $intro = "I'm a data and full-stack engineer in Accra. I clean up messy data, then build the API and the screens people use it through. Drag across these made-up claims to see the first part.";

    // Made-up claims, each as it arrives and after the pipeline. A leading ! turns the cell amber.
    $columns = [['itm desc', 'visit_dt', 'MEMBER NO', 'plan', 'amt'], ['Item', 'Visit', 'Member', 'Plan', 'Amount']];
    $claims = [
        [['PARACETMOL 500MG TAB', '14/3/25', 'M-1042', 'Plus', '45'], ['Paracetamol 500 mg', '2025-03-14', '1042', 'Basic', '45.00']],
        [['FBC', '2025-09-02', '1042', 'Plus', 'GHS 120.00'], ['Full blood count', '2025-09-02', '1042', 'Plus', '120.00']],
        [['full blood cnt', '05-Jan-25', 'm1077', '', '120'], ['Full blood count', '2025-01-05', '1077', 'Basic', '120.00']],
        [['GP CONSULT', '11.07.25', '1103', 'PLUS', '80,00'], ['Consultation, GP', '2025-07-11', '1103', 'Plus', '80.00']],
        [['consultation(gp)', '2025/7/11', '1103', 'Plus', '80'], ['Consultation, GP', '2025-07-11', '1103', 'Plus', '!Duplicate']],
        [['MALARIA RDT', '30/02/25', '1088', 'basic', '60.0'], ['Malaria rapid test', '!No such date', '1088', 'Basic', '60.00']],
        [['Paracetamol tabs 500', '1/10/25', 'M 1088', '-', '45'], ['Paracetamol 500 mg', '2025-10-01', '1088', 'Basic', '45.00']],
    ];
@endphp

<section class="hero" x-data="claimsHero" :style="{ '--seam': seam + '%' }">
    @foreach (['As it arrives', 'After the pipeline'] as $layer => $label)
        @php($clean = $layer === 1)
        <div @class(['hero-layer', 'hero-clean' => $clean])>
            @if ($clean)
                <h1 class="title-hero">{{ $title }}</h1>
            @else
                <p class="title-hero" aria-hidden="true">{{ $title }}</p>
            @endif
            <p class="mt-7 mb-18 max-w-[44ch] text-[clamp(18px,1.6vw,22px)] leading-[1.45]" @if (! $clean) aria-hidden="true" @endif>{{ $intro }}</p>
            <table class="claims" aria-label="Made-up claims, {{ lcfirst($label) }}">
                <thead>
                    <tr>
                        @foreach ($columns[$layer] as $column)
                            <th scope="col">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($claims as $claim)
                        <tr>
                            @foreach ($claim[$layer] as $cell)
                                <td @class(['text-amber' => str_starts_with($cell, '!')])>{{ ltrim($cell, '!') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p @class(['pt-[18px] pb-[26px] text-[17px] font-medium', 'text-right' => $clean])>{{ $label }}</p>
        </div>
    @endforeach

    <input type="range" min="2" max="98" value="51" :value="seam" @input="move" class="scrub bottom-0 left-0 h-[534px] w-full"
        aria-label="How much of the table is cleaned up">
    <div class="hero-line" aria-hidden="true"></div>
    <div class="hero-grip grip" aria-hidden="true">
        <svg width="28" height="16" viewBox="0 0 28 16" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M8 2 2 8l6 6M20 2l6 6-6 6" />
        </svg>
    </div>
</section>
