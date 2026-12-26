<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">All Posts</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">A modern, secure Laravel blog</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('search') }}"
                   class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-gray-700 transition">
                    Search
                </a>

                @auth
                    <a href="{{ route('posts.create') }}"
                       class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-500 transition">
                        + Create Post
                    </a>
                @endauth
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Hero --}}
        <div class="rounded-2xl overflow-hidden bg-gradient-to-r from-gray-900 via-gray-800 to-gray-700 text-white p-8 md:p-12 mb-10">
            <h1 class="text-3xl md:text-4xl font-bold">Write. Publish. Stay safe.</h1>
            <p class="mt-2 text-white/80 max-w-2xl">
                A vulnerable PHP blog, rebuilt so that the old attacks no longer work.
            </p>

            <div class="mt-5 flex flex-wrap gap-3 text-sm">
                <span class="px-3 py-1 rounded-full bg-white/10">Laravel</span>
                <span class="px-3 py-1 rounded-full bg-white/10">Eloquent ORM</span>
                <span class="px-3 py-1 rounded-full bg-white/10">CSRF</span>
                <span class="px-3 py-1 rounded-full bg-white/10">Auth</span>
            </div>
        </div>

        {{-- Featured --}}
        @if($featured)
            <div class="mb-8">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Featured</h3>
                    <span class="text-sm text-gray-500 dark:text-gray-400">Latest post</span>
                </div>

                <a href="{{ route('posts.show', $featured) }}"
                   class="block bg-white dark:bg-slate-900 rounded-2xl shadow hover:shadow-lg hover:-translate-y-1 transition duration-200 overflow-hidden">
                    <div>

                        <div class="p-6">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                {{ $featured->title }}
                            </h4>

                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                By {{ $featured->user->name ?? 'Unknown' }} • {{ $featured->created_at->format('M d, Y') }}
                            </p>

                            <p class="text-gray-700 dark:text-gray-200 mt-4">
                                {{ \Illuminate\Support\Str::limit($featured->content, 220) }}
                            </p>

                            <div class="mt-5 inline-flex items-center gap-2 text-blue-700 dark:text-blue-400 font-medium">
                                Read featured →
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endif

        {{-- Grid --}}
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">More posts</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($posts as $post)
                <article class="bg-white dark:bg-slate-900 rounded-2xl shadow hover:shadow-lg hover:-translate-y-1 transition duration-200 overflow-hidden">

                    <div class="p-5">
                        <h3 class="font-bold text-lg leading-snug">
                            <a class="text-gray-900 dark:text-gray-100 hover:text-blue-700 dark:hover:text-blue-400 transition"
                               href="{{ route('posts.show', $post) }}">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            By {{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at->format('M d, Y') }}
                        </p>

                        <p class="text-gray-700 dark:text-gray-200 mt-3">
                            {{ \Illuminate\Support\Str::limit($post->content, 110) }}
                        </p>

                        <div class="mt-4">
                            <a href="{{ route('posts.show', $post) }}"
                               class="inline-flex items-center gap-2 text-sm font-medium text-blue-700 dark:text-blue-400 hover:underline">
                                Read more →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="text-gray-600 dark:text-gray-300">No posts yet.</div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $posts->links() }}
        </div>

    </div>
</x-app-layout>