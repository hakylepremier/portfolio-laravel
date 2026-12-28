@php
    $skills = [
        'HTML & CSS', 'JavaScript', 'Tailwind CSS', 'React JS', 'Sass', 'Pug JS', 'Laravel', 'Inertia JS', 'Livewire',
        'React Native', 'Expo Router',
    ];
@endphp

<x-layouts::app>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 dark:text-white" data-theme="mytheme">
        <header class="flex flex-col h-screen hero-background">
            <div class="bg-gray-200 border-b border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                <x-navigation class="max-w-6xl p-4 m-auto" panel="bg-gray-200 dark:bg-gray-800"
                    link="hover:bg-gray-300 dark:hover:bg-gray-900" />
            </div>
            <section class="relative flex items-center justify-center flex-1">
                <div class="relative w-full">
                    <div class="flex flex-col items-center justify-center max-w-3xl gap-8 pb-12 mx-auto">
                        <h1 class="px-2 text-3xl font-bold text-center uppercase sm:text-4xl md:text-5xl">
                            Hello, I'm Humphrey Yeboah
                        </h1>
                        <h2 class="px-8 text-center">
                            I'm a full stack web and mobile app developer, a robotics enthusiast and a lifelong learner.
                            Let me help put your business online.
                        </h2>
                        <a href="#contact" class="text-white btn btn-primary">Let's talk</a>
                    </div>
                    <x-social-links
                        class="absolute top-0 left-0 flex flex-col gap-1 p-1 bg-gray-300 rounded max-[900px]:hidden dark:bg-gray-800"
                        link="p-3 hover:bg-accent hover:text-gray-800" />
                </div>
            </section>
        </header>

        <main>
            <div class="bg-gray-200 dark:bg-gray-800">
                <section class="max-w-6xl px-8 py-20 mx-auto sm:px-16 lg:py-24" id="about">
                    <x-section-heading title="About Me" size="text-2xl md:text-3xl" class="pb-16 lg:pb-20">
                        Here you will find more information about me, what I do, and my current skills mostly in terms of
                        programming and technology
                    </x-section-heading>
                    <div class="grid gap-12 md:grid-cols-2 md:gap-6 lg:gap-4">
                        <article>
                            <h4 class="pb-6 text-xl font-bold sm:pb-8">Get to know me!</h4>
                            <div class="flex flex-col gap-6 pb-8 md:max-w-md dark:text-gray-300">
                            <p>
                                I am a Full Stack web developer and mobile app developer based in
                                Ghana. Check out some of my work in the Projects section.
                            </p>
                            <p>
                                I started my tech journey in high school where I participated in
                                robotics competitions with my high school. I went on to pursue
                                Actuarial Science in university where I fell in love with software,
                                specifically web development. In university I also learnt to make
                                mobile apps, first with low code tools and then with react native.
                            </p>
                            <p>
                                I also taught robotics during my time in university to broaden my
                                understanding of technology outside software alone. After completing
                                my Bachelor's degree I taught basic web development in a high school
                                for a year.
                            </p>
                            <p>
                                I'm open to job opportunities where I can contribute, learn and
                                grow. You can also reach out to me if you want me to build your next
                                website or mobile app.
                            </p>
                            </div>
                            <a href="#contact" class="text-white btn btn-primary">Let's talk</a>
                        </article>
                        <article>
                            <h4 class="pb-6 text-xl font-bold sm:pb-8">Skills</h4>
                            <div class="text-white">
                                @foreach ($skills as $skill)
                                    <div class="inline-flex px-4 py-2 mb-2 text-sm rounded-md bg-neutral">{{ $skill }}</div>
                                @endforeach
                            </div>
                        </article>
                    </div>
                </section>
            </div>

            <section class="max-w-6xl px-4 py-20 mx-auto lg:py-24">
                <x-section-heading title="Projects" size="text-2xl md:text-3xl" class="pb-12 lg:pb-20">
                    Here are a few projects I have worked on.
                </x-section-heading>
                <div class="flex flex-col items-center justify-center gap-12 sm:gap-20">
                    @forelse ($projects as $project)
                        <article>
                            <div class="p-4 bg-gray-300 rounded-3xl md:p-8 dark:bg-gray-800">
                                <x-project-image :$project />
                            </div>
                            <h3 class="py-6 text-xl font-bold text-center">{{ $project->title }}</h3>
                            <p class="text-center">{{ $project->summary }}</p>
                            <div class="flex items-center justify-center gap-4 pt-6">
                                <a href="{{ route('projects.show', $project) }}" class="text-gray-800 btn btn-accent">Learn More</a>
                                @foreach ($project->links->where('order', '>=', 10) as $link)
                                    <a href="{{ $link->url }}" class="text-white btn btn-primary" target="_blank"
                                        rel="noopener noreferrer">{{ $link->title ?: $link->link_type->title }}</a>
                                @endforeach
                            </div>
                        </article>
                    @empty
                        <p class="text-center">No projects available at the moment</p>
                    @endforelse
                </div>
            </section>

            <div class="bg-gray-200 dark:bg-gray-800">
                <x-contact-section class="px-4 py-24" />
            </div>
        </main>
    </div>

    <x-site-footer width="max-w-4xl">
        <p class="hidden pt-4 text-center text-gray-300 dark:block">
            Background photo by Felix Mittermeier: https://www.pexels.com/photo/blue-universe-956981/
        </p>
    </x-site-footer>
</x-layouts::app>
