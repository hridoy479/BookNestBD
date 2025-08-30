<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Manage Blog Posts
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <!-- Category Filter -->
            <form action="{{ route('admin.posts.index') }}" method="GET">
                <select name="category_id" onchange="this.form.submit()"
                        class="rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200
                               focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @if(request('category_id') == $category->id) selected @endif>{{ $category->name }}</option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('admin.create') }}"
               class="inline-flex items-center px-6 py-3 text-white text-lg font-semibold rounded-xl shadow-lg
                      bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500
                      hover:from-pink-500 hover:to-indigo-500 transition duration-300 ease-in-out transform hover:-translate-y-1 hover:scale-105">
                ➕ Add New Post
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($blogs as $blog)
                <div class="bg-white dark:bg-gray-900 shadow-lg rounded-2xl overflow-hidden flex flex-col">
                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6 flex-grow">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-200 mb-2">{{ $blog->title }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <span class="font-semibold">{{ $blog->category->name ?? 'N/A' }}</span> &bull; {{ $blog->created_at->format('M d, Y') }}
                        </p>
                    </div>
                    <div class="p-6 bg-gray-50 dark:bg-gray-800 flex justify-end items-center">
                        <a href="{{ route('admin.posts.edit', $blog) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200 font-semibold">Edit</a>
                        <form action="{{ route('admin.posts.destroy', $blog) }}" method="POST" class="inline-block ml-4" onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-200 font-semibold">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $blogs->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
