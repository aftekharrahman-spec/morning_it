<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $selectedCategory = trim((string) $request->input('category', 'all'));

        $query = BlogPost::where('is_published', true)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->orderBy('id', 'desc');

        if ($selectedCategory !== '' && $selectedCategory !== 'all') {
            $query->where('category', $selectedCategory);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->get();

        $allPublished = BlogPost::where('is_published', true)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->orderBy('id', 'desc')
            ->get();

        $featuredArticle = ($search === '' && ($selectedCategory === '' || $selectedCategory === 'all'))
            ? $allPublished->first()
            : null;

        $categories = $allPublished
            ->pluck('category')
            ->filter()
            ->unique()
            ->values();

        $categoryCounts = $allPublished
            ->filter(fn ($p) => !empty($p->category))
            ->groupBy('category')
            ->map->count();

        return view('pages.blog.index', compact(
            'articles',
            'categories',
            'categoryCounts',
            'featuredArticle',
            'search',
            'selectedCategory',
            'allPublished'
        ));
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
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        if ($related->count() < 6) {
            $extra = BlogPost::where('is_published', true)
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByRaw('COALESCE(published_at, created_at) DESC')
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
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.blog.show', compact('article', 'related', 'categories', 'allPosts'));
    }
}
