<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectPhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectPhotoController extends Controller
{
    private string $folder = 'uploads/project/project_pic';

    public function index()
    {
        return view('admin.project.photos');
    }

    // Page: photos of one project / activity (data comes from the API)
    public function show(Project $project)
    {
        return view('admin.project.photos_view', ['id' => $project->project_id]);
    }

    // Projects (type 1) or Activities (type 2) for the dropdown
    public function projects(Request $request): JsonResponse
    {
        $request->validate(['type' => 'required|in:1,2']);

        return response()->json(
            Project::where('p_type', $request->type)
                ->orderBy('project_name')
                ->get(['project_id', 'project_name'])
        );
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'sltphototitle' => 'required|exists:projects,project_id',
            'photos'        => 'required|array|max:10',
            'photos.*'      => 'image|mimes:jpeg,jpg,png,gif,bmp|max:2048',
        ], [
            'sltphototitle.required' => 'Please select a project or activity.',
            'photos.required'        => 'Please select at least one photo.',
            'photos.*.image'         => 'File type not valid!',
            'photos.*.mimes'         => 'File type not valid!',
            'photos.*.max'           => 'Each image must be 2MB or less.',
            'photos.max'             => 'You can upload a maximum of 10 photos at a time.',
        ]);

        File::ensureDirectoryExists(public_path($this->folder));

        $count = 0;
        foreach ($request->file('photos') as $file) {
            $name = md5(uniqid('', true)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move(public_path($this->folder), $name);

            ProjectPhoto::create([
                'project_id' => $request->sltphototitle,
                'image'      => $this->folder . '/' . $name, // same format the old site stored
                'post_date'  => now(),
            ]);
            $count++;
        }

        return response()->json(['message' => $count . ' photo(s) uploaded successfully!'], 201);
    }


          public function destroy(ProjectPhoto $photo): JsonResponse
    {
        File::delete(public_path($photo->image));
        $photo->delete();

        return response()->json(['message' => 'Photo has been deleted']);
    }
}