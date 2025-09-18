<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BecomeInstructorSection;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BecomeInstructorSectionController extends Controller
{
    use FileUpload;
    /**
     * عرض فورم اضافة قسم انضم كمدرب
     * Display the form for adding a Become Instructor section.
     * @return View
     */
    public function index():View
    {
        $become_instructor = BecomeInstructorSection::first();
        return view('admin.sections.become-instructor.index', compact('become_instructor'));
    }

    /**
     * حفظ بيانات قسم انضم كمدرب
     * Store the Become Instructor section data.
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request):RedirectResponse
    {
        $validatedData = $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'header_title' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('image')) {
            $image = $this->uploadFile($request->file('image'));
            $validatedData['image'] = $image;
            $this->deleteFile($request->old_image); // Delete old image if exists
        }


        BecomeInstructorSection::updateOrCreate(
            ['id' => 1],
            $validatedData
        );
        return redirect()->back()
            ->with('success', 'Updated successfully.');
    }
}
