<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseCategoryStoreRequest;
use App\Http\Requests\Admin\CourseSubCategoryStoreRequest;
use App\Http\Requests\Admin\CourseSubCategoryUpdateRequest;
use App\Models\CourseCategory;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

class CourseSubCategoryController extends Controller
{
    use FileUpload; // استخدام Trait لتحميل الملفات | import fileupload to use it
    /**
     * عرض الفئات الفرعية 
     * Display a listing of the resource.
     */
    public function index(CourseCategory $course_category): View
    {
        // ممكن هنا اطبق العلاقات ولكن هذه الطريقة اسرع 
        $subCategories = CourseCategory::where('parent_id', $course_category->id)->get();  // استرجاع البيانات| get data
        return view('admin.course.course-sub-category.index', compact('course_category', 'subCategories'));
    }

    /**
     * عرض الفورم لاضافة الفئة الفرعية
     * Show the form for creating a new resource.
     */
    public function create(CourseCategory $course_category): View
    {
        return view('admin.course.course-sub-category.create', compact('course_category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseSubCategoryStoreRequest $request, CourseCategory $course_category)
    {
        $category = new CourseCategory();// تعريف اوبجكت جديد | declare new object

        if ($request->hasFile('image')) {
            $imagePath = $this->uploadFile($request->file('image')); // تعديل الصورة | Update image
            $this->deleteFile($request->image); // حذف الصورة القديمة | delete old image
            $category->image = $imagePath;
        }

        // $category->icon = $request->icon;
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->parent_id = $course_category->id;
        $category->show_at_trending = $request->show_at_trending ?? 0;
        $category->status = $request->status ?? 0;
        notyf()->success('Added Successfully'); // رسالة نجاح الاضافة | Success add message
        $category->save(); // حفظ الفئة الجديدة في قاعدة البيانات | Save New Data
        return to_route('admin.course-sub-categories.index', compact('course_category')); // اعادة توجيه المستخدم الى صفحة الفئات الفرعية | redirect user to specific page
    }

    /**
     * عرض الفئة الفرعية
     * @param CourseCategory $course_category >> جلب بيانات الفئة الرئيسية
     * @param CourseCategory $course_sub_category >> جلب البيانات الفئة الفرعية
     * Show the form for editing the specified resource.
     */
    public function edit(CourseCategory $course_category, CourseCategory $course_sub_category)
    {
        return view('admin.course.course-sub-category.edit', compact('course_category', 'course_sub_category'));
    }

    /**
     * حفط الفئة الفرعية 
     * Update the specified resource in storage.
     */
    public function update(
        CourseSubCategoryUpdateRequest $request,
        CourseCategory $course_category,
        CourseCategory $course_sub_category
    ) {
        $category = $course_sub_category;

        if ($request->hasFile('image')) {
            $imagePath = $this->uploadFile($request->file('image')); // تعديل الصورة | Update image
            $this->deleteFile($category->image); // حذف الصورة القديمة | delete old image
            $category->image = $imagePath;
        }

        // $category->icon = $request->icon;
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->parent_id = $course_category->id;
        $category->show_at_trending = $request->show_at_trending ?? 0;
        $category->status = $request->status ?? 0;
        notyf()->success('Updated Successfully'); // رسالة نجاح التعديل |  Success update message
        $category->save(); // حفظ الفئة في قاعدة البيانات | Save updated Data
        return to_route('admin.course-sub-categories.index', compact('course_category')); // اعادة توجيه المستخدم الى صفحة الفئات الفرعية | redirect user to specific page
    }

    /**
     * حذف فئة فرعية 
     * Remove the specified resource from storage.
     */
    public function destroy(CourseCategory $course_category, CourseCategory $course_sub_category)
    {
        try {
            $this->deleteFile($course_sub_category->image); // حذف الصورة القديمة | delete old image
            $course_sub_category->delete(); // حذف الفئة الفرعية من قاعدة البيانات | delete recored
            notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف | Success delete message
            return response(['message' => 'Deleted Successfully'], 200);  // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Course Sub Category Error >> " . $e); // تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);  // إرجاع استجابة بفشل العملية | Faild message
        }
    }
}
