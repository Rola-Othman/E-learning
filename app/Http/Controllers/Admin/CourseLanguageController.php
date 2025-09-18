<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoureseLanguage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Validation\ValidationException;

class CourseLanguageController extends Controller
{
    /**
     * عرض صفحة اللغات
     * Display a listing of the resource.
     */
    public function index(): View
    {
        //     $instructorRequests = User::where('approve_status', 'pending')->orWhere('approve_status', 'rejected')->get(); // استرجاع جميع الطلبات المعلقة
        $languages = CoureseLanguage::paginate(15); // استرجاع البيانات ع حسب عدد الصفحات | get data by paginate
        return view('admin.course.course-languages.index', compact('languages'));
    }

    /**
     * عرض فورم اضافة لغة جديدة
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.course.course-languages.create');
    }


    /**
     * لحفظ اللغة الجديدة
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //Rule::unique(User::class)->ignore($this->user()->id)
        $request->validate([
            'name' => ['required', 'max:255', 'unique:courese_languages']
        ]); // التحقق من البيانات المدخلة | check integrity of data

        $language = new CoureseLanguage(); // تعريف اوبجكت جديد | declare new object
        $language->name = $request->name;
        $language->slug = Str::slug($request->name);
        $language->save(); // حفظ اللغة الجديدة في قاعدة البيانات | Save New Data
        notyf()->success('Added Successfully'); // رسالة نجاح الاضافة | Success add message
        return to_route('admin.course-language.index'); // اعادة توجيه المستخدم الى صفحة اللغات | redirect user to specific page
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * عرض فورم تعديل اللغة
     * Show the form for editing the specified resource.
     */
    public function edit(CoureseLanguage $course_language)
    {
        return view('admin.course.course-languages.edit', compact('course_language'));
    }

    /**
     * تحديث اللغة
     * Update the specified resource in storage.
     */
    public function update(Request $request, CoureseLanguage $course_language)
    {
        //Rule::unique(User::class)->ignore($this->user()->id)
        $request->validate([
            'name' => ['required', 'max:255', 'unique:courese_languages,name,' . $course_language->id]
        ]); // التحقق من البيانات المدخلة

        $course_language->name = $request->name;
        // $course_language->slug = Str::slug($request->name);
        $course_language->save(); // حفظ اللغة في قاعدة البيانات | Save updated Data
        notyf()->success('Updated Successfully'); // رسالة نجاح التحديث | Success update message
        return to_route('admin.course-language.index'); // اعادة توجيه المستخدم الى صفحة اللغات | redirect user to specific page
    }

    /**
     * حذف اللغة
     * Remove the specified resource from storage.
     */
    public function destroy(CoureseLanguage $course_language)
    {
        try {
          //  throw ValidationException::withMessages(['you have an error']); 
            $course_language->delete(); // حذف اللغة من قاعدة البيانات | delete recored
             notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف| Success delete message
            return response(['message' => 'Deleted Successfully'], 200); // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Course Languages Error >> " .$e);// تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);   // إرجاع استجابة بفشل العملية | Faild message
        }
    }
}
