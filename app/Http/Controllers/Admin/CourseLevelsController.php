<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseLevel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

class CourseLevelsController extends Controller
{
    /**
     * عرض صفحة المستويات
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $levels = CourseLevel::paginate(15); // استرجاع البيانات ع حسب عدد الصفحات | get data by paginate
        return view('admin.course.course-level.index', compact('levels'));
    }

    /**
     * عرض فورم اضافة المستوى 
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.course.course-level.create');
    }


    /**
     * لحفظ المستوى 
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //Rule::unique(User::class)->ignore($this->user()->id)
        $request->validate([
            'name' => ['required', 'max:255', 'unique:course_levels']
        ]); // التحقق من البيانات المدخلة | check integrity of data

        $level = new CourseLevel(); // تعريف اوبجكت جديد | declare new object
        $level->name = $request->name;
        $level->slug = Str::slug($request->name);
        $level->save(); // حفظ المستوى الجديدة في قاعدة البيانات | Save New Data
        notyf()->success('Added Successfully'); // رسالة نجاح الاضافة | Success add message
        return to_route('admin.course-level.index'); // اعادة توجيه المستخدم الى صفحة المستويات | redirect user to specific page
    }

    /**
     * عرض فورم تعديل المستوى
     * Show the form for editing the specified resource.
     */
    public function edit(CourseLevel $course_level)
    {
        return view('admin.course.course-level.edit', compact('course_level'));
    }

    /**
     * تحديث المستوى
     * Update the specified resource in storage.
     */
    public function update(Request $request, CourseLevel $course_level)
    {
        //Rule::unique(User::class)->ignore($this->user()->id)
        $request->validate([
            'name' => ['required', 'max:255', 'unique:course_levels,name,' . $course_level->id]
        ]);// التحقق من البيانات المدخلة | check integrity of data

        $course_level->name = $request->name;
        // $course_language->slug = Str::slug($request->name);
        $course_level->save(); // حفظ المستوى في قاعدة البيانات | Save updated Data
        notyf()->success('Updated Successfully'); // رسالة نجاح التحديث | Success update message
        return to_route('admin.course-level.index'); // اعادة توجيه المستخدم الى صفحة المستويات | redirect user to specific page
    }

    /**
     * حذف المستوى
     * Remove the specified resource from storage.
     */
      public function destroy(CourseLevel $course_level)
    {
        try {
          //  throw ValidationException::withMessages(['you have an error']); 
            $course_level->delete(); // حذف المستوى من قاعدة البيانات | delete recored
             notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف| Success delete message
            return response(['message' => 'Deleted Successfully'], 200); // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Course Levels Error >> " .$e);// تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);   // إرجاع استجابة بفشل العملية | Faild message
        }
    }
}
