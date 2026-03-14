<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Comments;
use App\Models\Post;
use App\Models\Posts;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    public function index()
    {
        $comments = Comments::with('post')->latest()->get();
        return view('comments.index', compact('comments'));
    }

    public function create()
    {
        $posts = Posts::all();
        return view('comments.create', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'post_id' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'comment' => 'required'
        ]);

        Comments::create($request->all());

        // ✅ IMPORTANT — redirect back to comments page
        return redirect()->route('comments.index')
                         ->with('success', 'Comment added successfully');
    }

    public function edit(Comments $comment)
    {
        $posts = Posts::all();
        return view('comments.edit', compact('comment','posts'));
    }

    public function update(Request $request, Comments $comment)
    {
        $request->validate([
            'post_id' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'comment' => 'required'
        ]);

        $comment->update($request->all());

        return redirect()->route('comments.index')
                         ->with('success', 'Comment updated successfully');
    }

    public function destroy(Comments $comment)
    {
        $comment->delete();

        return redirect()->route('comments.index')
                         ->with('success', 'Comment deleted successfully');
    }
}
