<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Testimonial;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage testimonials');
    }

    public function index(): View
    {
        $testimonials = Testimonial::orderBy('order')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $allowedExtensions = ['mp4', 'mov', 'qt', 'webm', 'avi', 'mkv', 'm4v', 'wmv', '3gp', 'flv', 'ogv'];

        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_role' => 'nullable|string|max:255',
            'feedback' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'client_avatar' => 'nullable|image|max:5120',
            'thumbnail' => 'nullable|image|max:5120',
            'video_url' => 'nullable|url',
            'video_file' => [
                'nullable',
                'file',
                'max:204800', // 200MB max
                function ($attribute, $value, $fail) use ($allowedExtensions) {
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowedExtensions)) {
                        $fail('The ' . $attribute . ' must be a supported video file (' . implode(', ', $allowedExtensions) . ').');
                    }
                },
            ],
        ]);

        $avatarPath = null;
        if ($request->hasFile('client_avatar')) {
            $avatarPath = ImageService::uploadAndOptimize($request->file('client_avatar'), 'testimonials');
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = ImageService::uploadAndOptimize($request->file('thumbnail'), 'testimonials/posters');
        }

        $videoPath = null;
        $videoPlatform = null;

        if ($request->hasFile('video_file')) {
            $videoFile = $request->file('video_file');
            $ext = strtolower($videoFile->getClientOriginalExtension());
            $filename = 'story_' . time() . '_' . Str::random(10) . '.' . $ext;
            $destinationDir = public_path('uploads/testimonials/videos');

            if (!file_exists($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }

            $videoFile->move($destinationDir, $filename);
            $videoPath = 'uploads/testimonials/videos/' . $filename;
            $videoPlatform = 'upload';
        } elseif ($request->filled('video_url')) {
            $url = $request->video_url;
            if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
                $videoPlatform = 'youtube';
            } elseif (str_contains($url, 'vimeo.com')) {
                $videoPlatform = 'vimeo';
            } else {
                $videoPlatform = 'external';
            }
        }

        $testimonial = Testimonial::create([
            'client_name' => $request->client_name,
            'client_company' => $request->client_company,
            'client_role' => $request->client_role,
            'feedback' => $request->feedback,
            'rating' => $request->rating,
            'client_avatar' => $avatarPath,
            'video_path' => $videoPath,
            'video_url' => $request->video_url,
            'video_platform' => $videoPlatform,
            'thumbnail_path' => $thumbnailPath,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured', false),
            'order' => Testimonial::count(),
        ]);

        ActivityLog::log('Created Testimonial', 'Created client story testimonial from: ' . $testimonial->client_name);

        return redirect()->route('admin.testimonials.index')->with('success', 'Client testimonial story created successfully.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $allowedExtensions = ['mp4', 'mov', 'qt', 'webm', 'avi', 'mkv', 'm4v', 'wmv', '3gp', 'flv', 'ogv'];

        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_role' => 'nullable|string|max:255',
            'feedback' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'client_avatar' => 'nullable|image|max:5120',
            'thumbnail' => 'nullable|image|max:5120',
            'video_url' => 'nullable|url',
            'video_file' => [
                'nullable',
                'file',
                'max:204800',
                function ($attribute, $value, $fail) use ($allowedExtensions) {
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowedExtensions)) {
                        $fail('The ' . $attribute . ' must be a supported video file (' . implode(', ', $allowedExtensions) . ').');
                    }
                },
            ],
        ]);

        $avatarPath = $testimonial->client_avatar;
        if ($request->hasFile('client_avatar')) {
            $avatarPath = ImageService::uploadAndOptimize($request->file('client_avatar'), 'testimonials');
        } elseif ($request->boolean('remove_avatar')) {
            if ($avatarPath && !str_starts_with($avatarPath, 'http') && file_exists(public_path($avatarPath))) {
                @unlink(public_path($avatarPath));
            }
            $avatarPath = null;
        }

        $thumbnailPath = $testimonial->thumbnail_path;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = ImageService::uploadAndOptimize($request->file('thumbnail'), 'testimonials/posters');
        } elseif ($request->boolean('remove_thumbnail')) {
            if ($thumbnailPath && file_exists(public_path($thumbnailPath))) {
                @unlink(public_path($thumbnailPath));
            }
            $thumbnailPath = null;
        }

        $videoPath = $testimonial->video_path;
        $videoUrl = $request->video_url;
        $videoPlatform = $testimonial->video_platform;

        if ($request->boolean('remove_video')) {
            if ($videoPath && file_exists(public_path($videoPath))) {
                @unlink(public_path($videoPath));
            }
            $videoPath = null;
            $videoUrl = null;
            $videoPlatform = null;
        }

        if ($request->hasFile('video_file')) {
            // Remove previous local video if existing
            if ($videoPath && file_exists(public_path($videoPath))) {
                @unlink(public_path($videoPath));
            }

            $videoFile = $request->file('video_file');
            $ext = strtolower($videoFile->getClientOriginalExtension());
            $filename = 'story_' . time() . '_' . Str::random(10) . '.' . $ext;
            $destinationDir = public_path('uploads/testimonials/videos');

            if (!file_exists($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }

            $videoFile->move($destinationDir, $filename);
            $videoPath = 'uploads/testimonials/videos/' . $filename;
            $videoPlatform = 'upload';
        } elseif ($request->filled('video_url')) {
            $videoUrl = $request->video_url;
            if (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be')) {
                $videoPlatform = 'youtube';
            } elseif (str_contains($videoUrl, 'vimeo.com')) {
                $videoPlatform = 'vimeo';
            } else {
                $videoPlatform = 'external';
            }
        }

        $testimonial->update([
            'client_name' => $request->client_name,
            'client_company' => $request->client_company,
            'client_role' => $request->client_role,
            'feedback' => $request->feedback,
            'rating' => $request->rating,
            'client_avatar' => $avatarPath,
            'video_path' => $videoPath,
            'video_url' => $videoUrl,
            'video_platform' => $videoPlatform,
            'thumbnail_path' => $thumbnailPath,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        ActivityLog::log('Updated Testimonial', 'Updated client story testimonial from: ' . $testimonial->client_name);

        return redirect()->route('admin.testimonials.index')->with('success', 'Client testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        ActivityLog::log('Deleted Testimonial', 'Deleted testimonial from: ' . $testimonial->client_name);

        if ($testimonial->video_path && file_exists(public_path($testimonial->video_path))) {
            @unlink(public_path($testimonial->video_path));
        }

        if ($testimonial->thumbnail_path && file_exists(public_path($testimonial->thumbnail_path))) {
            @unlink(public_path($testimonial->thumbnail_path));
        }

        if ($testimonial->client_avatar && !str_starts_with($testimonial->client_avatar, 'http') && file_exists(public_path($testimonial->client_avatar))) {
            @unlink(public_path($testimonial->client_avatar));
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $orders = $request->input('orders', []);
        foreach ($orders as $index => $id) {
            Testimonial::where('id', $id)->update(['order' => $index]);
        }

        ActivityLog::log('Reordered Testimonials', 'Reordered client testimonials sequence.');

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonials reordered successfully.');
    }
}
