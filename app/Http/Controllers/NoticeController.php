<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;

class NoticeController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');
        $query = Notice::orderBy('is_pinned', 'desc')->latest();

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $notices = $query->paginate(10);
        $categories = Notice::select('category')->distinct()->pluck('category');

        return view('pages.notices.index', compact('notices', 'category', 'categories'));
    }

    public function show(string $slug)
    {
        $notice = Notice::where('slug', $slug)->firstOrFail();
        $recentNotices = Notice::where('id', '!=', $notice->id)->latest()->take(4)->get();

        return view('pages.notices.show', compact('notice', 'recentNotices'));
    }
}
