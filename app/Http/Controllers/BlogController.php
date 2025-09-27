<?php

namespace App\Http\Controllers;

use App\Repositories\BlogRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private BlogRepository $blogs)
    {
    }

    public function index(): View
    {
        $posts = $this->blogs->all();
        return view('blogs.index', [
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $post = $this->blogs->findBySlug($slug);
        abort_if($post === null, 404);

        return view('blogs.show', [
            'post' => $post,
        ]);
    }
}


