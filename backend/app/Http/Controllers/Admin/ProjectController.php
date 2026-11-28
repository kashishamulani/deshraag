<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    private string $coverFolder = 'uploads/project/project_cover';

    /* ---------------- Pages ---------------- */

    public function index()
    {
        return view('admin.project.index');
    }

    public function create()
    {
        return view('admin.project.create', ['years' => $this->years()]);
    }

    public function edit(Project $project)
    {
        return view('admin.project.edit', [
            'id'    => $project->project_id,
            'years' => $this->years(),
        ]);
    }

    /* ---------------- API ---------------- */

    public function list(Request $request): JsonResponse
    {
        $projects = Project::query()
            ->withCount('photos')
            ->when(in_array($request->type, ['1', '2']), fn ($q) => $q->where('p_type', $request->type))
            ->when($request->q, fn ($q, $s) => $q->where('project_name', 'like', "%{$s}%"))
            ->orderByDesc('project_id')
            ->paginate(15);

        return response()->json($projects);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());

        $extra = ['posted_date' => now()];
        if ($request->hasFile('cover_pic')) {
            $extra['project_cover'] = $this->moveCover($request->file('cover_pic'));
        }

        $project = Project::create($this->mapData($data) + $extra);

        return response()->json([
            'message' => 'Project / Activity has been inserted successfully',
            'data'    => $project,
        ], 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json($project);
    }

    public function photos(Project $project): JsonResponse
    {
        return response()->json([
            'project' => $project->only(['project_id', 'project_name', 'project_year', 'p_type']),
            'photos'  => $project->photos()->orderByDesc('post_date')->get(),
        ]);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate($this->rules());
        $values = $this->mapData($data);

        if ($request->hasFile('cover_pic')) {
            if ($project->project_cover) {
                File::delete(public_path($this->coverFolder . '/' . $project->project_cover));
            }
            $values['project_cover'] = $this->moveCover($request->file('cover_pic'));
        }

        $project->update($values);

        return response()->json([
            'message' => 'Project / Activity has been updated successfully',
            'data'    => $project->fresh(),
        ]);
    }

    public function destroy(Project $project): JsonResponse
    {
        if ($project->project_cover) {
            File::delete(public_path($this->coverFolder . '/' . $project->project_cover));
        }

        $project->delete();

        return response()->json(['message' => 'Project / Activity has been deleted successfully']);
    }

    /* ---------------- Helpers ---------------- */

    private function rules(): array
    {
        return [
            'type'         => 'required|in:1,2',
            'project_name' => 'required|string|max:255',
            'project_time' => 'required|date_format:Y-m-d',
            'project_year' => 'required|digits:4',
            'project_desc' => 'nullable|string',
            'cover_pic'    => 'nullable|image|mimes:jpeg,jpg,png|max:4096',
        ];
    }

    private function mapData(array $d): array
    {
        return [
            'p_type'       => $d['type'],
            'project_name' => $d['project_name'],
            'project_desc' => $d['project_desc'] ?? '',
            'project_year' => $d['project_year'],
            'project_time' => $d['project_time'],
        ];
    }

    private function moveCover($file): string
    {
        File::ensureDirectoryExists(public_path($this->coverFolder));

        $name = md5(uniqid('', true)) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path($this->coverFolder), $name);

        return $name;
    }

    private function years(): array
    {
        return range(2018, (int) date('Y') + 1);
    }
}