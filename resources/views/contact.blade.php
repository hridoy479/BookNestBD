@extends('layouts.layout')

@section('title', 'Contact | Booknest BD')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-32 text-center">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Get in Touch</h1>
            <p class="text-lg md:text-xl opacity-90 max-w-2xl mx-auto">
                We’d love to hear from you! Whether you have a question, feedback, or just want to say hi, feel free to drop us a message.
            </p>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-3xl">
            <div class="bg-white shadow-xl rounded-2xl p-10">
                <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Contact Us</h2>

                <form action="#" method="POST" class="space-y-6">
                    <input type="text" placeholder="Your Name" class="w-full p-4 rounded-lg border focus:ring-2 focus:ring-indigo-500">
                    <input type="email" placeholder="Your Email" class="w-full p-4 rounded-lg border focus:ring-2 focus:ring-indigo-500">
                    <input type="text" placeholder="Subject" class="w-full p-4 rounded-lg border focus:ring-2 focus:ring-indigo-500">
                    <textarea placeholder="Your Message" rows="5" class="w-full p-4 rounded-lg border focus:ring-2 focus:ring-indigo-500"></textarea>
                    <div class="text-center">
                        <button class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-all">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6 bg-white shadow rounded-xl hover:shadow-lg transition">
                    <i class="fas fa-map-marker-alt text-3xl text-primary mb-3"></i>
                    <p class="text-gray-700">123 Booknest Street<br>Dhaka, Bangladesh</p>
                </div>
                <div class="p-6 bg-white shadow rounded-xl hover:shadow-lg transition">
                    <i class="fas fa-envelope text-3xl text-primary mb-3"></i>
                    <p class="text-gray-700">contact@booknestbd.com</p>
                </div>
                <div class="p-6 bg-white shadow rounded-xl hover:shadow-lg transition">
                    <i class="fas fa-phone-alt text-3xl text-primary mb-3"></i>
                    <p class="text-gray-700">+880 1234 567890</p>
                </div>
            </div>
        </div>
    </section>
@endsection
