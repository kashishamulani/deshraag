<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoGallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\PhotoTitle;

class VideoGalleryController extends Controller
{
    /* ---------------- Pages ---------------- */

    public function index()
    {
        return view('admin.videogallery.index');
    }

    public function create()
    {
        return view('admin.videogallery.create');
    }

    public function edit(VideoGallery $video)
    {
        return view('admin.videogallery.edit', ['id' => $video->video_gallery_id]);
    }

    /* ---------------- API ---------------- */

    public function list(Request $request): JsonResponse
    {
        $videos = VideoGallery::query()
            ->with('album:photo_title_id,photo_title')
            ->when($request->q, fn ($q, $s) => $q->where('video_gallery_title', 'like', "%{$s}%"))
            ->orderByDesc('video_gallery_id')
            ->paginate(15);

        return response()->json($videos);
    }

    public function show(VideoGallery $video): JsonResponse
    {
        return response()->json($video);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'photo_title_id' => 'required|exists:photo_title,photo_title_id',
            'txtlink'        => 'required|array|min:1|max:10',
            'txtlink.*'      => 'required|url|max:500',
        ], [
            'photo_title_id.required' => 'Please select an album.',
            'txtlink.*.required'      => 'YouTube link is required.',
            'txtlink.*.url'           => 'Please enter a valid link (https://...).',
        ]);

        $album = PhotoTitle::findOrFail($request->photo_title_id);

        $created = [];
        foreach ($request->txtlink as $link) {
            $created[] = VideoGallery::create([
                'photo_title_id'      => $album->photo_title_id,
                'video_gallery_title' => $album->photo_title,   // keeps the old column filled
                'video_gallery_link'  => $link,
                'post_date'           => now(),
            ]);
        }

        return response()->json([
            'message' => 'Video Link has been inserted successfully',
            'data'    => $created,
        ], 201);
    }

    public function update(Request $request, VideoGallery $video): JsonResponse
    {
        $data = $request->validate([
            'photo_title_id'     => 'required|exists:photo_title,photo_title_id',
            'video_gallery_link' => 'required|url|max:500',
        ]);

        $data['video_gallery_title'] = PhotoTitle::find($data['photo_title_id'])->photo_title;

        $video->update($data);

        return response()->json([
            'message' => 'Video Link has been updated successfully',
            'data'    => $video->fresh(),
        ]);
    }

    // Videos of one album (?album=3). Without ?album it returns all.
public function videos(Request $request): JsonResponse
{
    $videos = VideoGallery::query()
        ->when($request->album, fn ($q, $a) => $q->where('photo_title_id', $a))
        ->orderByDesc('video_gallery_id')
        ->get()
        ->map(fn ($v) => [
            'id'    => $v->video_gallery_id,
            'title' => $v->video_gallery_title,
            'link'  => $v->video_gallery_link,
        ]);

    return response()->json($videos);
}

    public function destroy(VideoGallery $video): JsonResponse
    {
        $video->delete();

        return response()->json(['message' => 'Video Link has been deleted successfully']);
    }
}