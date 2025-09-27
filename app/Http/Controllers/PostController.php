<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->orderByDesc('created_at')->paginate(20);
        return view('dashboard.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('dashboard.posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'author_name' => ['nullable','string','max:255'],
            'slug' => ['nullable','string','max:255','unique:posts,slug'],
            'excerpt' => ['nullable','string'],
            'html' => ['required','string'],
        ]);

        $slug = $data['slug'] ?: Str::slug($data['title']);
        Post::create([
            'title' => $data['title'],
            'author_name' => $data['author_name'] ?? null,
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'html' => $data['html'],
            'user_id' => optional(auth()->user())->id,
        ]);

        return redirect()->route('dashboard.posts.index')->with('status', 'Post created');
    }

    public function edit(Post $post): View
    {
        return view('dashboard.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'author_name' => ['nullable','string','max:255'],
            'slug' => ['required','string','max:255','unique:posts,slug,'.$post->id],
            'excerpt' => ['nullable','string'],
            'html' => ['required','string'],
        ]);

        $post->update($data);
        return redirect()->route('dashboard.posts.index')->with('status', 'Post updated');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        return back()->with('status', 'Post deleted');
    }
}


