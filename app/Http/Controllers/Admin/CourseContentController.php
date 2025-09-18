<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\CourseChapterLesson;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use function Flasher\Notyf\Prime\notyf;

class CourseContentController extends Controller
{
    /**
     * عرض مودال اضافة شابتر جديد
     * Show create chapter modal
     */
    function createChapterModal(string $id): String
    {
        return view('admin.course.course-module.partials.course-chapter-modal', compact('id'))->render(); //هنا الرندر تقوله رجع لي محتوى الاتش تي امل نفسه لا تعرضه في المتصفح عشان ارسله للاجاكس
    }

    /**
     * حفظ الشابتر
     * Save chapter
     */
    function storeChapter(Request $request, $courseId): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]); // تأكد من صحة البيانات المدخلة | Validate the fields 
        $course = Course::findOrFail($courseId);
        $chapter = new CourseChapter(); // نيو اوبجكت | New Object
        $chapter->title = $request->title;
        $chapter->course_id = $courseId;
        $chapter->instructor_id = $course->instructor_id;
        $chapter->order = CourseChapter::where('course_id', $courseId)->count() + 1; // حفظ ترتيب الشابتر بناء ع  عدد الشابترات للكورس وزيد 1
        $chapter->save(); // حفظ الشابتر في قاعدة البيانات | Save chapter in database
        notyf()->success('Added Successfully'); // رسالة نجاح الاضافة |  Success add message

        return redirect()->back();
    }

    /**
     * عرض المودال للتعديل
     * Show modal to upddate
     */
    function editChapterModal(string $id): String
    {
        $editMode = true;
        $chapter = CourseChapter::where([
            'id' => $id
        ])->firstOrFail();
        return view('admin.course.course-module.partials.course-chapter-modal', compact('chapter', 'editMode'))->render(); //هنا الرندر تقوله رجع لي محتوى الاتش تي امل نفسه لا تعرضه في المتصفح عشان ارسله للاجاكس
    }
    /**
     * حفظ التغييرات ع الشابتر
     * Save changes
     */
    function updateChapter(Request $request, $chapterId): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]); // تأكد من صحة البيانات المدخلة | Validate the fields 
        $chapter = CourseChapter::findOrFail($chapterId); // استرجاع الشابتر للتعديل | Get chapter to update
        $chapter->title = $request->title;
        $chapter->save(); // حفظ الشابتر في قاعدة البيانات | Save chapter in database
        return redirect()->back();
    }
    /**
     * حذف الشابتر 
     * remove chapter
     */
    function destroyChapter(string $id): Response
    {

        try {
            $chapter = CourseChapter::findOrFail($id);  // استرجاع الشابتر لغرض الحذف | get chapter to delete
            $chapter->delete($chapter);
            notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف | Success delete message
            return response(['message' => 'Deleted Successfully'], 200);  // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Course Chapter Error >> " . $e); // تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);  // إرجاع استجابة بفشل العملية | Faild message
        }
    }
    /**
     * عرض مودال اضافة درس جديد
     * Show create lesson modal
     */
    function createLesson(Request $request): String
    {
        // dd($request->all()); // هنا للتأكد من البيانات التي تم ارسالها من الجافا سكريبت
        $courseId = $request->course_id;
        $chapterId = $request->chapter_id;
        return view(
            'admin.course.course-module.partials.chapter-lesson-modal',
            compact('courseId', 'chapterId')
        )->render(); //هنا الرندر تقوله رجع لي محتوى الاتش تي امل نفسه لا تعرضه في المتصفح عشان ارسله للاجاكس
    }

    /**
     * حفظ الدرس الجديد
     * Save new lesson
     */
    function storeLesson(Request $request): RedirectResponse
    {
        $rules = [
            'title'         => ['required', 'string', 'max:255'],
            'source'       => ['required', 'string'],
            // 'path'          => ['required'],
            'file_type'     => ['required', 'in:video,audio,file,pdf,doc'],
            'duration'      => ['required'],
            'is_preview'    => ['nullable', 'boolean'],
            'downloadable'  => ['nullable', 'boolean'],
            'description'   => ['required']
        ]; // بناء قائمة تحقق | Build Validation List

        // if ($request->filled('file')) {
        //     $rules[] = ['file' => ['required']];
        // } else {
        //     $rules[] = ['url' => ['required']];
        // }

        if (!$request->filled('file')) {
            $rules['url'] = ['required'];
        }
        if (!$request->filled('url')) {
            $rules['file'] = ['required'];
        }

        $request->validate($rules); // التحقق من صحة البيانات| Check integrity of data

        $lesson = new CourseChapterLesson(); // تعريف نيو اوبجكت | Define new object
        $lesson->title         = $request->title;
        $lesson->slug = Str::slug($request->title);
        $lesson->storage       = $request->source;
        $lesson->file_path     = $request->filled('file') ? $request->file : $request->url;
        $lesson->file_type     = $request->file_type;
        $lesson->duration      = $request->duration;
        $lesson->is_preview    = $request->filled('is_preview') ? 1 : 0;
        $lesson->downloadable  =  $request->filled('downloadable') ? 1 : 0;
        $lesson->description   = $request->description;
        $lesson->instructor_id = Auth::user()->id;
        $lesson->course_id     = $request->course_id;
        $lesson->chapter_id    = $request->chapter_id;
        $lesson->order = CourseChapterLesson::where('chapter_id', $request->chapter_id)->count() + 1; // حفظ ترتيب الدروس بناء ع  عدد الدروس للشابتر وزيد 1

        $lesson->save(); // حفظ الدرس | Save lesson

        notyf()->success("Added successfully"); // رسالة نجاح العملية | Operation success message 

        return redirect()->back(); // ألعودة الى صفحة الشابترات | Back to chapters page
    }



    /**
     * عرض مودال تعديل الدرس
     * Show edit lesson modal
     */
    function editLesson(Request $request): String
    {
        // dd($request->all());
        $editMode = true;
        $courseId = $request->course_id;
        $chapterId = $request->chapter_id;
        $lessonId = $request->lesson_id;
        //'id', $request->lesson_id

        $lesson = CourseChapterLesson::where([
            'id' => $lessonId,
            'chapter_id' => $chapterId,
            'course_id' => $courseId,
            'instructor_id' => Auth::user()->id
        ])->first();

        return view('admin.course.course-module.partials.chapter-lesson-modal',
            compact('courseId', 'chapterId', 'lesson', 'editMode')
        )->render(); //هنا الرندر تقوله رجع لي محتوى الاتش تي امل نفسه لا تعرضه في المتصفح عشان ارسله للاجاكس
    }

    /**
     * حفظ التغييرات
     * Save changes
     */
    function updateLesson(Request $request, string $id): RedirectResponse
    {
        $rules = [
            'title'         => ['required', 'string', 'max:255'],
            'source'       => ['required', 'string'],
            'file_type'     => ['required', 'in:video,audio,file,pdf,doc'],
            'duration'      => ['required'],
            'is_preview'    => ['nullable', 'boolean'],
            'downloadable'  => ['nullable', 'boolean'],
            'description'   => ['required']
        ]; // بناء قائمة تحقق | Build Validation List


        if (!$request->filled('file')) {
            $rules['url'] = ['required'];
        }
        if (!$request->filled('url')) {
            $rules['file'] = ['required'];
        }

        $request->validate($rules); // التحقق من صحة البيانات| Check integrity of data

        $lesson = CourseChapterLesson::findOrFail($id); // تعريف نيو اوبجكت | Define new object
        $lesson->title         = $request->title;
        $lesson->slug = Str::slug($request->title);
        $lesson->storage       = $request->source;
        $lesson->file_path     = $request->filled('file') ? $request->file : $request->url;
        $lesson->file_type     = $request->file_type;
        $lesson->duration      = $request->duration;
        $lesson->is_preview    = $request->filled('is_preview') ? 1 : 0;
        $lesson->downloadable  =  $request->filled('downloadable') ? 1 : 0;
        $lesson->description   = $request->description;
        $lesson->instructor_id = Auth::user()->id;
        $lesson->course_id     = $request->course_id;
        $lesson->chapter_id    = $request->chapter_id;

        $lesson->save(); // حفظ الدرس | Save lesson

        notyf()->success("Updated successfully"); // رسالة نجاح العملية | Operation success message 

        return redirect()->back();
    }

    function destroyLesson(string $id): Response
    {
        try {
            $lesson = CourseChapterLesson::findOrFail($id); // استرجاع الدرس لغرض الحذف | get lesson to delete
            $lesson->delete($lesson);
            notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف | Success delete message
            return response(['message' => 'Deleted Successfully'], 200);  // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Course Chapter Lesson Error >> " . $e); // تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);  // إرجاع استجابة بفشل العملية | Faild message
        }
    }

    // sort chapter lesson
    /**
     * حفظ تغيير ترتيب الدروس
     * Save Change order lessons
     */
    function sortLesson(Request $request, string $id)
    {
        $newOrders = $request->order_ids;
        foreach ($newOrders as $key => $itemId) {
            $lesson = CourseChapterLesson::where(['chapter_id' => $id, 'id' => $itemId])->first();
            $lesson->order = $key + 1;
            $lesson->save(); // حفظ الدرس | Save lesson
        }
        return response(['message' => 'Updated Successfully', 'status' => 'success']);  // إرجاع استجابة بنجاح العملية |  Success update message
    }

    /** 
     * return sort chapter list
     * عرض مودال لترتيب الشابترات
     */
    function sortChapter(string $id): String
    {
        $chapters = CourseChapter::where('course_id', $id)->orderBy('order')->get();
        return view('admin.course.course-module.partials.course-chapter-sort-modal', compact('chapters'))->render(); //هنا الرندر تقوله رجع لي محتوى الاتش تي امل نفسه لا تعرضه في المتصفح عشان ارسله للاجاكس
    }

    /**
     * Save Order Chapter change
     * حفظ ترتيب الشابترات
     */
    function updatesortChapter(Request $request, string $id)
    {
        $newOrders = $request->order_ids;
        foreach ($newOrders as $key => $itemId) {
            $chapter = CourseChapter::where(['course_id' => $id, 'id' => $itemId])->first();
            $chapter->order = $key + 1;
            $chapter->save(); // حفظ الشابتر | Save chapter
        }
        return response(['message' => 'Updated Successfully', 'status' => 'success']);  // إرجاع استجابة بنجاح العملية |  Success update message
    }
}
