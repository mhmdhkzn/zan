<?php

namespace App\Http\Controllers;

use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $postCount = Post::count();
        $latestPosts = Post::latest()->limit(3)->get();

        return view('home', compact('postCount', 'latestPosts'));
    }
}
