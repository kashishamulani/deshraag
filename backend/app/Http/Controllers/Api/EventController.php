<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    private string $coverFolder = 'uploads/events/event_cover/';

    public function index(Request $request): JsonResponse
    {
        $events = Event::query()
            ->when($request->when === 'upcoming', fn ($q) => $q->where('event_date', '>=', now())->orderBy('event_date'))
            ->when($request->when === 'past',     fn ($q) => $q->where('event_date', '<',  now())->orderByDesc('event_date'))
            ->when(!in_array($request->when, ['upcoming', 'past']), fn ($q) => $q->orderByDesc('event_date'))
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('event_title', 'like', "%{$s}%")
                      ->orWhere('event_location', 'like', "%{$s}%");
                });
            })
            ->paginate(12);

        $events->through(fn ($e) => $this->format($e, false));

        return response()->json($events);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json($this->format($event->load('images'), true));
    }

    private function format(Event $e, bool $full): array
    {
        $d = Carbon::parse($e->event_date);

        $data = [
            'id'       => $e->event_id,
            'title'    => $e->event_title,
            'location' => $e->event_location,
            'day'      => $d->format('d'),
            'month'    => strtoupper($d->format('M')),
            'date'     => $d->format('d-m-Y'),
            'time'     => $d->format('h:i A'),
            'is_past'  => $d->isPast(),
            'cover'    => $e->event_pic ? asset($this->coverFolder . $e->event_pic) : null,
        ];

        if ($full) {
            $data['description'] = $e->event_desc;
            $data['images'] = $e->images->map(fn ($i) => asset($i->images))->values();
        }

        return $data;
    }
}