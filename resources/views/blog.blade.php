@extends('layout.app')

@section('title', 'Blog')

@section('content')
    <main class="flex-1 max-w-7xl mx-auto w-full p-6 space-y-10">

        <section aria-labelledby="blog-title">
            <h1 id="blog-title" class="text-3xl font-bold text-blue-700 dark:text-blue-400">Blog</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-400">Stories and thoughts from my journey</p>
        </section>

        @extends('layout.app')

@section('title', 'Blog')

@section('content')
    <main class="flex-1 max-w-7xl mx-auto w-full p-6 space-y-10">

        <section aria-labelledby="blog-title">
            <h1 id="blog-title" class="text-3xl font-bold text-blue-700 dark:text-blue-400">Blog</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-400">Stories and thoughts from my journey</p>
        </section>

        @foreach ($posts as $post)
            <article aria-labelledby="post-{{ $post['id'] }}-title" class="border-t border-slate-300 dark:border-neutral-700 pt-12">
                <h2 id="post-{{ $post['id'] }}-title" class="text-2xl font-bold text-blue-700 dark:text-blue-400">{{ $post['title'] }}</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    By {{ $post->user->name }} · {{ $post->created_at->format('d M Y') }}
                </p>                
                <img src="{{ asset('img/blog/' . $post['image']) }}" alt="{{ $post['image_alt'] }}" loading="lazy"
                    class="mt-6 w-full max-w-md aspect-video object-cover rounded-md shadow-lg">

                <div class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed whitespace-pre-line">{{ $post['body'] }}</div>

                @if ($post['quote'])
                    <blockquote class="mt-4 border-l-4 border-blue-700 dark:border-blue-400 pl-4 italic text-slate-600 dark:text-slate-400">
                        <p>{{ $post['quote'] }}</p>
                        <p class="mt-1 text-sm not-italic">{{ $post['quote_translation'] }}</p>
                    </blockquote>
                @endif
            </article>
        @endforeach
  
    </main>
@endsection

    </main>
@endsection