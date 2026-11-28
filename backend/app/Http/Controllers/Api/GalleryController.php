<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use App\Models\PhotoTitle;
use App\Models\VideoGallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    private string $folder = 'uploads/photo_gallery/';

    // Album list
    public function albums(Request $request): JsonResponse
    {
        $albums = PhotoTitle::query()
            ->withCount('photos')
            ->when($request->q, fn ($q, $s) => $q->where('photo_title', 'like', "%{$s}%"))
            ->orderByDesc('photo_title_id')
            ->paginate(12);

        $albums->through(fn ($a) => [
            'id'     => $a->photo_title_id,
            'title'  => $a->photo_title,
            'cover'  => $this->url($a->image),
            'photos' => $a->photos_count,
        ]);

        return response()->json($albums);
    }

    // One album with its photos
    public function album(PhotoTitle $album): JsonResponse
    {
        $photos = GalleryPhoto::where('photo_title_id', $album->photo_title_id)
            ->orderByDesc('gallery_photo_id')
            ->get()
            ->map(fn ($p) => $this->url($p->image))
            ->filter()
            ->values();

        return response()->json([
            'id'     => $album->photo_title_id,
            'title'  => $album->photo_title,
            'cover'  => $this->url($album->image),
            'photos' => $photos,
        ]);
    }

    // All videos
    public function videos(): JsonResponse
    {
        $videos = VideoGallery::orderByDesc('video_gallery_id')->get()->map(fn ($v) => [
            'id'    => $v->video_gallery_id,
            'title' => $v->video_gallery_title,
            'link'  => $v->video_gallery_link,
        ]);

        return response()->json($videos);
    }

    // Album cover stores only a file name; photos store a full path. Handle both.
    private function url(?string $path): ?string
{
    if (!$path) return null;

    // collapse any repeated slashes (uploads/photo_gallery//x.JPG -> uploads/photo_gallery/x.JPG)
    $path = ltrim(preg_replace('#/+#', '/', $path), '/');

    return asset(str_contains($path, '/') ? $path : $this->folder . $path);
}
}