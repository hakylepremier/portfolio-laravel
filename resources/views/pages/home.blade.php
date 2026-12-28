@php
    $skills = [
        'Data' => 'Python, SQL, Polars, Postgres, Prefect, Pydantic',
        'Web' => 'TypeScript, React, Next.js, Laravel, Django, FastAPI',
        'In production, still learning' => 'Go, Temporal',
        'Shipping it' => 'Docker, GitHub Actions',
    ];
    $email = config('app.public_email');
@endphp

<x-layouts::app description="I'm a data and full-stack engineer in Accra. I clean up messy data, then build the API and the screens people use it through.">
    <x-site-header />

    <main>
        <x-claims-hero />

        <div id="work">
            @foreach ($work as $project)
                <x-work-band :$project />
            @endforeach
        </div>

        <section id="side" class="band band-light py-[clamp(80px,9vw,128px)]">
            <h2 class="title-small mb-10">Web apps I've built on the side</h2>
            <div class="flex flex-col gap-[clamp(36px,4vw,56px)]">
                @foreach ($side as $project)
                    <div class="grid items-baseline gap-x-8 gap-y-2.5 wide:grid-cols-2">
                        <h3 class="title-band"><a href="{{ route('projects.show', $project) }}" class="link-large">{{ $project->title }}</a></h3>
                        <p class="text-(--soft)">{{ $project->summary }}</p>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('projects.index') }}" class="button mt-14">See all projects</a>
        </section>

        <section id="about" class="band pt-[clamp(80px,10vw,144px)]">
            <div class="grid gap-x-8 gap-y-10 wide:grid-cols-12">
                <div class="wide:col-span-7">
                    <h2 class="title-small mb-6">About</h2>
                    <p class="max-w-[30em] text-[clamp(22px,2.3vw,32px)] leading-[1.35] tracking-[-0.015em]">
                        I studied actuarial science at KNUST and came to software through robotics and web development, which I
                        then taught for a year. Since 2024 I've built data pipelines and internal web apps at a health insurer in
                        Accra.
                    </p>
                    <p class="mt-6 max-w-[34em] text-(--soft)">
                        I'm also finishing an MSc in Big Data Analytics at the University of Ghana, with a thesis on survival
                        models for health data.
                    </p>
                </div>
                <dl class="flex flex-col gap-[22px] wide:col-span-4 wide:col-start-9">
                    @foreach ($skills as $area => $tools)
                        <div>
                            <dt class="font-semibold">{{ $area }}</dt>
                            <dd class="mt-1 text-(--soft)">{{ $tools }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        <section id="contact" class="band pt-[clamp(88px,11vw,160px)] pb-[clamp(56px,6vw,88px)]">
            <h2 class="title-small mb-4">Hit one of these problems yourself? Tell me how you solved it.</h2>
            <a href="mailto:{{ $email }}"
                class="link-large inline-block max-w-full text-[clamp(25px,6.6vw,96px)] leading-[1.15] font-[560] tracking-[-0.045em]">{{ $email }}</a>
            <div class="mt-[clamp(56px,6vw,88px)] grid gap-x-8 gap-y-10 wide:grid-cols-2">
                <div class="flex flex-col items-start gap-1">
                    <a href="https://www.linkedin.com/in/humphrey-yeboah-9850881b3/" class="py-[9px]">LinkedIn</a>
                    <a href="https://github.com/hakylepremier" class="py-[9px]">GitHub</a>
                </div>
                <livewire:contact-form />
            </div>
        </section>
    </main>
</x-layouts::app>
