<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use App\Models\PhotoTitle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class PhotoGalleryController extends Controller
{
    private string $folder = 'uploads/photo_gallery';

    /* ---------------- Pages ---------------- */

    public function index()
    {
        return view('admin.photogallery.index');
    }

    public function create()
    {
        return view('admin.photogallery.create');
    }

    public function show(PhotoTitle $album)
    {
        return view('admin.photogallery.show', ['id' => $album->photo_title_id]);
    }

    public function edit(PhotoTitle $album)
    {
        return view('admin.photogallery.edit', ['id' => $album->photo_title_id]);
    }

    /* ---------------- API ---------------- */

    public function list(Request $request): JsonResponse
    {
        $albums = PhotoTitle::query()
            ->withCount('photos')
            ->when($request->q, fn ($q, $s) => $q->where('photo_title', 'like', "%{$s}%"))
            ->orderByDesc('photo_title_id')
            ->paginate(12);

        return response()->json($albums);
    }

    // All albums for the "Select Album" dropdown
    public function albums(): JsonResponse
    {
        return response()->json(
            PhotoTitle::orderByDesc('photo_title_id')->get(['photo_title_id', 'photo_title'])
        );
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'photo_title' => 'required|string|max:255|unique:photo_title,photo_title',
            'imagefile'   => 'required|image|mimes:jpeg,jpg,png,gif|max:2048',
        ], [
            'photo_title.unique' => 'This Photo Title is already inserted!',
        ]);

        $name = $this->moveFile($request->file('imagefile'), date('pYhis'));

        $album = PhotoTitle::create([
            'photo_title' => $request->photo_title,
            'image'       => $name,
            'post_date'   => now(),
        ]);

        return response()->json([
            'message' => 'Photo Album has been inserted successfully',
            'data'    => $album,
        ], 201);
    }

    // One album with its photos
    public function showAlbum(PhotoTitle $album): JsonResponse
    {
        $photos = GalleryPhoto::where('photo_title_id', $album->photo_title_id)
            ->orderByDesc('gallery_photo_id')
            ->get();

        return response()->json(['album' => $album, 'photos' => $photos]);
    }

    public function update(Request $request, PhotoTitle $album): JsonResponse
    {
        $request->validate([
            'photo_title' => [
                'required', 'string', 'max:255',
                Rule::unique('photo_title', 'photo_title')->ignore($album->photo_title_id, 'photo_title_id'),
            ],
            'imagefile' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ], [
            'photo_title.unique' => 'This Photo Title is already inserted!',
        ]);

        $data = ['photo_title' => $request->photo_title];

        if ($request->hasFile('imagefile')) {
            File::delete(public_path($this->folder . '/' . $album->image));
            $data['image'] = $this->moveFile($request->file('imagefile'), date('pYhis'));
        }

        $album->update($data);

        return response()->json([
            'message' => 'Photo Album has been updated successfully',
            'data'    => $album->fresh(),
        ]);
    }

    public function destroy(PhotoTitle $album): JsonResponse
    {
        foreach ($album->photos as $photo) {
            File::delete(public_path($photo->image));
            $photo->delete();
        }

        File::delete(public_path($this->folder . '/' . $album->image));
        $album->delete();

        return response()->json(['message' => 'Album and all its photos have been deleted']);
    }

    // Upload photos, album chosen in the form (Add Photos page)
    public function uploadPhotos(Request $request): JsonResponse
    {
        $request->validate(array_merge(
            ['sltphototitle' => 'required|exists:photo_title,photo_title_id'],
            $this->photoRules()
        ), $this->photoMessages());

        $count = $this->savePhotos($request, (int) $request->sltphototitle);

        return response()->json(['message' => $count . ' photo(s) uploaded successfully!'], 201);
    }

    // Upload photos to the album being managed (album page)
    public function storePhotos(Request $request, PhotoTitle $album): JsonResponse
    {
        $request->validate($this->photoRules(), $this->photoMessages());

        $count = $this->savePhotos($request, $album->photo_title_id);

        return response()->json(['message' => $count . ' photo(s) uploaded successfully!'], 201);
    }

    public function destroyPhoto(GalleryPhoto $photo): JsonResponse
    {
        File::delete(public_path($photo->image));
        $photo->delete();

        return response()->json(['message' => 'Photo has been deleted']);
    }

    /* ---------------- Helpers ---------------- */

    private function photoRules(): array
    {
        return [
            'photos'   => 'required|array|max:10',
            'photos.*' => 'image|mimes:jpeg,jpg,png,gif,bmp|max:2048',
        ];
    }

    private function photoMessages(): array
    {
        return [
            'photos.required' => 'Please select at least one photo.',
            'photos.*.image'  => 'File type not valid!',
            'photos.*.mimes'  => 'File type not valid!',
            'photos.*.max'    => 'Each image must be 2MB or less.',
            'photos.max'      => 'You can upload a maximum of 10 photos at a time.',
        ];
    }

    private function savePhotos(Request $request, int $albumId): int
    {
        $count = 0;

        foreach ($request->file('photos') as $file) {
            $name = $this->moveFile($file, md5(uniqid('', true)));

            GalleryPhoto::create([
                'photo_title_id' => $albumId,
                'image'          => $this->folder . '/' . $name, // same format the old site stored
                'post_date'      => now(),
            ]);
            $count++;
        }

        return $count;
    }

    private function moveFile($file, string $baseName): string
    {
        File::ensureDirectoryExists(public_path($this->folder));

        $name = $baseName . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path($this->folder), $name);

        return $name;
    }
}