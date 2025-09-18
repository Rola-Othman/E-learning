<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use App\Models\CourseChapter;
use App\Models\LatestCourseSection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LatestCoursesSectionController extends Controller
{
    /**
     * عرض فورم لإدارة قسم الدورات الأخيرة
     * Display the form for managing the latest courses section.
     * @return View
     */
    public function index(): View
    {
        $categories = CourseCategory::all();
        $latestCourseSection= LatestCourseSection::first();
        return view('admin.sections.latest-course.index', compact('categories','latestCourseSection'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     *حفظ او انشاء قسم التصنيفات
     * Save or create the latest courses section.
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'category_one' => ['nullable', 'integer', 'exists:course_categories,id'],
            'category_two' => ['nullable', 'integer', 'exists:course_categories,id'],
            'category_three' => ['nullable', 'integer', 'exists:course_categories,id'],
            'category_four' => ['nullable', 'integer', 'exists:course_categories,id'],
            'category_five' => ['nullable', 'integer', 'exists:course_categories,id'],
        ]);

        LatestCourseSection::updateOrCreate(
            ['id' => 1],
            $validatedData
        );
        return redirect()->back()
            ->with('success', 'Latest courses section updated successfully.');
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
