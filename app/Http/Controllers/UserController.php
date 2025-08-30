<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
class UserController extends Controller
{
    //
    public function index()
    {
        if(auth()->user()->role == 'admin'){
            $totalPosts = \App\Models\Blog::count();
            $totalCategories = \App\Models\Category::count();
            $totalUsers = \App\Models\User::count();
            $recentPosts = \App\Models\Blog::latest()->take(5)->get();

            return view('admin.dashboard', compact('totalPosts', 'totalCategories', 'totalUsers', 'recentPosts'));
        }else{
            return redirect('/dashboard');
        }

    }
    public function profile()
    {
        if(auth()->user()->role == 'user'){
            return view('dashboard');
        }else{
            return redirect('/admin/dashboard');
        }
    }
    public function post()
    {
        return view('admin.post');
    }
    public function create()
    {
        $categories = Category::all();

        return view('admin.create', compact('categories'));
    }

}
