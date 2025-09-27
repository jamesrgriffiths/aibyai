<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => ['required','image','max:5120'], // 5MB
        ]);

        $path = $request->file('image')->store('public/uploads');
        $url = Storage::url($path);
        return response()->json(['url' => $url]);
    }
}


