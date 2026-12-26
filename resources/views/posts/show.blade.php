<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $post->title }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    By {{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at->format('M d, Y') }}
                </p>
            </div>
            <a href="{{ route('posts.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-gray-700">
                Back
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="p-6">
                <div class="prose max-w-none">
                    {{ $post->content }}
                </div>

                @auth
                    @if ($post->user_id === auth()->id())
                        <div class="mt-6 flex gap-3">
                            <a href="{{ route('posts.edit', $post) }}"
                               class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-500">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('posts.destroy', $post) }}">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this post?')"
                                        class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="text-lg font-bold">Comments</h3>

            <div class="mt-4 space-y-4">
                @forelse ($post->comments as $c)
                    <div class="border rounded-xl p-4">
                        <p class="text-sm text-gray-500">
                            {{ $c->user->name ?? 'Unknown' }} • {{ $c->created_at->format('M d, Y H:i') }}
                        </p>
                        <div class="mt-2 whitespace-pre-line text-gray-800">
                            {{ $c->comment }}
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">No comments yet.</p>
                @endforelse
            </div>

            @auth
                <form class="mt-6" method="POST" action="{{ route('comments.store', $post) }}">
                    @csrf
                    <label class="block text-sm font-medium text-gray-700">Add Comment</label>
                    <textarea name="comment" rows="3"
                              class="mt-2 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                    @error('comment') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror

                    <button type="submit"
                            class="mt-3 px-5 py-2.5 rounded-lg bg-gray-900 text-white hover:bg-gray-700">
                        Post Comment
                    </button>
                </form>
            @else
                <p class="mt-4 text-gray-600">
                    <a class="text-blue-600 underline" href="/login">Login</a> to comment.
                </p>
            @endauth
        </div>

    </div>
</x-app-layout>