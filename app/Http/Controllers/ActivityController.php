<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    /**
     * Public Homepage: Shows curated gallery samples of what Six Mix contains.
     */
    public function index(Request $request)
    {
        $category = $request->query('category', 'All');

        $query = Activity::with('user')
            ->orderByDesc('is_featured')
            ->latest();

        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }

        // Show 6 curated sample posts on the public homepage gallery
        try {
            $activities = $query->paginate(6)->withQueryString();
        } catch (QueryException) {
            $activities = new LengthAwarePaginator([], 0, 6, 1, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);
        }

        return view('welcome', compact('activities'));
    }

    /**
     * Member-Only Dedicated Hub Pages:
     * /hub/discussions, /hub/revision, /hub/coding, /hub/social
     */
    public function hub(string $section)
    {
        $hubs = [
            'discussions' => [
                'title' => 'Academic & Topic Discussions',
                'subtitle' => 'Group study circles, coursework breakdowns, exam prep talks, and peer problem solving.',
                'categories' => ['Academic'],
                'default_category' => 'Academic',
                'badge' => '01 • Discussions',
            ],
            'revision' => [
                'title' => 'Reading & Revision Hub',
                'subtitle' => 'Downloadable revision summaries, past-paper walkthroughs, and reading recommendations.',
                'categories' => ['Revision'],
                'default_category' => 'Revision',
                'badge' => '02 • Revision & Books',
            ],
            'coding' => [
                'title' => 'Computer Science & Code Sessions',
                'subtitle' => 'Algorithms, debugging notes, Git workflows, architecture guides, and downloadable code resources.',
                'categories' => ['Coding'],
                'default_category' => 'Coding',
                'badge' => '03 • CS & Coding',
            ],
            'social' => [
                'title' => 'Socials, Photos, Events & Promos',
                'subtitle' => 'Group messages, photos, upcoming events, milestones, and official Six Mix collaborations.',
                'categories' => ['Activity', 'Photo', 'Event', 'Advertisement', 'Message'],
                'default_category' => 'Activity',
                'badge' => '04 • Social & Media',
            ],
        ];

        abort_unless(isset($hubs[$section]), 404);

        $config = $hubs[$section];

        $posts = Activity::with('user')
            ->whereIn('category', $config['categories'])
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9);

        return view('hub.section', [
            'section' => $section,
            'config' => $config,
            'posts' => $posts,
        ]);
    }

    public function gallery()
    {
        $activities = Activity::with('user')
            ->whereNotNull('image_path')
            ->latest()
            ->paginate(24);

        return view('gallery.index', compact('activities'));
    }

    /**
     * Store a new post (with optional image and downloadable study/code file).
     */
    public function store(Request $request)
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(['Academic', 'Revision', 'Coding', 'Activity', 'Photo', 'Event', 'Advertisement', 'Message'])],
            'activity_date' => ['nullable', 'required_if:category,Activity,Event', 'date'],
            'location' => ['nullable', 'required_if:category,Activity,Event', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'max:4096'],
            'image' => ['nullable', 'image', 'max:4096'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,txt,md,zip,py,php,js,java,cpp,c,html,css', 'max:10240'],
            'is_featured' => ['nullable', 'boolean'],
        ];
        if ($request->input('category') === 'Photo' && !$request->hasFile('image')) {
            $rules['images'] = ['required', 'array', 'min:1', 'max:10'];
        }

        $validated = $request->validate($rules);

        $imagePaths = [];
        foreach ($request->file('images', []) as $image) {
            $imagePaths[] = $image->store('activities/images', 'public');
        }
        if ($request->hasFile('image')) {
            $imagePaths[] = $request->file('image')->store('activities/images', 'public');
        }
        $imagePath = $imagePaths[0] ?? null;

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = $file->store('activities/materials', 'public');
        }

        Activity::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'activity_date' => $validated['activity_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'image_paths' => $imagePaths,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        if ($request->input('return_to') === 'dashboard') {
            return redirect()->route('member.dashboard')->with('success', 'Published to Six Mix successfully!');
        }

        return back()->with('success', 'Published to Six Mix successfully!');
    }

    /**
     * Member-only download endpoint for study/revision/coding materials.
     */
    public function download(Activity $activity)
    {
        abort_unless($activity->attachment_path && Storage::disk('public')->exists($activity->attachment_path), 404);

        return Storage::disk('public')->download(
            $activity->attachment_path,
            $activity->attachment_name ?? basename($activity->attachment_path)
        );
    }

    public function downloadImage(Activity $activity, int $imageIndex)
    {
        $imagePath = $activity->images[$imageIndex] ?? null;

        abort_unless($imagePath && Storage::disk('public')->exists($imagePath), 404);

        return Storage::disk('public')->download($imagePath, basename($imagePath));
    }

    public function showImage(Activity $activity, int $imageIndex)
    {
        $imagePath = $activity->images[$imageIndex] ?? null;

        abort_unless($imagePath && Storage::disk('public')->exists($imagePath), 404);

        $disk = Storage::disk('public');

        return response()->file($disk->path($imagePath), [
            'Content-Type' => $disk->mimeType($imagePath),
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Delete post (Admin/Moderator can delete any; Member can delete own).
     */
    public function destroy(Activity $activity)
    {
        $user = auth()->user();

        if (!in_array($user->role, ['admin', 'moderator']) && $activity->user_id !== $user->id) {
            return back()->with('error', 'You can only delete your own posts.');
        }

        Storage::disk('public')->delete($activity->images);

        if ($activity->attachment_path) {
            Storage::disk('public')->delete($activity->attachment_path);
        }

        $activity->delete();

        return back()->with('success', 'Post removed.');
    }
}
