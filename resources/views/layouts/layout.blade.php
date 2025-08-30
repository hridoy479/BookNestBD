<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Booknest BD | Modern Blog')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans bg-gray-50 text-gray-800">

<!-- Navigation -->
<nav class="sticky top-0 z-50 bg-white shadow-md">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center">
                <span class="text-primary font-bold text-2xl tracking-wide">📚 BookNest BD</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary font-medium transition">Home</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-primary font-medium transition">About</a>
                <a href="{{ route('blogs') }}" class="text-gray-700 hover:text-primary font-medium transition">Blogs</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary font-medium transition">Contact</a>

                <div class="flex space-x-4">
                    <a href="#" class="text-gray-500 hover:text-primary transition"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-gray-500 hover:text-primary transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-500 hover:text-primary transition"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn" class="md:hidden text-gray-700 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white shadow-md border-t">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-gray-700 font-medium hover:text-primary">Home</a>
            <a href="{{ route('about') }}" class="block text-gray-700 font-medium hover:text-primary">About</a>
            <a href="{{ route('blogs') }}" class="block text-gray-700 font-medium hover:text-primary">Blogs</a>
            <a href="{{ route('contact') }}" class="block text-gray-700 font-medium hover:text-primary">Contact</a>
        </div>
    </div>
</nav>

<!-- Page Content -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block text-2xl font-bold text-white">Booknest BD</a>
        </div>

        <div class="flex justify-center mb-8 space-x-8">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <a href="{{ route('about') }}" class="hover:text-primary transition-colors">About</a>
            <a href="{{ route('blogs') }}" class="hover:text-primary transition-colors">Blogs</a>
            <a href="{{ route('contact') }}" class="hover:text-primary transition-colors">Contact</a>
        </div>

        <div class="flex justify-center mb-8 space-x-6">
            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-facebook text-xl"></i></a>
            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-twitter text-xl"></i></a>
            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-instagram text-xl"></i></a>
        </div>

        <div class="text-center text-gray-500 text-sm">
            <p>© <span id="currentYear"></span> - All Rights Reserved by
                <a href="{{ route('home') }}" class="text-primary hover:underline">Booknest BD</a>
            </p>
        </div>
    </div>
</footer>

<script>
    // Year Auto Update
    document.getElementById('currentYear').textContent = new Date().getFullYear();

    // Mobile Menu Toggle
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>

@stack('scripts')
</body>
</html>
