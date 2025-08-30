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
            <p class="mt-2 text-lg">Here’s a quick overview of your activity today.</p>
        </div>

        <!-- Modern Add Post Button -->
        <div class="mb-8 flex justify-end">
            <a href="/admin/create"
               class="inline-flex items-center px-6 py-3 text-white text-lg font-semibold rounded-xl shadow-lg 
                      bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 
                      hover:from-pink-500 hover:to-indigo-500 transition duration-300 ease-in-out transform hover:-translate-y-1 hover:scale-105">
                ➕ Add New Post
            </a>
        </div>
        
        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Card 1 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">📊 Total Posts</h3>
                <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">120</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">+5 this week</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">👥 Users</h3>
                <p class="text-3xl font-bold text-green-600 dark:text-green-400 mt-2">350</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">+12 new today</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">💬 Comments</h3>
                <p class="text-3xl font-bold text-pink-600 dark:text-pink-400 mt-2">890</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">+30 this month</p>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mt-10 bg-white dark:bg-gray-800 p-8 rounded-2xl shadow">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">📌 Recent Activity</h3>
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                <li class="py-3 flex items-center justify-between">
                    <span class="text-gray-700 dark:text-gray-300">You published a new post</span>
                    <span class="text-sm text-gray-500">2 hrs ago</span>
                </li>
                <li class="py-3 flex items-center justify-between">
                    <span class="text-gray-700 dark:text-gray-300">New user registered</span>
                    <span class="text-sm text-gray-500">5 hrs ago</span>
                </li>
                <li class="py-3 flex items-center justify-between">
                    <span class="text-gray-700 dark:text-gray-300">3 new comments received</span>
                    <span class="text-sm text-gray-500">1 day ago</span>
                </li>
            </ul>
        </div>
    </div>
</x-app-layout>
