<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::where('is_published', true)->orderBy('created_at', 'desc')->orderBy('id', 'desc');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $articles = $query->get();

        $categories = BlogPost::where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('pages.blog.index', compact('articles', 'categories'));
    }

    public function show(string $slug)
    {
        $article = BlogPost::where('slug', $slug)->first();

        if (!$article) {
            abort(404);
        }

        // If not published and not admin, deny access
        if (!$article->is_published && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $related = BlogPost::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->where(function ($q) use ($article) {
                $q->where('category', $article->category);
            })
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        if ($related->count() < 6) {
            $extra = BlogPost::where('is_published', true)
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->take(6 - $related->count())
                ->get();
            $related = $related->merge($extra);
        }

        $categories = BlogPost::where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        $allPosts = BlogPost::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.blog.show', compact('article', 'related', 'categories', 'allPosts'));
    }
}
