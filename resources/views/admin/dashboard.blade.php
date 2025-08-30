<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Welcome Card -->
        <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white p-8 rounded-2xl shadow-lg mb-8">
            <h1 class="text-3xl font-bold">👋 Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="mt-2 text-lg">Here’s a quick overview of your site's activity.</p>
        </div>


        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Card 1 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">📊 Total Posts</h3>
                <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ $totalPosts }}</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">📚 Total Categories</h3>
                <p class="text-3xl font-bold text-green-600 dark:text-green-400 mt-2">{{ $totalCategories }}</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">👥 Total Users</h3>
                <p class="text-3xl font-bold text-pink-600 dark:text-pink-400 mt-2">{{ $totalUsers }}</p>
            </div>
        </div>

        <!-- Recent Posts Table -->
        <div class="mt-10 bg-white dark:bg-gray-800 p-8 rounded-2xl shadow">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">📝 Recent Posts</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700">
                            <th class="p-3">Title</th>
                            <th class="p-3">Category</th>
                            <th class="p-3">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPosts as $post)
                        <tr class="border-b dark:border-gray-700">
                            <td class="p-3">{{ $post->title }}</td>
                            <td class="p-3">{{ $post->category->name ?? 'N/A' }}</td>
                            <td class="p-3">{{ $post->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>