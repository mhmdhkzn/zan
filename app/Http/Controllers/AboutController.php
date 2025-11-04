<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AboutController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return view('about', compact('authors'));
    }
}
