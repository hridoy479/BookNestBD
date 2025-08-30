@extends('layouts.layout')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-cover bg-center bg-no-repeat text-white py-20"
             style="background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1200&q=80');">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>

        <!-- Content -->
        <div class="relative container mx-auto px-4 text-center z-10">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Discover Your Next Favorite Book</h1>
            <p class="text-lg md:text-xl opacity-90 mb-8">Explore, read, and enjoy the world of books at BookNest BD</p>
            <a href="#featured-books" class="inline-block bg-gray-500 text-white font-semibold px-6 py-3 rounded-lg shadow hover:bg-opacity-90 transition">
                Browse Books
            </a>
        </div>
    </section>

    <!-- Featured Books -->
    <section id="featured-books" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Featured Books</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($featuredBlogs as $blog)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
                        <div class="h-64 overflow-hidden">
                            <img src="{{ asset('storage/' . $blog->image) }}"
                                 alt="{{ $blog->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-2">{{ $blog->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($blog->excerpt, 100) }}</p>
                            <a href="{{ route('blogs.show', $blog->slug) }}"  class="text-primary font-medium hover:underline">Read More</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('blogs') }}" class="inline-flex items-center px-6 py-3 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition-colors">
                    View All Books
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Browse Categories Section -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Browse Categories</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($categories as $category)
                    <a href="{{ route('blogs.category', $category->slug) }}" class="block bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-semibold text-gray-800">{{ $category->name }}</h3>
                            <p class="text-gray-600 text-sm mt-2">{{ $category->blogs_count ?? 0 }} Books</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About Section -->
    <!-- About Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:flex md:items-center md:space-x-12">
            <div class="md:w-1/2 mb-8 md:mb-0">
                <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=800&q=80"
                     alt="Reading books"
                     class="rounded-xl shadow-md">
            </div>
            <div class="md:w-1/2">
                <h2 class="text-3xl font-bold mb-4">About BookNest BD</h2>
                <p class="text-gray-600 mb-4">
                    BookNest BD is your ultimate destination to discover books from all genres, read reviews,
                    and connect with a community of book lovers. Our mission is to make reading accessible
                    and enjoyable for everyone.
                </p>
                <a href="{{ route('blogs') }}" class="text-primary font-medium hover:underline">Learn More</a>
            </div>
        </div>
    </section>

@endsection
