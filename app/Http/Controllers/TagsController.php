<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Tags;
use Illuminate\Http\Request;

class TagsController extends Controller
{
    public function index()
    {
        $tags = Tags::latest()->get();
        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255|unique:tags,name'
        ]);

        Tags::create($request->all());

        return redirect()->route('tags.index')
            ->with('success', 'Tag created successfully');
    }

    public function edit(Tags $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tags $tag)
    {
        $request->validate([
            'name' => 'required|max:255|unique:tags,name,' . $tag->id
        ]);

        $tag->update($request->all());

        return redirect()->route('tags.index')
            ->with('success', 'Tag updated successfully');
    }

    public function destroy(Tags $tag)
    {
        $tag->delete();

        return redirect()->route('tags.index')
            ->with('success', 'Tag deleted successfully');
    }
}
