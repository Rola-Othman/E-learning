<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoSection;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class VideoSectionController extends Controller
{
    use FileUpload;
    /**
     * عرض فورم اضافة قسم الفيديو
     * Display the form for adding a Video section.
     * @return View
     */
    public function index(): View
    {
        $video = VideoSection::first();
        return view('admin.sections.video-section.index', compact('video'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('background')) {
            $background = $this->uploadFile($request->file('background'));
            $validatedData['background'] = $background;
            $this->deleteFile($request->old_background); // Delete old image if exists
        }


        VideoSection::updateOrCreate(
            ['id' => 1],
            $validatedData
        );
        return redirect()->back()
            ->with('success', 'Updated successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
