<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\support\Facades\Storage;

class BlogController extends Controller
{
    //
    public function index(Request $request){
        $query = $request->input('search');
        $categoryId = $request->input('category_id'); // Added

        $blogs = Blog::when($query, function($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
                ->orWhere('excerpt', 'like', "%{$query}%");
        })
        ->when($categoryId, function($q) use ($categoryId) { // Added
            $q->where('category_id', $categoryId);
        })
        ->latest()->paginate(6);

        $categories = Category::all(); // Added

        return view('blogs',compact('blogs', 'categories')); // Modified
    }
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $relatedBlogs = Blog::where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();
        $recentBlogs = Blog::latest()->take(5)->get();
        return view('showblog', compact('blog','relatedBlogs', 'recentBlogs'));
    }

    public function blogsByCategory(Category $category)
    {
        $blogs = $category->blogs()->latest()->paginate(6);
        $categories = \App\Models\Category::all(); // Fetch all categories
        return view('blogs', compact('blogs', 'category', 'categories')); // Pass categories to view
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id', // <- important
            'image' => 'nullable|image|max:2048'
        ]);

        $validated['slug'] = Str::slug($request->title) . '-' . uniqid();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $hash = md5_file($image->getRealPath());
            $filename = $hash . '.' . $image->getClientOriginalExtension();
            $path = 'blogs/' . $filename;

            if (!Storage::disk('public')->exists($path)) {
                $image->storeAs('blogs', $filename, 'public');
            }
            $validated['image'] = $path;
        } else {
            unset($validated['image']); // remove empty image key
        }


        \App\Models\Blog::create($validated);

        return redirect()->route('blogs')->with('success', 'Blog posted successfully!');
    }

    public function adminIndex(Request $request)
    {
        $categories = Category::all();
        $blogs = Blog::with('category')
            ->when($request->category_id, function ($query, $category_id) {
                return $query->where('category_id', $category_id);
            })
            ->latest()
            ->paginate(10);

        return view('admin.post.index', compact('blogs', 'categories'));
    }

    public function edit(Blog $blog)
    {
        $categories = Category::all();
        return view('admin.post.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete old image if it exists
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }

            $image = $request->file('image');
            $hash = md5_file($image->getRealPath());
            $filename = $hash . '.' . $image->getClientOriginalExtension();
            $path = 'blogs/' . $filename;

            if (!Storage::disk('public')->exists($path)) {
                $image->storeAs('blogs', $filename, 'public');
            }
            $validated['image'] = $path;
        }

        $blog->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Blog post updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        $blog->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Blog post deleted successfully!');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $image = $request->file('upload');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $path = 'uploads/' . $filename; // Store in a general 'uploads' folder

        Storage::disk('public')->put($path, file_get_contents($image));

        return response()->json([
            'url' => Storage::disk('public')->url($path)
        ]);
    }

}

