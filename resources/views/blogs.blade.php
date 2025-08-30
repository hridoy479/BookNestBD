@extends('layouts.layout')

@section('title', 'Blogs | BOOKNEST BD')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-24">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Explore Our Blogs</h1>
            <p class="text-lg md:text-xl opacity-90 max-w-2xl mx-auto">Dive into book reviews, literary insights, and recommendations curated for every reader.</p>
        </div>
    </section>

    <!-- Search Bar -->
    <div class="container mx-auto px-4 -mt-12">
        <form action="{{ route('blogs') }}" method="GET" class="flex justify-center shadow-lg bg-white rounded-lg overflow-hidden max-w-3xl mx-auto">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search blogs..."
                class="w-full px-5 py-4 focus:outline-none focus:ring-2 focus:ring-primary rounded-l-lg"
            >
            <button
                type="submit"
                class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-4 font-medium rounded-r-lg hover:from-indigo-600 hover:to-purple-600 transition-all"
            >
                Search
            </button>
        </form>
    </div>

    <!-- Category Filter -->
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('blogs', ['search' => request('search')]) }}" class="px-5 py-2 rounded-full text-sm font-medium {{ !request('category_id') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition-colors">All Categories</a>
            @foreach($categories as $category)
                <a href="{{ route('blogs', ['category_id' => $category->id, 'search' => request('search')]) }}" class="px-5 py-2 rounded-full text-sm font-medium {{ request('category_id') == $category->id ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition-colors">{{ $category->name }}</a>
            @endforeach
        </div>
    </div>

    <!-- Blog Cards -->
    <section class="container mx-auto px-4 py-20">
        @if(count($blogs)>0)
        <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($blogs as $blog)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">

                    <div class="relative overflow-hidden">

                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-64 object-cover transition-transform duration-500 hover:scale-105">
                        @if($blog->category)
                            <div class="absolute top-4 left-4 bg-primary/90 text-white px-3 py-1 rounded-full text-sm font-semibold">{{ $blog->category->name }}</div>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col justify-between h-64">
                        <div>
                            <h2 class="text-2xl font-bold mb-3 hover:text-primary transition-colors">
                                <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                            </h2>
                            <p class="text-gray-600 mb-5 line-clamp-3">{{ $blog->excerpt }}</p>
                        </div>
                        <div class="flex justify-between items-center mt-auto">
                            <a href="{{ route('blogs.show', $blog->slug) }}" class="inline-block bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-5 py-2 rounded-full hover:from-indigo-600 hover:to-purple-600 transition-all font-medium">Read More</a>
                            <span class="text-gray-400 text-sm">{{ $blog->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @else
            <div class="text-center text-black-500 h-50 text-[#706f6c]"> No Books Uploaded</div>
        @endif

        <!-- Pagination -->
        <div class="mt-16 flex justify-center">
            {{ $blogs->links('pagination::tailwind') }}
        </div>
    </section>
@endsection
