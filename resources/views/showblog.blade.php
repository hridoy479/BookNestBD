@extends('layouts.layout')

@section('title', $blog->title . ' | BOOKNEST BD')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-96 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $blog->image) }}');">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="container mx-auto px-4 h-full flex flex-col justify-end pb-12 relative text-white">
            @if($blog->category)
                <a href="#" class="mb-2 inline-block bg-indigo-600 text-white px-4 py-1 rounded-full text-sm font-semibold hover:bg-indigo-700 transition-all self-start">
                    {{ $blog->category->name }}
                </a>
            @endif
            <h1 class="text-4xl md:text-5xl font-bold">{{ $blog->title }}</h1>
            <p class="mt-2 text-sm md:text-base opacity-90">
                By <span class="font-semibold">{{ $blog->author ?? 'BOOKNEST BD' }}</span> &bull; {{ $blog->created_at->format('F d, Y') }}
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="bg-white dark:bg-gray-900">
        <div class="container mx-auto px-4 py-16">
            <div class="flex flex-wrap lg:flex-nowrap -mx-4">

                <!-- Blog Post -->
                <main class="w-full lg:w-2/3 px-4">
                    <!-- CKEditor Content -->
                    <article class="prose prose-lg max-w-none prose-indigo dark:prose-invert text-gray-800 dark:text-gray-200">
                        {!! $blog->content !!}
                    </article>

                    <!-- Social Share -->
                    <div class="mt-12 border-t dark:border-gray-700 pt-8">
                        <h3 class="text-2xl font-bold mb-4 text-center text-gray-800 dark:text-gray-200">Share This Post</h3>
                        <div class="flex justify-center space-x-4">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-full transition-all transform hover:scale-110">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($blog->title) }}" target="_blank" class="bg-sky-400 hover:bg-sky-500 text-white px-5 py-3 rounded-full transition-all transform hover:scale-110">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($blog->title) }}&summary={{ urlencode($blog->excerpt) }}&source={{ urlencode(config('app.name')) }}" target="_blank" class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-full transition-all transform hover:scale-110">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </main>

                <!-- Sidebar -->
                <aside class="w-full lg:w-1/3 px-4 mt-12 lg:mt-0">
                    <div class="sticky top-20 space-y-8">

                        <!-- Recent Posts Widget -->
                        <div class="bg-gray-50 dark:bg-gray-800/50 p-6 rounded-2xl shadow-lg">
                            <h4 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-200">Recent Posts</h4>
                            <ul class="space-y-4">
                                @foreach($recentBlogs as $recentBlog)
                                    <li class="border-b border-gray-200 dark:border-gray-700 pb-4 last:border-b-0 last:pb-0">
                                        <a href="{{ route('blogs.show', $recentBlog->slug) }}" class="group block">
                                            <h5 class="font-semibold text-gray-800 dark:text-gray-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">{{ $recentBlog->title }}</h5>
                                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $recentBlog->created_at->format('M d, Y') }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>
                </aside>

            </div>
        </div>
    </div>

    <!-- Related Blogs -->
    @if($relatedBlogs->count() > 0)
        <section class="bg-gray-100 dark:bg-gray-800 py-20">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold mb-10 text-center text-gray-800 dark:text-gray-200">Related Blogs</h2>
                <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedBlogs as $rblog)
                        <div class="bg-white dark:bg-gray-900 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 flex flex-col">
                            @if($rblog->image)
                                <img src="{{ asset('storage/' . $rblog->image) }}" alt="{{ $rblog->title }}" class="w-full h-48 object-cover">
                            @endif
                            <div class="p-6 flex flex-col justify-between flex-grow">
                                <div>
                                    <h3 class="text-xl font-semibold mb-2">
                                        <a href="{{ route('blogs.show', $rblog->slug) }}" class="text-gray-800 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">{{ $rblog->title }}</a>
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-3 line-clamp-2">{{ $rblog->excerpt }}</p>
                                </div>
                                <a href="{{ route('blogs.show', $rblog->slug) }}" class="text-white bg-indigo-600 px-4 py-2 rounded-full hover:bg-indigo-700 transition-all text-sm font-medium self-start">Read More</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CKEditor Specific Styling -->
    <style>
        /* Make images responsive */
        .prose img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
        }

        /* Responsive tables */
        .prose table {
            width: 100%;
            border-collapse: collapse;
        }
        .prose table th,
        .prose table td {
            border: 1px solid #d1d5db; /* Tailwind gray-300 */
            padding: 0.5rem 1rem;
        }

        /* Code blocks */
        .prose pre {
            background-color: #1e293b; /* Tailwind slate-800 for dark bg */
            color: #f1f5f9; /* Tailwind slate-100 */
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
        }

        /* Inline code */
        .prose code {
            background-color: #f1f5f9; /* light gray */
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
            color: #111827;
        }

        /* Dark mode adjustments for code */
        @media (prefers-color-scheme: dark) {
            .prose pre {
                background-color: #0f172a; /* dark slate */
            }
            .prose code {
                background-color: #1e293b;
                color: #f1f5f9;
            }
        }
    </style>
@endsection
