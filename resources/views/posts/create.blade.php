<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Post</h2>
                <p class="text-sm text-gray-500 mt-1">Write something valuable and secure.</p>
            </div>
            <a href="{{ route('posts.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-gray-700">
                Back
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow p-6">
            <form method="POST" action="{{ route('posts.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input name="title" value="{{ old('title') }}"
                           class="mt-2 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Content</label>
                    <textarea name="content" rows="10"
                              class="mt-2 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Write your post...">{{ old('content') }}</textarea>
                    @error('content') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-500">
                        Publish
                    </button>

                    <a href="{{ route('posts.index') }}"
                       class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-800 font-medium hover:bg-gray-200">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>