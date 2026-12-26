<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
        ]);

        $q = $data['q'] ?? '';
        $posts = collect();

        if ($q !== '') {
            $posts = Post::with('user')
                ->where('title', 'like', "%{$q}%")
                ->orWhere('content', 'like', "%{$q}%")
                ->latest()
                ->get();
        }

        return view('search', compact('q', 'posts'));
    }
}