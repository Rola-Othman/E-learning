<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutUsSectionUpdateController;
use App\Models\AboutUsSection;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AboutUsSectionController extends Controller
{
    use FileUpload;
    /**
     * عرض فورم اضافة من نحن
     * Display a form for adding "About Us" section.
     * @return View
     */
    public function index(): View
    {
        $about = AboutUsSection::first();
        return view('admin.sections.about-section.index', compact('about'));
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
    public function store(AboutUsSectionUpdateController $request)
    {
     //   dd($request->all());
        $data  = [
            'rounded_text' => $request->rounded_text,
            'title' => $request->about_title,
            'description' => $request->about_description,
            'button_text' => $request->button_text,
            'button_url' => $request->button_url,
            'video_url' => $request->video_url,
            'lerner_count' => $request->lerner_count,
            'lerner_count_text' => $request->lerner_count_text
        ];

        if ($request->hasFile('image')) {
            $image = $this->uploadFile($request->file('image'));
            $data['image'] = $image;
            $this->deleteFile($request->old_image); // Delete old image if exists
        }

        if ($request->hasFile('video_image')) {
            $video_image = $this->uploadFile($request->file('video_image'));
            $data['video_image'] = $video_image;
            $this->deleteFile($request->old_video_image); // Delete old image if exists
        }

        if ($request->hasFile('lerner_image')) {
            $lerner_image = $this->uploadFile($request->file('lerner_image'));
            $data['lerner_image'] = $lerner_image;
            $this->deleteFile($request->old_lerner_image); // Delete old image if exists
        }

        AboutUsSection::updateOrcreate(
            ['id' => 1],
            $data
        );

        notyf()->success('updated successfully');
        return redirect()->back();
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
