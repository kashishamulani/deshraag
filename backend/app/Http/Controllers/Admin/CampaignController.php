<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignImage;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CampaignController extends Controller
{
    private string $coverFolder = 'uploads/campaign/cover';
    private string $imageFolder = 'uploads/campaign';

    /* ---------------- Pages ---------------- */

    public function index()
    {
        return view('admin.campaign.index');
    }

    public function create()
    {
        return view('admin.campaign.create', [
            'categories' => Category::orderBy('category_name')->get(),
        ]);
    }

    public function edit(Campaign $campaign)
    {
        return view('admin.campaign.edit', [
            'id'         => $campaign->campaign_id,
            'categories' => Category::orderBy('category_name')->get(),
        ]);
    }

    /* ---------------- API ---------------- */

    public function list(Request $request): JsonResponse
    {
        $campaigns = Campaign::query()
            ->with('category')
            ->withCount('images')
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('title', 'like', "%{$s}%")
                      ->orWhere('clocation', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('campaign_id')
            ->paginate(15);

        return response()->json($campaigns);
    }

    public function show(Campaign $campaign): JsonResponse
    {
        return response()->json($campaign->load('images'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate($this->rules(true), $this->messages());

        $cover = $this->move($request->file('cover_pic'), $this->coverFolder, date('pYhis'));

        $campaign = Campaign::create($this->mapData($request) + ['main_image' => $cover]);

        $this->saveImages($request, $campaign);

        return response()->json([
            'message' => 'Campaign has been inserted successfully',
            'data'    => $campaign->load('images'),
        ], 201);
    }

    public function update(Request $request, Campaign $campaign): JsonResponse
    {
        $request->validate($this->rules(false), $this->messages());

        $data = $this->mapData($request);

        if ($request->hasFile('cover_pic')) {
            File::delete(public_path($this->coverFolder . '/' . $campaign->main_image));
            $data['main_image'] = $this->move($request->file('cover_pic'), $this->coverFolder, date('pYhis'));
        }

        $campaign->update($data);
        $this->saveImages($request, $campaign);

        return response()->json([
            'message' => 'Campaign has been updated successfully',
            'data'    => $campaign->fresh()->load('images'),
        ]);
    }

    public function destroy(Campaign $campaign): JsonResponse
    {
        foreach ($campaign->images as $img) {
            File::delete(public_path($img->images));
            $img->delete();
        }

        File::delete(public_path($this->coverFolder . '/' . $campaign->main_image));
        $campaign->delete();

        return response()->json(['message' => 'Campaign has been deleted successfully']);
    }

    public function destroyImage(CampaignImage $image): JsonResponse
    {
        File::delete(public_path($image->images));
        $image->delete();

        return response()->json(['message' => 'Image has been deleted']);
    }

    /* ---------------- Helpers ---------------- */

    private function rules(bool $creating): array
    {
        return [
            'txttitle'             => 'required|string|max:255',
            'txtstartDate'         => 'required|date_format:Y-m-d',
            'txtendDate'           => 'required|date_format:Y-m-d|after_or_equal:txtstartDate',
            'txtLocation'          => 'required|string|max:255',
            'category'             => 'required|exists:category_master,category_id',
            'cover_pic'            => ($creating ? 'required' : 'nullable') . '|image|mimes:jpeg,jpg,png|max:4096',
            'textshortDescription' => 'required|string',
            'textfullDescription'  => 'required|string',
            'txtgoal'              => 'required|numeric|min:0',
            'txtpreamount'         => 'required|numeric|min:0',
            'txtstatus'            => 'required|in:0,1',
            'txtvideolink'         => 'nullable|url|max:500',
            'images'               => 'nullable|array|max:10',
            'images.*'             => 'image|mimes:jpeg,jpg,png,gif|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'cover_pic.mimes'               => 'Check the file type before uploading (jpeg, jpg, png only).',
            'category.required'             => 'Please select a campaign category.',
            'textshortDescription.required' => 'Short Description cannot be empty.',
            'textfullDescription.required'  => 'Full Description cannot be empty.',
            'txtvideolink.url'              => 'Please enter a valid video link (https://...).',
            'images.*.mimes'                => 'File type not valid!',
            'images.*.max'                  => 'Each image must be 2MB or less.',
            'txtstartDate.date_format'      => 'Start date must look like 2026-11-26.',
            'txtendDate.date_format'        => 'End date must look like 2026-11-26.',
            'txtendDate.after_or_equal'     => 'End date cannot be before the start date.',
        ];
    }

    private function mapData(Request $request): array
    {
        return [
            'category_id' => $request->category,
            'title'       => $request->txttitle,
            'short_desc'  => $request->textshortDescription,
            'full_desc'   => $request->textfullDescription,
            'clocation'   => $request->txtLocation,
            'pre_amount'  => $request->txtpreamount,
            'startdate'   => $request->txtstartDate,
            'enddate'     => $request->txtendDate,
            'goal'        => $request->txtgoal,
            'video_link'  => $request->txtvideolink ?? '',
            'cstatus'     => $request->txtstatus,
        ];
    }

    private function saveImages(Request $request, Campaign $campaign): void
    {
        foreach ($request->file('images', []) as $file) {
            $name = $this->move($file, $this->imageFolder, md5(uniqid('', true)));

            CampaignImage::create([
                'campaign_id' => $campaign->campaign_id,
                'images'      => $this->imageFolder . '/' . $name,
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