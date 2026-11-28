<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    /* ---------------- Pages ---------------- */

    public function index()
    {
        return view('admin.vacancy.index');
    }

    public function create()
    {
        return view('admin.vacancy.create');
    }

    public function edit(Vacancy $vacancy)
    {
        return view('admin.vacancy.edit', ['id' => $vacancy->vacancy_id]);
    }

    /* ---------------- API ---------------- */

    public function list(Request $request): JsonResponse
    {
        $vacancies = Vacancy::query()
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('vacancy_name', 'like', "%{$s}%")
                      ->orWhere('vacancy_location', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('vacancy_id')
            ->paginate(15);

        return response()->json($vacancies);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $vacancy = Vacancy::create($this->mapData($data) + [
            'vacancy_status' => 1,
            'post_date'      => now(),
        ]);

        return response()->json([
            'message' => 'Vacancy has been inserted successfully',
            'data'    => $vacancy,
        ], 201);
    }

    public function show(Vacancy $vacancy): JsonResponse
    {
        return response()->json($vacancy);
    }

    public function update(Request $request, Vacancy $vacancy): JsonResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $vacancy->update($this->mapData($data));

        return response()->json([
            'message' => 'Vacancy has been updated successfully',
            'data'    => $vacancy->fresh(),
        ]);
    }

    public function destroy(Vacancy $vacancy): JsonResponse
    {
        $vacancy->delete();

        return response()->json(['message' => 'Vacancy has been deleted successfully']);
    }

    // Image upload used by the rich editor
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate(['file' => 'required|image|mimes:jpeg,jpg,png,gif|max:4096']);

        $file = $request->file('file');
        $name = uniqid('img_') . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path('uploads/editor'), $name);

        return response()->json(['location' => asset('uploads/editor/' . $name)]);
    }

    /* ---------------- Helpers ---------------- */

    private function rules(): array
    {
        return [
            'job_title'    => 'required|string|max:255',
            'job_location' => 'required|string|max:255',
            'education'    => 'required|string|max:255',
            'experience'   => 'required|string|max:50',
            'last_date'    => 'required|date_format:Y-m-d',
            'skills'       => 'required|string',
            'profile'      => 'required|string',
        ];
    }

    private function messages(): array
    {
        return [
            'skills.required'  => 'Skills cannot be empty',
            'profile.required' => 'Job profile cannot be empty',
        ];
    }

    private function mapData(array $d): array
    {
        return [
            'vacancy_name'      => $d['job_title'],
            'vacancy_location'  => $d['job_location'],
            'vacancy_education' => $d['education'],
            'vacancy_expirence' => $d['experience'],
            'vacancy_skills'    => $d['skills'],
            'vacancy_profile'   => $d['profile'],
            'vacancy_to'        => $d['last_date'],
        ];
    }
}