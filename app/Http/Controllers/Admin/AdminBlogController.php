<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AdminBlogController extends Controller
{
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

        $posts = $query->latest('id')->paginate(12)->withQueryString();

        $stats = [
            'total' => BlogPost::count(),
            'published' => BlogPost::where('is_published', true)->count(),
            'draft' => BlogPost::where('is_published', false)->count(),
            'total_views' => BlogPost::sum('views_count') ?? 0,
            'categories' => BlogPost::getAllCategories(),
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
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'thumbnail_url' => 'nullable|string|max:500',
            'thumbnail_url_input' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string|max:1500',
            'content' => 'required|string',
        ], [
            'title.required' => 'ব্লগ পোস্টের শিরোনাম (Title) লিখুন।',
            'category.required' => 'ক্যাটাগরি নির্বাচন করুন।',
            'author.required' => 'লেখকের নাম প্রদান করুন।',
            'content.required' => 'ব্লগ পোস্টের বিস্তারিত কনটেন্ট লিখুন।',
            'thumbnail_file.image' => 'আপলোড করা ফাইলটি অবশ্যই একটি বৈধ ছবি (JPG, PNG, WEBP, GIF) হতে হবে।',
            'thumbnail_file.max' => 'ছবির সাইজ সর্বোচ্চ ১০ মেগাবাইটের মধ্যে হতে হবে।',
        ]);

        $categoryName = trim($request->category);
        BlogPost::addCustomCategory($categoryName);

        $slug = !empty($request->slug) 
            ? Str::slug($request->slug) 
            : BlogPost::generateUniqueSlug($request->title);

        if (empty($slug)) {
            $slug = 'article-' . time();
        }

        // Ensure unique slug
        $baseSlug = $slug;
        $counter = 1;
        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail_file') && $request->file('thumbnail_file')->isValid()) {
            $file = $request->file('thumbnail_file');
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile($file, ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg']);
            if (!$inspection['safe']) {
                return back()->withErrors(['thumbnail_file' => $inspection['error']])->withInput();
            }
            $fileName = 'blog_' . time() . '_' . Str::random(10) . '.' . $inspection['extension'];
            $destinationPath = public_path('uploads/blogs');
            if (!file_exists($destinationPath)) {
                @mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $thumbnailPath = 'uploads/blogs/' . $fileName;
        } else {
            $urlInput = trim($request->input('thumbnail_url_input') ?: $request->input('thumbnail_url', ''));
            if (!empty($urlInput)) {
                $thumbnailPath = $urlInput;
            } else {
                $thumbnailPath = 'images/seminar-logo-design.jpg';
            }
        }

        $post = BlogPost::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $categoryName,
            'author' => $request->author,
            'read_time' => $request->read_time ?: '৫ মিনিট পাঠ',
            'thumbnail' => $thumbnailPath,
            'excerpt' => $request->excerpt ?: Str::limit(strip_tags($request->content), 180),
            'content' => $request->content,
            'is_published' => $request->boolean('is_published', true),
            'published_at' => $request->filled('published_at') ? Carbon::parse($request->published_at) : now(),
            'views_count' => 0,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', "✨ '{$post->title}' ব্লগ পোস্টটি সফলভাবে প্রকাশ করা হয়েছে!");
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
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'thumbnail_url' => 'nullable|string|max:500',
            'thumbnail_url_input' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string|max:1500',
            'content' => 'required|string',
        ], [
            'title.required' => 'ব্লগ পোস্টের শিরোনাম (Title) লিখুন।',
            'category.required' => 'ক্যাটাগরি নির্বাচন করুন।',
            'author.required' => 'লেখকের নাম প্রদান করুন।',
            'content.required' => 'ব্লগ পোস্টের বিস্তারিত কনটেন্ট লিখুন।',
            'thumbnail_file.image' => 'আপলোড করা ফাইলটি অবশ্যই একটি বৈধ ছবি (JPG, PNG, WEBP, GIF) হতে হবে।',
            'thumbnail_file.max' => 'ছবির সাইজ সর্বোচ্চ ১০ মেগাবাইটের মধ্যে হতে হবে।',
        ]);

        $categoryName = trim($request->category);
        BlogPost::addCustomCategory($categoryName);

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
        if ($request->hasFile('thumbnail_file') && $request->file('thumbnail_file')->isValid()) {
            $file = $request->file('thumbnail_file');
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile($file, ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg']);
            if (!$inspection['safe']) {
                return back()->withErrors(['thumbnail_file' => $inspection['error']])->withInput();
            }
            $fileName = 'blog_' . time() . '_' . Str::random(10) . '.' . $inspection['extension'];
            $destinationPath = public_path('uploads/blogs');
            if (!file_exists($destinationPath)) {
                @mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);

            // Clean up old file if uploaded previously
            if ($post->thumbnail && str_starts_with($post->thumbnail, 'uploads/blogs/')) {
                $oldPath = public_path($post->thumbnail);
                if (file_exists($oldPath) && is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $thumbnailPath = 'uploads/blogs/' . $fileName;
        } else {
            $urlInput = trim($request->input('thumbnail_url_input') ?: $request->input('thumbnail_url', ''));
            if (!empty($urlInput)) {
                $thumbnailPath = $urlInput;
            }
        }

        $post->update([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $categoryName,
            'author' => $request->author,
            'read_time' => $request->read_time ?: $post->read_time,
            'thumbnail' => $thumbnailPath,
            'excerpt' => $request->excerpt ?: Str::limit(strip_tags($request->content), 180),
            'content' => $request->content,
            'is_published' => $request->boolean('is_published', true),
            'published_at' => $request->filled('published_at') ? Carbon::parse($request->published_at) : ($post->published_at ?: now()),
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

        // Clean up uploaded image
        if ($post->thumbnail && str_starts_with($post->thumbnail, 'uploads/blogs/')) {
            $filePath = public_path($post->thumbnail);
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $post->delete();

        return back()->with('success', "ব্লগ পোস্ট '{$title}' সফলভাবে মুছে ফেলা হয়েছে।");
    }

    /**
     * Store new custom blog category via AJAX or form
     */
    public function storeCategory(Request $request)
    {
        $name = trim($request->input('name', ''));
        if (empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'ক্যাটাগরির নাম অবশ্যই লিখতে হবে।',
            ], 422);
        }

        $category = BlogCategory::findOrCreateByName($name, false);
        BlogPost::addCustomCategory($category->name);

        return response()->json([
            'success' => true,
            'message' => "নতুন ক্যাটাগরি '{$category->name}' সফলভাবে ডাটাবেজে যুক্ত হয়েছে!",
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'is_default' => (bool)$category->is_default,
            ],
            'categories' => BlogPost::getAllCategories(),
        ]);
    }

    /**
     * Delete custom blog category via AJAX
     */
    public function destroyCategory(Request $request)
    {
        $name = trim($request->input('name', ''));
        if (empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'ক্যাটাগরির নাম নির্দিষ্ট করা হয়নি।',
            ], 422);
        }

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
