<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseBasicInfoCreateRequest;
use App\Models\CoureseLanguage;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseChapter;
use App\Models\CourseLevel;
use App\Models\User;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    use FileUpload;
    /**
     * show courses
     * عرض الدورات
     */
    function index(): View
    {
        $courses = Course::with('instructor')->orderBy('id', 'DESC')->paginate(25); // Eager Loading >> هذه راح تسوي فقط استعلامين الاستعلام الاول انها تجيب الكورسات ثم تسوي استعلام لكل المدربين الي تابعين لهذا الكورس
        //  $courses = Course::with('instructor')->paginate(25); //Lazy Loading >> هنا راح تسوي استعلام للكورس ومن ثم تسوي استعلام لكل المدربين 25 مرة

        return view('admin.course.course-module.index', compact('courses'));
    }

    /**
     * حفظ التغييرات ع حالة الدورة
     * save changes on approval status
     */
    function updateApproval(Request $request, Course $course): Response
    {
        $course->is_approved = $request->status;
        $course->save();
        return response([
            'status' => 'success',
            'message' => 'Updated Successfully.'
        ]); // رسالة نجاح العملية | Success Message
    }

    /**
     * Show add course from
     * عرض فورم الاضافة للدورات
     */
    function create(): View
    {
        $instructors = User::where('role', 'instructor')->where('approve_status', 'approved')->get();
        return view('admin.course.course-module.create', compact('instructors'));
    }

    /**
     *  حفظ البيانات الأساسية
     * Store Basic Info
     */
    function storeBasicInfo(CourseBasicInfoCreateRequest $request)
    {
        $thumbnailPath = $this->uploadFile($request->file('thumbnail')); // صورة الكورس | Course Image
        $course = new Course();
        $course->title = $request->title;
        $course->slug = Str::slug($request->title);
        $course->seo_description = $request->seo_description;
        $course->thumbnail = $thumbnailPath;
        $course->demo_video_storage = $request->demo_video_storage;
        $course->demo_video_source = $request->filled('file') ? $request->file : $request->url;
        $course->price = $request->price;
        $course->discount = $request->discount;
        $course->description = $request->description;
        $course->instructor_id =  $request->instructor;
        $course->save();

        //Save Course ID on session
        Session::put('course_create_id', $course->id);

        return response([
            'status' => 'success',
            'message' => 'Updated Successfully.',
            'redirect' => route('admin.courses.edit', ['id' => $course->id, 'step' => $request->next_step])
        ]); // رسالة نجاح العملية | Success Message
    }

    /**
     * Show forms depend on tabs
     *عرض الفورمز بناءا ع step
     */
    function edit(Request $request)
    {
        switch ($request->step) {
            case '1':
                $course = Course::findOrFail($request->id);
                return view('admin.course.course-module.edit', compact('course'));
                break;
            case '2':
                $categories = CourseCategory::where('status', 1)->whereNull('parent_id')->get();
                $levels = CourseLevel::all();
                $languages = CoureseLanguage::all();
                $course = Course::findOrFail($request->id);
                return view('admin.course.course-module.more-info', compact('categories', 'levels', 'languages', 'course'));
                break;
            case '3':
                $courseId = $request->id;
                $chapters = CourseChapter::where(['course_id' => $courseId])->orderBy('order')->get();
                return view('admin.course.course-module.course-content', compact('courseId', 'chapters'));
                break;
            case '4':
                $editMode = true;
                $course = Course::findOrFail($request->id);
                return view('admin.course.course-module.finish', compact('course', 'editMode'));
                break;
        }
    }

    /**
     * تنفيذ العملية بناءا ع التاب الحالي
     * Execute operation depend on current_step
     */
    function update(Request $request)
    {
        switch ($request->current_step) {
            case '1':
                $rules = [
                    'title' => ['required', 'max:255', 'string'],
                    'seo_description' => ['nullable', 'max:255', 'string'],
                    'demo_video_storage' => ['nullable', 'in:youtube,vimeo,external_link,upload', 'string'],
                    'price' => ['required', 'numeric'],
                    'discount' => ['nullable', 'numeric'],
                    'description' => ['required'],
                    'thumbnail' => ['nullable', 'image', 'max:3000'],
                    'demo_video_source' => ['nullable']
                ]; // بناء قائمة تحقق من صحة البيانات | Build validation rules
                // if ($request->filled('file')) {
                //     $rules[] = ['file' => ['required', 'string']]; // اذا اختار اليوزر ملف| If the user selected a file
                // } else {
                //     $rules[] = ['file' => ['required', 'string']]; // اذا اختار اليوزر رابط| if the user selected an link
                // }
                $request->validate($rules); // التحقق من صحة البيانات | check data are correct
                $course = Course::findOrFail($request->id);

                if ($request->hasFile('thumbnail')) {
                    $thumbnailPath = $this->uploadFile($request->file('thumbnail')); // صورة الكورس | Course Image
                    $this->deleteFile($course->thumbnail); // حذف الصورة القديمة | Delete old image
                    $course->thumbnail = $thumbnailPath;
                }
                $course->title = $request->title;
                $course->slug = Str::slug($request->title);
                $course->seo_description = $request->seo_description;
                $course->demo_video_storage = $request->demo_video_storage;
                $course->demo_video_source =  $request->filled('file') ? $request->file : $request->url;
                $course->price = $request->price;
                $course->discount = $request->discount;
                $course->description = $request->description;
                $course->instructor_id = $course->instructor->id;//Auth::guard('web')->user()->id;
                $course->save();
                //Save Course ID on session
                Session::put('course_create_id', $course->id);

                return response([
                    'status' => 'success',
                    'message' => 'Updated Successfully.',
                    'redirect' => route('admin.courses.edit', ['id' => $course->id, 'step' => $request->next_step])
                ]); // رسالة نجاح العملية | Success Message
                break;
            case '2':
                $request->validate([
                    'capacity'           => ['nullable', 'numeric'],
                    'duration'           => ['required', 'numeric'],
                    'qna'                => ['nullable', 'boolean'],
                    'certificate'        => ['nullable', 'boolean'],
                    'category'           => ['required', 'integer'],
                    'level'    => ['required', 'integer'],
                    'language' => ['required', 'integer'],
                ]);
                $course = Course::findOrFail($request->id);
                $course->capacity = $request->capacity;
                $course->duration = $request->duration;
                $course->qna = $request->qna ? 1 : 0;
                $course->certificate = $request->certificate ? 1 : 0;
                $course->category_id = $request->category;
                $course->course_level_id = $request->level;
                $course->course_language_id = $request->language;
                $course->save();
                return response([
                    'status' => 'success',
                    'message' => 'Updated Successfully.',
                    'redirect' => route('admin.courses.edit', ['id' => $course->id, 'step' => $request->next_step])
                ]); // رسالة نجاح العملية | Success Message
                break;
            case '3':
                return response([
                    'status' => 'success',
                    'message' => 'Updated Successfully.',
                    'redirect' => route('admin.courses.edit', ['id' => $request->id, 'step' => $request->next_step])
                ]);
                break;
            case '4':
                $request->validate([
                    'message'           => ['nullable', 'string', 'max:1000'],
                    'status'           => ['required', 'in:active,inactive,draft']
                ]);
                $course = Course::findOrFail($request->id);
                $course->message_for_reviewer = $request->message;
                $course->status = $request->status;
                $course->save();
                return response([
                    'status' => 'success',
                    'message' => 'Updated Successfully.',
                    'redirect' => route('admin.courses.index')
                ]);
                break;
        }
    }
}
