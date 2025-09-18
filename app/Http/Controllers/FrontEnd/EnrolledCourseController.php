<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseChapterLesson;
use App\Models\Enrollment;
use App\Models\WatchHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EnrolledCourseController extends Controller
{
    /**
     * عرض الكورسات التي تم شرائها
     * Display purchased courses
     * @return View
     */
    function index(): View
    {
        $enrollments = Enrollment::with('course')->where('user_id', user()->id)->get();
        return view('frontend.student-dashboard.enrolled-course.index', compact('enrollments'));
    }

    /**
     * عرض تفاصيل الكورس
     * Display Course Details
     * @param string $slug 
     * @return View
     */
    function playerIndex(string $slug): View
    {
        $course = Course::where('slug', $slug)->firstOrFail();

        // شرط للتحقق من أن الطالب فعلا انضم الى الكورس و قد دفع
        if (!Enrollment::where('user_id', user()->id)
            ->where('course_id', $course->id)
            ->where('have_access', 1)
            ->exists())
            return abort(404);

        $lastWatchHistory = WatchHistory::where([
            'user_id' => user()->id,
            'course_id' => $course->id
        ])->orderBy('updated_at', 'desc')->first(); // هنا انا جبت آخر مشاهدة للطالب علشان اول م يدخل ع الكورس يجيبه الى اخر فديو وقف عنده

        $watchedLessonIds = WatchHistory::where([
            'user_id' => user()->id,
            'course_id' => $course->id,
            'is_completed' => 1
        ])->pluck('lesson_id')->toArray();  // check about completed lessons to make it checked in checkbox in blade

        $lessonCount = CourseChapterLesson::where('course_id', $course->id)->count();
        return view('frontend.student-dashboard.enrolled-course.player-index', compact('course', 'lastWatchHistory', 'watchedLessonIds', 'lessonCount'));
    }

    /**
     * تشغيل الدروس بناءا ع النوع
     * run lessons depend on type
     * @param Request $request
     * @return response
     */
    function getLessonContent(Request $request)
    {
        $lesson = CourseChapterLesson::where([
            'course_id' => $request->course_id,
            'chapter_id' => $request->chapter_id,
            'id' => $request->lesson_id,
        ])->first();
        return response()->json($lesson);
    }

    /**
     * تحديث سجل المشاهدة للطالب
     * update the Watch History for student
     * @param Request $request
     *  @return response
     */
    function updateWatchHistory(Request $request)
    {
        WatchHistory::updateOrCreate(
            [
                'user_id' => user()->id,
                'lesson_id' => $request->lesson_id
            ],
            [
                'course_id' => $request->course_id,
                'chapter_id' => $request->chapter_id,
                'updated_at' => now(),
            ]
        );
    }

    /**
     * لما يضغط ع التشيك بوكس يتنفذا هذا الامر
     * تحديث اكمال الدروس للطالب
     * update the completion of the lessons for student
     * @param Request $request
     *  @return response
     */
    function updateLessonCompletion(Request $request): Response
    {
        $watchedLesson = WatchHistory::where([
            'user_id' => user()->id,
            'lesson_id' => $request->lesson_id
        ])->first();
        WatchHistory::updateOrCreate(
            [
                'user_id' => user()->id,
                'lesson_id' => $request->lesson_id
            ],
            [
                'course_id' => $request->course_id,
                'chapter_id' => $request->chapter_id,
                'is_completed' => $watchedLesson->is_completed == 1 ? 0 : 1,
            ]
        );

        return response(['status' => 'success', 'message' => 'updated successfully']);
    }
    
    /**
     * تحميل ملف الدرس
     * Download lesson file
     * @param string $id
     * @return response
     */
    function fileDownload(string $id){
        $lesson = CourseChapterLesson::findOrFail($id);
        return response()->download(public_path($lesson->file_path));
    }
}
