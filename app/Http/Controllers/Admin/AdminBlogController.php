<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    protected array $suggestedCategories = [
        'লোগো ও ব্র্যান্ডিং',
        'ডিজিটাল মার্কেটিং',
        'ভিডিও এডিটিং',
        'গ্রাফিক ও UI ডিজাইন',
        'ফ্রিল্যান্সিং ক্যারিয়ার',
        'ভয়েস ওভার',
        'ওয়েব ডেভেলপমেন্ট',
        'সোশ্যাল মিডিয়া মার্কেটিং',
        'এসইও ও ব্যাকলিংক',
    ];

    public function index(Request $request)
    {
        $query = BlogPost::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $posts = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => BlogPost::count(),
            'published' => BlogPost::where('is_published', true)->count(),
            'draft' => BlogPost::where('is_published', false)->count(),
            'total_views' => BlogPost::sum('views_count') ?? 0,
            'categories' => BlogPost::distinct()->pluck('category')->filter()->values(),
        ];

        return view('admin.blogs.index', compact('posts', 'stats'));
    }

    public function create()
    {
        return view('admin.blogs.create', [
            'categories' => BlogPost::getAllCategories(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'author' => 'required|string|max:100',
            'read_time' => 'nullable|string|max:50',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'thumbnail_url' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'required|string',
        ], [
            'title.required' => 'ব্লগ পোস্টের শিরোনাম (Title) লিখুন।',
            'category.required' => 'ক্যাটাগরি নির্বাচন করুন।',
            'author.required' => 'লেখকের নাম প্রদান করুন।',
            'content.required' => 'ব্লগ পোস্টের বিস্তারিত কনটেন্ট লিখুন।',
        ]);

        // Automatically register custom category if not already saved
        BlogPost::addCustomCategory($request->category);

        $slug = !empty($request->slug) 
            ? Str::slug($request->slug) 
            : BlogPost::generateUniqueSlug($request->title);

        // Ensure unique slug
        $baseSlug = $slug;
        $counter = 1;
        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $fileName = 'blog_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/blogs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $thumbnailPath = 'uploads/blogs/' . $fileName;
        } elseif ($request->filled('thumbnail_url')) {
            $thumbnailPath = trim($request->thumbnail_url);
        } else {
            $thumbnailPath = 'images/seminar-logo-design.jpg';
        }

        BlogPost::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'author' => $request->author,
            'read_time' => $request->read_time ?: '৫ মিনিট পাঠ',
            'thumbnail' => $thumbnailPath,
            'excerpt' => $request->excerpt ?: Str::limit(strip_tags($request->content), 180),
            'content' => $request->content,
            'is_published' => $request->boolean('is_published', true),
            'published_at' => $request->published_at ? \Carbon\Carbon::parse($request->published_at) : now(),
            'views_count' => 0,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', '✨ নতুন ব্লগ পোস্ট সফলভাবে প্রকাশ করা হয়েছে!');
    }

    public function edit(int $id)
    {
        $post = BlogPost::findOrFail($id);

        return view('admin.blogs.edit', [
            'post' => $post,
            'categories' => BlogPost::getAllCategories(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $post = BlogPost::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'author' => 'required|string|max:100',
            'read_time' => 'nullable|string|max:50',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'thumbnail_url' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'required|string',
        ]);

        // Automatically register custom category if not already saved
        BlogPost::addCustomCategory($request->category);

        $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);
        if (empty($slug)) {
            $slug = 'article-' . $post->id;
        }

        // Ensure unique slug excluding this record
        $baseSlug = $slug;
        $counter = 1;
        while (BlogPost::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $thumbnailPath = $post->thumbnail;
        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $fileName = 'blog_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/blogs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $thumbnailPath = 'uploads/blogs/' . $fileName;
        } elseif ($request->filled('thumbnail_url')) {
            $thumbnailPath = trim($request->thumbnail_url);
        }

        $post->update([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'author' => $request->author,
            'read_time' => $request->read_time ?: $post->read_time,
            'thumbnail' => $thumbnailPath,
            'excerpt' => $request->excerpt ?: Str::limit(strip_tags($request->content), 180),
            'content' => $request->content,
            'is_published' => $request->boolean('is_published', true),
            'published_at' => $request->published_at ? \Carbon\Carbon::parse($request->published_at) : ($post->published_at ?: now()),
        ]);

        return redirect()->route('admin.blogs.index')->with('success', "✅ '{$post->title}' ব্লগ পোস্টটি সফলভাবে আপডেট করা হয়েছে!");
    }

    public function togglePublish(int $id)
    {
        $post = BlogPost::findOrFail($id);
        $post->is_published = !$post->is_published;
        $post->save();

        $status = $post->is_published ? 'পাবলিশ (Live)' : 'ড্রাফট (Draft)';
        return back()->with('success', "'{$post->title}' পোস্টের স্ট্যাটাস পরিবর্তন করে {$status} করা হয়েছে।");
    }

    public function destroy(int $id)
    {
        $post = BlogPost::findOrFail($id);
        $title = $post->title;
        $post->delete();

        return back()->with('success', "ব্লগ পোস্ট '{$title}' সফলভাবে মুছে ফেলা হয়েছে।");
    }

    /**
     * Store new custom blog category via AJAX
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $name = trim($request->name);
        BlogPost::addCustomCategory($name);

        return response()->json([
            'success' => true,
            'message' => "নতুন ক্যাটাগরি '{$name}' সফলভাবে যুক্ত হয়েছে!",
            'category' => [
                'name' => $name,
                'is_default' => in_array($name, BlogPost::DEFAULT_CATEGORIES),
            ],
            'categories' => BlogPost::getAllCategories(),
        ]);
    }

    /**
     * Delete custom blog category via AJAX
     */
    public function destroyCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $name = trim($request->name);
        $removed = BlogPost::removeCustomCategory($name);

        if (!$removed) {
            return response()->json([
                'success' => false,
                'message' => 'ডিফল্ট বা ফিক্সড ক্যাটাগরি মুছে ফেলা সম্ভব নয়।',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "ক্যাটাগরি '{$name}' সফলভাবে মুছে ফেলা হয়েছে!",
            'categories' => BlogPost::getAllCategories(),
        ]);
    }
}
