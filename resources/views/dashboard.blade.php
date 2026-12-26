<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Dashboard</h2>
                <p class="text-sm text-gray-500 mt-1">Only your posts are shown here.</p>
            </div>

            <a href="{{ route('posts.create') }}"
               class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-500">
                + Create Post
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $post)
                <div class="bg-white rounded-2xl shadow overflow-hidden">

                    <div class="p-5">
                        <h3 class="font-bold text-lg">
                            <a class="text-blue-700 underline" href="{{ route('posts.show', $post) }}">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $post->created_at->format('M d, Y') }}</p>

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('posts.edit', $post) }}"
                               class="px-3 py-2 rounded-lg bg-gray-900 text-white hover:bg-gray-700 text-sm">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('posts.destroy', $post) }}">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this post?')"
                                        class="px-3 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500 text-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-600">You have not created any posts yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>