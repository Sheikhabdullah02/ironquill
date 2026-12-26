<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Search</h2>
                <p class="text-sm text-gray-500 mt-1">Safe search (no SQL injection).</p>
            </div>
            <a href="{{ route('posts.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-gray-700">
                Back
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow p-6">
            <form method="GET" action="{{ route('search') }}" class="flex gap-2">
                <input name="q" value="{{ $q }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                       placeholder="Search posts...">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-500">
                    Search
                </button>
            </form>

            @if($q !== '')
                <p class="mt-5 text-gray-700">Results for: <strong>{{ $q }}</strong></p>

                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($posts as $post)
                        <div class="border rounded-xl p-4 hover:shadow-sm transition">
                            <h3 class="font-bold">
                                <a class="text-blue-700 underline" href="{{ route('posts.show', $post) }}">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">By {{ $post->user->name ?? 'Unknown' }}</p>
                        </div>
                    @empty
                        <p class="text-gray-600">No results.</p>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</x-app-layout>