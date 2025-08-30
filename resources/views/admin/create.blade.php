<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ✍️ Create a New Blog Post
        </h2>
    </x-slot>

    <div class="py-10 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-900 shadow-lg rounded-2xl overflow-hidden">

            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">📝 New Post</h3>
                <span class="text-sm text-gray-500 dark:text-gray-400">Admin Dashboard</span>
            </div>

            <!-- Form -->
            <div class="p-6">
                <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Post Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter your post title"
                               class="mt-2 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200
                               focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3" required>
                    </div>
                    <div>
                        <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Post excerpt</label>
                        <input type="text" id="excerpt" name="excerpt" placeholder="Enter your post title"
                               class="mt-2 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200
                               focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3" required>
                    </div>

                    <!-- Content -->
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Post Content</label>
                        <textarea id="content" name="content" rows="8" placeholder="Write your post content here..."
                                  class="mt-2 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200
                                  focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3"></textarea>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Image</label>
                        <input type="file" id="image" name="image"
                               class="mt-2 block w-full text-sm text-gray-500 dark:text-gray-400
                                      file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold file:bg-indigo-600 file:text-white
                                      hover:file:bg-indigo-700">
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                        <select id="category_id" name="category_id"
                                class="mt-2 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200
                                focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-4">
                        <button type="reset"
                                class="px-6 py-2 rounded-xl bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200
                                hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-6 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 shadow-md transition">
                            Publish Post 🚀
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </x-app-layout>
