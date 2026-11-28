<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    private string $coverFolder = 'uploads/blogs/blog_cover';
    private string $imageFolder = 'uploads/blogs';

    /* ---------------- Pages ---------------- */

    public function index()
    {
        return view('admin.blog.index');
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blog.edit', ['id' => $blog->blog_id]);
    }

    /* ---------------- API ---------------- */

    public function list(Request $request): JsonResponse
    {
        $blogs = Blog::query()
            ->withCount('images')
            ->when($request->q, fn ($q, $s) => $q->where('blog_title', 'like', "%{$s}%"))
            ->orderByDesc('blog_id')
            ->paginate(15);

        return response()->json($blogs);
    }

    public function show(Blog $blog): JsonResponse
    {
        return response()->json($blog->load('images'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate($this->rules(true), $this->messages());

        $cover = $this->move($request->file('cover_pic'), $this->coverFolder, date('pYhis'));

        $blog = Blog::create([
            'blog_title'       => $request->txtNoticeTitle,
            'blog_pic'         => $cover,
            'blog_description' => $request->textAreaDescription,
            'post_date'        => now(),
        ]);

        $this->saveImages($request, $blog);

        return response()->json([
            'message' => 'Story successfully submitted!',
            'data'    => $blog->load('images'),
        ], 201);
    }

    public function update(Request $request, Blog $blog): JsonResponse
    {
        $request->validate($this->rules(false), $this->messages());

        $data = [
            'blog_title'       => $request->txtNoticeTitle,
            'blog_description' => $request->textAreaDescription,
        ];

        if ($request->hasFile('cover_pic')) {
            File::delete(public_path($this->coverFolder . '/' . $blog->blog_pic));
            $data['blog_pic'] = $this->move($request->file('cover_pic'), $this->coverFolder, date('pYhis'));
        }

        $blog->update($data);
        $this->saveImages($request, $blog);

        return response()->json([
            'message' => 'Story has been updated successfully',
            'data'    => $blog->fresh()->load('images'),
        ]);
    }

    public function destroy(Blog $blog): JsonResponse
    {
        foreach ($blog->images as $img) {
            File::delete(public_path($img->images));
            $img->delete();
        }

        File::delete(public_path($this->coverFolder . '/' . $blog->blog_pic));
        $blog->delete();

        return response()->json(['message' => 'Story has been deleted successfully']);
    }

    public function destroyImage(BlogImage $image): JsonResponse
    {
        File::delete(public_path($image->images));
        $image->delete();

        return response()->json(['message' => 'Image has been deleted']);
    }

    /* ---------------- Helpers ---------------- */

    private function rules(bool $creating): array
    {
        return [
            'txtNoticeTitle'      => 'required|string|max:255',
            'cover_pic'           => ($creating ? 'required' : 'nullable') . '|image|mimes:jpeg,jpg,png|max:4096',
            'textAreaDescription' => 'required|string',
            'images'              => 'nullable|array|max:10',
            'images.*'            => 'image|mimes:jpeg,jpg,png,gif|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'cover_pic.mimes'              => 'Check the file type before uploading (jpeg, jpg, png only).',
            'textAreaDescription.required' => 'Story Description cannot be blank.',
            'images.*.mimes'               => 'File type not valid!',
            'images.*.max'                 => 'Each image must be 2MB or less.',
        ];
    }

    private function saveImages(Request $request, Blog $blog): void
    {
        foreach ($request->file('images', []) as $file) {
            $name = $this->move($file, $this->imageFolder, md5(uniqid('', true)));

            BlogImage::create([
                'blog_id' => $blog->blog_id,
                'images'  => $this->imageFolder . '/' . $name,
            ]);
        }
    }

    private function move($file, string $folder, string $base): string
    {
        File::ensureDirectoryExists(public_path($folder));

        $name = $base . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path($folder), $name);

        return $name;
    }
}