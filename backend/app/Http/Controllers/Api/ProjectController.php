<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $projects = Project::query()
            ->with('photos')
            ->when(in_array($request->type, ['1', '2']), fn ($q) => $q->where('p_type', $request->type))
            ->when($request->q, fn ($q, $s) => $q->where('project_name', 'like', "%{$s}%"))
            ->orderByDesc('project_time')
            ->paginate(12);

        $projects->through(fn ($p) => [
            'id'          => $p->project_id,
            'type'        => $p->p_type,
            'name'        => $p->project_name,
            'description' => $p->project_desc,
            'year'        => $p->project_year,
            'date'        => $p->project_time,
                'cover'       => $p->project_cover ? asset('uploads/project/project_cover/' . $p->project_cover) : null,
            // first 3 photos for the card
            'photos'      => $p->photos->sortByDesc('post_date')->take(3)->map(fn ($ph) => $this->url($ph->image))->filter()->values(),
        ]);

        return response()->json($projects);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'id'          => $project->project_id,
            'name'        => $project->project_name,
            'description' => $project->project_desc,
            'year'        => $project->project_year,
            'date'        => $project->project_time,
            'cover'       => $project->project_cover ? asset('uploads/project/project_cover/' . $project->project_cover) : null,
            'photos'      => $project->photos->map(fn ($ph) => $this->url($ph->image))->filter()->values(),
        ]);
    }


    private function url(?string $path): ?string
    {
        if (!$path) return null;
        $path = ltrim(preg_replace('#/+#', '/', $path), '/');
        return asset(str_contains($path, '/') ? $path : 'uploads/project/project_pic/' . $path);
    }
}