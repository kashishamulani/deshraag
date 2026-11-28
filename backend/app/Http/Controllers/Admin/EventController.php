<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class EventController extends Controller
{
    private string $coverFolder = 'uploads/events/event_cover';
    private string $imageFolder = 'uploads/events';

    /* ---------------- Pages ---------------- */

    public function index()
    {
        return view('admin.events.index');
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', ['id' => $event->event_id]);
    }

    /* ---------------- API ---------------- */

    public function list(Request $request): JsonResponse
    {
        $events = Event::query()
            ->withCount('images')
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('event_title', 'like', "%{$s}%")
                      ->orWhere('event_location', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('event_id')
            ->paginate(15);

        return response()->json($events);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json($event->load('images'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate($this->rules(true), $this->messages());

        $cover = $this->move($request->file('cover_pic'), $this->coverFolder, date('pYhis'));

        $event = Event::create($this->mapData($request) + [
            'event_pic' => $cover,
            'post_date' => now(),
        ]);

        $this->saveImages($request, $event);

        return response()->json([
            'message' => 'Event has been inserted successfully',
            'data'    => $event->load('images'),
        ], 201);
    }

    public function update(Request $request, Event $event): JsonResponse
    {
        $request->validate($this->rules(false), $this->messages());

        $data = $this->mapData($request);

        if ($request->hasFile('cover_pic')) {
            File::delete(public_path($this->coverFolder . '/' . $event->event_pic));
            $data['event_pic'] = $this->move($request->file('cover_pic'), $this->coverFolder, date('pYhis'));
        }

        $event->update($data);
        $this->saveImages($request, $event);

        return response()->json([
            'message' => 'Event has been updated successfully',
            'data'    => $event->fresh()->load('images'),
        ]);
    }

    public function destroy(Event $event): JsonResponse
    {
        foreach ($event->images as $img) {
            File::delete(public_path($img->images));
            $img->delete();
        }

        File::delete(public_path($this->coverFolder . '/' . $event->event_pic));
        $event->delete();

        return response()->json(['message' => 'Event has been deleted successfully']);
    }

    public function destroyImage(EventImage $image): JsonResponse
    {
        File::delete(public_path($image->images));
        $image->delete();

        return response()->json(['message' => 'Image has been deleted']);
    }

    /* ---------------- Helpers ---------------- */

    private function rules(bool $creating): array
    {
        return [
            'txtNoticeDate'       => 'required|date_format:Y-m-d H:i',
            'txtNoticeLocation'   => 'required|string|max:255',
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
            'textAreaDescription.required' => 'Event Description cannot be empty',
            'images.*.mimes'               => 'File type not valid!',
            'images.*.max'                 => 'Each image must be 2MB or less.',
            'txtNoticeDate.date_format' => 'Event date must look like 2026-11-26 15:30.',
        ];
    }

    private function mapData(Request $request): array
    {
        return [
            'event_date'     => $request->txtNoticeDate,
            'event_title'    => $request->txtNoticeTitle,
            'event_location' => $request->txtNoticeLocation,
            'event_desc'     => $request->textAreaDescription,
        ];
    }

    private function saveImages(Request $request, Event $event): void
    {
        foreach ($request->file('images', []) as $file) {
            $name = $this->move($file, $this->imageFolder, md5(uniqid('', true)));

            EventImage::create([
                'event_id' => $event->event_id,
                'images'   => $this->imageFolder . '/' . $name,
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