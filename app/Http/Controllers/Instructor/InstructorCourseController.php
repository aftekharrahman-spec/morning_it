<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Str;

class InstructorCourseController extends Controller
{
    /**
     * Display list of courses created by the authenticated instructor
     */
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())
            ->latest('id')
            ->paginate(10);

        return view('instructor.courses.index', compact('courses'));
    }

    /**
     * Show form to create a new course
     */
    public function create()
    {
        return view('instructor.courses.create');
    }

    /**
     * Store new course submitted by instructor
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'badge' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lte:price',
            'duration_weeks' => 'required|integer|min:1|max:52',
            'total_lessons' => 'required|integer|min:1|max:200',
            'short_description' => 'required|string|min:20|max:1500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'thumbnail_url' => 'nullable|string|max:500',
            'modules' => 'required|array|min:1',
            'modules.*.title' => 'required|string|max:255',
            'modules.*.topics' => 'required|array|min:1',
            'modules.*.topics.*' => 'required|string|max:255',
        ], [
            'title.required' => 'কোর্সের শিরোনাম প্রদান করা আবশ্যক।',
            'category.required' => 'কোর্সের ক্যাটাগরি নির্বাচন করুন।',
            'price.required' => 'কোর্সের নিয়মিত ফি উল্লেখ করুন।',
            'discount_price.lte' => 'অফার মূল্য নিয়মিত মূল্যের চেয়ে বেশি হতে পারে না।',
            'duration_weeks.required' => 'কোর্সের সময়সীমা (সপ্তাহে) উল্লেখ করুন।',
            'total_lessons.required' => 'মোট ক্লাসের সংখ্যা উল্লেখ করুন।',
            'short_description.required' => 'কোর্সের সংক্ষিপ্ত সারসংক্ষেপ বিস্তারিত লিখুন।',
            'modules.required' => 'কমপক্ষে একটি কারিকুলাম মডিউল যুক্ত করতে হবে।',
        ]);

        // Generate unique slug
        $baseSlug = Str::slug($request->title);
        $slug = $baseSlug ?: 'course-' . uniqid();
        $count = Course::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug = "{$slug}-" . ($count + 1);
        }

        // Handle thumbnail upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $filename = 'course_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/courses');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $thumbnailPath = 'uploads/courses/' . $filename;
        } elseif ($request->filled('thumbnail_url')) {
            $thumbnailPath = trim($request->thumbnail_url);
        } else {
            $thumbnailPath = 'images/banner.jpg'; // Default fallback
        }

        // Structure modules and clean empty entries
        $curriculum = [];
        foreach ($request->modules as $mod) {
            $modTitle = trim($mod['title'] ?? '');
            if (!$modTitle) continue;

            $topics = [];
            if (!empty($mod['topics']) && is_array($mod['topics'])) {
                foreach ($mod['topics'] as $topic) {
                    $cleanTopic = trim($topic);
                    if ($cleanTopic) {
                        $topics[] = $cleanTopic;
                    }
                }
            }

            $curriculum[] = [
                'title' => $modTitle,
                'topics' => $topics,
            ];
        }

        if (empty($curriculum)) {
            return back()->withErrors(['modules' => 'কমপক্ষে একটি পূর্ণাঙ্গ মডিউল ও পাঠের তালিকা যুক্ত করুন।'])->withInput();
        }

        $course = Course::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'instructor_id' => auth()->id(),
            'thumbnail' => $thumbnailPath,
            'short_description' => $request->short_description,
            'full_curriculum' => json_encode($curriculum, JSON_UNESCAPED_UNICODE),
            'duration_weeks' => (int) $request->duration_weeks,
            'price' => (float) $request->price,
            'discount_price' => $request->filled('discount_price') ? (float) $request->discount_price : null,
            'badge' => $request->badge ?: 'New',
            'total_lessons' => (int) $request->total_lessons,
            'total_students' => 0,
            'is_featured' => false,
            'status' => 'pending', // Awaiting Admin Approval
            'admin_notes' => null,
            'is_published' => false,
        ]);

        return redirect()->route('instructor.courses.index')->with('success', "🎉 '{$course->title}' কোর্সটি সফলভাবে তৈরি ও সাবমিট হয়েছে! আপনার আবেদনটি মর্নিং-আইটি অ্যাডমিন পর্যালোচনায় রয়েছে। অ্যাডমিন অনুমোদন (Approve) করার সাথে সাথে এটি ওয়েবসাইটে লাইভ হবে এবং স্টুডেন্টদের অ্যাফিলিয়েট প্যানেলে যুক্ত হবে।");
    }

    /**
     * Show form to edit course (allowed if rejected or pending)
     */
    public function edit(int $id)
    {
        $course = Course::where('instructor_id', auth()->id())->findOrFail($id);
        return view('instructor.courses.edit', compact('course'));
    }

    /**
     * Update course and resubmit for approval if modified
     */
    public function update(Request $request, int $id)
    {
        $course = Course::where('instructor_id', auth()->id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'badge' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lte:price',
            'duration_weeks' => 'required|integer|min:1|max:52',
            'total_lessons' => 'required|integer|min:1|max:200',
            'short_description' => 'required|string|min:20|max:1500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'thumbnail_url' => 'nullable|string|max:500',
            'modules' => 'required|array|min:1',
        ]);

        // Thumbnail update
        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $filename = 'course_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/courses');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $course->thumbnail = 'uploads/courses/' . $filename;
        } elseif ($request->filled('thumbnail_url')) {
            $course->thumbnail = trim($request->thumbnail_url);
        }

        // Structure curriculum
        $curriculum = [];
        foreach ($request->modules as $mod) {
            $modTitle = trim($mod['title'] ?? '');
            if (!$modTitle) continue;

            $topics = [];
            if (!empty($mod['topics']) && is_array($mod['topics'])) {
                foreach ($mod['topics'] as $topic) {
                    $cleanTopic = trim($topic);
                    if ($cleanTopic) {
                        $topics[] = $cleanTopic;
                    }
                }
            }

            $curriculum[] = [
                'title' => $modTitle,
                'topics' => $topics,
            ];
        }

        $course->title = $request->title;
        $course->category = $request->category;
        $course->badge = $request->badge;
        $course->price = (float) $request->price;
        $course->discount_price = $request->filled('discount_price') ? (float) $request->discount_price : null;
        $course->duration_weeks = (int) $request->duration_weeks;
        $course->total_lessons = (int) $request->total_lessons;
        $course->short_description = $request->short_description;
        $course->full_curriculum = json_encode($curriculum, JSON_UNESCAPED_UNICODE);

        // If it was rejected, mark it pending again for re-review
        if ($course->status === 'rejected') {
            $course->status = 'pending';
            $course->admin_notes = null;
        }

        $course->save();

        return redirect()->route('instructor.courses.index')->with('success', 'কোর্সের তথ্য সফলভাবে আপডেট ও পর্যালোচনার জন্য সংরক্ষণ করা হয়েছে।');
    }
}
