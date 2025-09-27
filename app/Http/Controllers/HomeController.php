<?php

namespace App\Http\Controllers;

use App\Repositories\BlogRepository;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private BlogRepository $blogs)
    {
    }

    public function index(): View
    {
        $latest = $this->blogs->latest(6);
        return view('home', [
            'latest' => $latest,
        ]);
    }
}


