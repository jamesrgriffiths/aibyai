<?php

namespace App\Http\Controllers;

use App\Models\PageVisit;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'posts' => Post::query()->count(),
            'comments' => Comment::query()->count(),
            'visits' => PageVisit::query()->count(),
            'topPaths' => PageVisit::query()
                ->selectRaw('path, COUNT(*) as cnt')
                ->groupBy('path')
                ->orderByDesc('cnt')
                ->limit(10)
                ->get(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}


