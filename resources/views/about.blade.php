@extends('layouts.layout')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-cover bg-center bg-no-repeat text-white py-32"
             style="background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80');">
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-60"></div>

        <div class="relative container mx-auto px-4 text-center z-10">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">About BookNest BD</h1>
            <p class="text-lg md:text-xl opacity-90 max-w-2xl mx-auto">
                Our mission is to make reading enjoyable and accessible for everyone
            </p>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 md:flex md:items-center md:space-x-12">
            <div class="md:w-1/2 mb-8 md:mb-0">
                <img src="https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=800&q=80"
                     alt="Our Story" class="rounded-xl shadow-lg">
            </div>
            <div class="md:w-1/2">
                <h2 class="text-3xl font-bold mb-4">Our Story</h2>
                <p class="text-gray-600 mb-4">
                    BookNest BD started with a simple idea: to create a haven for book lovers in Bangladesh.
                    We believe in the power of reading to inspire, educate, and connect people.
                    Our platform provides a curated collection of books across genres, detailed reviews, and recommendations to help you find your next favorite read.
                </p>
                <p class="text-gray-600 mb-4">
                    Whether you are a casual reader or a passionate bibliophile, BookNest BD is here to make your reading journey enjoyable and effortless.
                </p>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-12">Our Mission & Vision</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-xl p-8 shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <h3 class="text-xl font-semibold mb-4">Our Mission</h3>
                    <p class="text-gray-600">
                        To provide a platform where book enthusiasts can explore, share, and enjoy books from all genres, fostering a love for reading in Bangladesh.
                    </p>
                </div>
                <div class="bg-gray-50 rounded-xl p-8 shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <h3 class="text-xl font-semibold mb-4">Our Vision</h3>
                    <p class="text-gray-600">
                        To become the leading online community for readers, offering insightful content, book recommendations, and resources that inspire lifelong learning and curiosity.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-12">Meet Our Team</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl p-6 shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=200&q=80"
                         alt="Team Member" class="w-32 h-32 mx-auto rounded-full mb-4">
                    <h4 class="font-semibold text-lg mb-1">Mary Astor</h4>
                    <p class="text-gray-600 text-sm">Founder & CEO</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1520813792240-56fc4a3765a7?auto=format&fit=crop&w=200&q=80"
                         alt="Team Member" class="w-32 h-32 mx-auto rounded-full mb-4">
                    <h4 class="font-semibold text-lg mb-1">John Doe</h4>
                    <p class="text-gray-600 text-sm">Content Manager</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1502767089025-6572583495b4?auto=format&fit=crop&w=200&q=80"
                         alt="Team Member" class="w-32 h-32 mx-auto rounded-full mb-4">
                    <h4 class="font-semibold text-lg mb-1">Alice Brown</h4>
                    <p class="text-gray-600 text-sm">Community Lead</p>
                </div>
            </div>
        </div>
    </section>
@endsection
