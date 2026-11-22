@extends('layout.app')

@section('title', 'Projects')

@section('content')
    <div class="space-y-10">

    <section aria-labelledby="projects-title">
        <h1 id="projects-title" class="text-3xl font-bold text-blue-700 dark:text-blue-400">Projects</h1>
        <p class="mt-2 text-lg text-slate-600 dark:text-slate-400">Things I have built lately</p>
    </section>

    @foreach ($projects as $project)
        <article aria-labelledby="project-{{ $project['id'] }}-title" class="border-t border-slate-300 dark:border-neutral-700 pt-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                <img src="{{ asset('img/projects/' . $project['image']) }}" alt="{{ $project['image_alt'] }}" loading="lazy"
                    class="mx-auto max-h-[32rem] w-auto rounded-md shadow-lg">

                <div>
                    <h2 id="project-{{ $project['id'] }}-title" class="text-2xl font-bold text-blue-700 dark:text-blue-400">{{ $project['title'] }}</h2>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $project['subtitle'] }}</p>

                    <p class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed">{{ $project['description'] }}</p>

                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach (array_map('trim', explode(',', $project['technologies'])) as $tech)
                            <li class="px-3 py-1 text-sm rounded-full border border-slate-300 dark:border-neutral-700">{{ $tech }}</li>
                        @endforeach
                    </ul>

                    <div class="mt-6 flex flex-wrap gap-4">
                        <a href="{{ $project['github_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="py-2 px-5 text-sm rounded-md font-semibold text-white border border-blue-600 bg-blue-600 hover:bg-blue-700 transition-all">
                            View on GitHub
                        </a>
                        @if ($project['download_url'])
                            <a href="{{ $project['download_url'] }}" target="_blank" rel="noopener noreferrer"
                                class="py-2 px-5 text-sm rounded-md font-semibold border border-slate-300 dark:border-neutral-700 hover:border-blue-600 hover:text-blue-700 dark:hover:text-blue-400 transition-all">
                                Download APK
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    @endforeach

    </div>
@endsection