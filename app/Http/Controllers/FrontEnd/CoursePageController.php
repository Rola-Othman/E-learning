<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Admin\CourseLanguageController;
use App\Http\Controllers\Controller;
use App\Models\CoureseLanguage;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseLevel;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// عرض الكورسات في الهوم
class CoursePageController extends Controller
{
   
    /**
     *عرض صفحة الكورسات للزوار
     *Show courses page for visitors
     * @return View
     */
    function index(Request $request): View
    {
        // $courses = Course::where('is_approved', 'approved')
        //     ->where('status', 'active')
        //     ->when($request->filled('search'), function ($query) use ($request) {
        //         $query->where(function ($q) use ($request) {
        //             $q->where('title', 'like', '%' . $request->search . '%')
        //                 ->orWhere('description', 'like', '%' . $request->search . '%');
        //         });
        //     })
        //     ->when($request->filled('category'), function ($query) use ($request) {
        //         $query->whereIn('category_id', $request->category);
        //     })
        //     ->when($request->filled('level'), function ($query) use ($request) {
        //         $query->whereIn('course_level_id', $request->level);
        //     })
        //     ->when($request->filled('language'), function ($query) use ($request) {
        //         $query->whereIn('course_language_id', $request->language);
        //     })
        //     ->when($request->filled('from') && $request->filled('to'), function ($query) use ($request) {
        //         $query->whereBetween('price', [$request->from, $request->to]);
        //     })
        //     ->orderBy('id', $request->filled('order') ? $request->order : 'desc')
        //     ->paginate(12);


        //////////////////////////


        $courses = Course::where('is_approved', 'approved')->where('status', 'active')
            ->when($request->has('search') && $request->filled('search'), function ($query) use ($request) {
                // in this way the OR is not isolated it will like this:(is_approved = approved AND status = active AND title LIKE ...) OR description LIKE
                // $query->where('title', 'like', '%' . $request->search . '%')
                //     ->orWhere('description', 'like', '%' . $request->search . '%');

                // but in this way we isolated the Or it will like this: AND (title LIKE ... OR description LIKE ...)
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->has('category') && $request->filled('category'), function ($query) use ($request) {
                if (is_array($request->category)) {
                    $query->whereIn('category_id', $request->category);
                } else {
                    $query->where('category_id', $request->category);
                }
            })

            ->when($request->has('level') && $request->filled('level'), function ($query) use ($request) {
                $query->whereIn('course_level_id', $request->level);
            })
            ->when($request->has('language') && $request->filled('language'), function ($query) use ($request) {
                $query->whereIn('course_language_id', $request->language);
            })
            ->when($request->has('from')
                && $request->has('to')
                && $request->filled('from')
                && $request->filled('to'), function ($query) use ($request) {
                $query->whereBetween('price', [$request->from, $request->to]);
            })
            ->orderBy('id', $request->filled('order') ? $request->order : 'desc')->paginate(12);
        $categories = CourseCategory::where('status', 1)->whereNull('parent_id')->get();
        $levels = CourseLevel::all();
        $languages = CoureseLanguage::all();
        return view('frontend.pages.course-page', compact('courses', 'categories', 'levels', 'languages'));
    }

    /**
     * عرض صفحة تفاصيل الكورسات للزوار 
     * Show courses details page for visitors
     * @param string $slug
     * @return View
     */
    function show(string $slug): View
    {
        $course = Course::with('reviews')->where('slug', $slug)
            ->where('is_approved', 'approved')
            ->where('status', 'active')->firstOrFail();

        $ratingsCount = $course->reviews()->where('course_id', $course->id)->where('status', 1)
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating');

        $reviews = Review::where('course_id', $course->id)->where('status', 1)->paginate(10);

        return view('frontend.pages.course-details-page', compact('course', 'ratingsCount', 'reviews'));
    }

    /**
     * ارسال المراجعة | Send Review
     * @param Request $request
     * @return RedirectResponse
     */
    function storeReview(Request $request): RedirectResponse
    {
        $request->validate([
            'rating' => ['required', 'numeric'],
            'review' => ['required', 'string', 'max:1000'],
            'course' => ['required', 'integer']
        ]);
        $checkPurchase = Enrollment::where('user_id', user()->id)->where('course_id', $request->course)->exists();
        if (!$checkPurchase) {
            return redirect()->back()->with('error', 'Please Purchase Course First');
        }

        $alreadyReviwed = Review::where('user_id', user()->id)->where('course_id', $request->course)->where('status', 1)->exists();
        if ($alreadyReviwed) {
            return redirect()->back()->with('error', 'You Already Reviewed This Course');
        }
        $review = new Review();
        $review->user_id = user()->id;
        $review->review = $request->review;
        $review->course_id = $request->course;
        $review->rating = $request->rating;
        $review->save();
        return redirect()->back()->with('success', 'Review Submitted Successfully');
    }
}
