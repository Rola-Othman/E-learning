<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Exception;
class TestimonialController extends Controller
{
    use FileUpload;
    /**
     * عرض صفحة اضافة قسم testimonial | Show testimonial section page
     * @return View
     */
    public function index(): View
    {
        $testimonials = Testimonial::paginate(20);
        return view('admin.sections.testimonial.index', compact('testimonials'));
    }

    /**
     *عرض صفحة اضافة testimonial | Show create testimonial page
     * @return View
     */
    public function create(): View
    {
        return view('admin.sections.testimonial.create');
    }

    /**
     * حفظ بيانات testimonial | Store testimonial
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_image' => ['required', 'image', 'max:3000'],
            'rating' => ['required', 'numeric'],
            'review' => ['required', 'string', 'max:1000'],
            'user_name' => ['required', 'string', 'max:255'],
            'user_title' => ['required', 'string', 'max:255'],
        ]);

        $user_image = $this->uploadFile($request->file('user_image'));

        $testimonial = new Testimonial();
        $testimonial->rating = $request->rating;
        $testimonial->review = $request->review;
        $testimonial->user_image =  $user_image;
        $testimonial->user_name = $request->user_name;
        $testimonial->user_title = $request->user_title;

        $testimonial->save();

        return redirect()->route('admin.testimonial-section.index')->with('success', 'Created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * عرض صفحة تعديل testimonial | Show edit testimonial page
     * @param Testimonial $testimonial_section
     * @return View
     */
   public function edit(Testimonial $testimonial_section) : View
    {
        return view('admin.sections.testimonial.edit', compact('testimonial_section'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
           'user_image' => ['nullable', 'image', 'max:3000'],
            'rating' => ['required', 'numeric'],
            'review' => ['required', 'string', 'max:1000'],
            'user_name' => ['required', 'string', 'max:255'],
            'user_title' => ['required', 'string', 'max:255'],
        ]);


        $testimonial = Testimonial::findOrFail($id);

        if($request->hasFile('user_image')) {
            $user_image = $this->uploadFile($request->file('user_image'));
            $this->deleteFile($request->old_image);
            $testimonial->user_image = $user_image;
        }

        $testimonial->rating = $request->rating;
        $testimonial->review = $request->review;
        $testimonial->user_name = $request->user_name;
        $testimonial->user_title = $request->user_title;
        $testimonial->save();


        return redirect()->route('admin.testimonial-section.index')->with('success', 'Created successfully.');;
    }

    /**
     * حذف testimonial | Delete testimonial
     * @param Testimonial $testimonial_section
     * @return Response
     */
    public function destroy(Testimonial $testimonial_section)
    {
        try {
            $this->deleteFile($testimonial_section->image);
            $testimonial_section->delete();
            notyf()->success('Deleted Successfully!');
            return response(['message' => 'Deleted Successfully!'], 200);
        }catch(Exception $e) {
            logger("Course Language Error >> ".$e);
            return response(['message' => 'Something went wrong!'], 500);
        }
    }
}
