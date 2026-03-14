<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Post;
use App\Models\Category;
use App\Models\Posts;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function index()
    {
        $posts = Posts::with('category')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Categories::all();
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required',
        ]);

        Posts::create($request->all());

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully');
    }

    public function edit(Posts $post)
    {
        $categories = Categories::all();
        return view('posts.edit', compact('post','categories'));
    }

    public function update(Request $request, Posts $post)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required',
        ]);

        $post->update($request->all());

        return redirect()->route('posts.index')
            ->with('success', 'Post updated successfully');
    }

    public function destroy(Posts $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully');
    }
}
