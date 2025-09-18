<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseCategoryStoreRequest;
use App\Http\Requests\Admin\CourseCategoryUpdateRequest;
use App\Models\CourseCategory;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;


class CourseCategoryController extends Controller
{
    use FileUpload; // استخدام Trait لتحميل الملفات | import fileupload to use it
    /**
     * عرض قائمة الفئات
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = CourseCategory::whereNull('parent_id')->paginate(15); // استرجاع البيانات ع حسب عدد الصفحات | get data by paginate
        
        return view('admin.course.course-category.index', compact('categories'));
    }

    /**
     * عرض فورم الاضافة فئة جديدة
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.course.course-category.create');
    }

    /**
     * حفظ عملية اضافة فئة جديدة
     * Store a newly created resource in storage.
     */
    public function store(CourseCategoryStoreRequest $request): RedirectResponse
    {
        $imagePath = $this->uploadFile($request->file('image')); // رفع الصورة | Upload image
        $category = new CourseCategory(); // تعريف اوبجكت جديد | declare new object
        $category->image = $imagePath;
        // $category->icon = $request->icon;
        $category->name = $request->name;
        $category->slug =  Str::slug($request->name);
        $category->show_at_trending = $request->show_at_trending ?? 0;
        $category->status = $request->status ?? 0;
        notyf()->success('Added Successfully'); // رسالة نجاح الاضافة | Success add message
        $category->save(); // حفظ الفئة الجديدة في قاعدة البيانات | Save New Data
        return to_route('admin.course-categories.index'); // اعادة توجيه المستخدم الى صفحة الفئات | redirect user to specific page
    }

    /**
     * عرض الفئة المختارة لتعديلها
     * Show the form for editing the specified resource.
     */
    public function edit(CourseCategory $course_category): View
    {
        return view('admin.course.course-category.edit', compact('course_category'));
    }

    /**
     * حفظ عملية تعديل الفئة
     * Update the specified resource in storage.
     */
    public function update(CourseCategoryUpdateRequest $request, CourseCategory $course_category): RedirectResponse
    {
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadFile($request->file('image')); // تعديل الصورة | Update image
            $this->deleteFile($course_category->image); // حذف الصورة القديمة | delete old image
            $course_category->image = $imagePath;
        }

        // $course_category->icon = $request->icon;
        $course_category->name = $request->name;
        $course_category->slug =  Str::slug($request->name);
        $course_category->show_at_trending = $request->show_at_trending ?? 0;
        $course_category->status = $request->status ?? 0;
        notyf()->success('Updateed Successfully'); // رسالة نجاح التعديل |  Success update message
        $course_category->save(); // حفظ الفئة  في قاعدة البيانات | Save updated Data
        return to_route('admin.course-categories.index'); // اعادة توجيه المستخدم الى صفحة الفئات | redirect user to specific page
    }

    /**
     * حذف فئة محددة
     * Remove the specified resource from storage.
     */
    public function destroy(CourseCategory $course_category)
    {
         try {
            if(CourseCategory::where('parent_id', $course_category->id)->exists()){
                 return response(['message' => 'Can not delete a category with subcategory'], 422);  // استرجاع رسالة خطأ في حال حذف رئيسي تابع لاكثر من فئة
            }
            $this->deleteFile($course_category->image); // حذف الصورة القديمة | delete old image
            $course_category->delete(); // حذف المستوى من قاعدة البيانات | delete recored
             notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف | Success delete message
            return response(['message' => 'Deleted Successfully'], 200);  // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Course Category Error >> " .$e); // تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);  // إرجاع استجابة بفشل العملية | Faild message
        }
    }
}
