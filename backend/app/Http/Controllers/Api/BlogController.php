<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private string $coverFolder = 'uploads/blogs/blog_cover/';

    public function index(Request $request): JsonResponse
    {
        $blogs = Blog::query()
            ->when($request->q, fn ($q, $s) => $q->where('blog_title', 'like', "%{$s}%"))
            ->orderByDesc('blog_id')
            ->paginate(9);

        $blogs->through(fn ($b) => $this->format($b, false));

        return response()->json($blogs);
    }

    public function show(Blog $blog): JsonResponse
    {
        return response()->json($this->format($blog->load('images'), true));
    }

    private function format(Blog $b, bool $full): array
    {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($b->blog_description ?? '')));

        $data = [
            'id'      => $b->blog_id,
            'title'   => $b->blog_title,
            'excerpt' => mb_strimwidth($plain, 0, 160, '...'),
            'date'    => $b->post_date ? Carbon::parse($b->post_date)->format('d M Y') : '',
            'cover'   => $b->blog_pic ? asset($this->coverFolder . $b->blog_pic) : null,
        ];

        if ($full) {
            $data['description'] = $b->blog_description;
            $data['images'] = $b->images->map(fn ($i) => asset($i->images))->values();
        }

        return $data;
    }
}