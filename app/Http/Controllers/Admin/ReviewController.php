<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Exception;

class ReviewController extends Controller
{
    /**
     * عرض المراجعات والموافقة عليها | Display Reviews and approved it
     * @return View
     */
    public function index(): View
    {
        $reviews = Review::with('course', 'user')->latest()->paginate(20);
        return view('admin.review.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, Review $reviwe)
    {
        $reviwe->status = $request->status ? 1 : 0;
        $reviwe->save();
        return redirect()->back()->with('success', 'Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $reviwe)
    {
        try {
            $reviwe->delete(); // حذف المستوى من قاعدة البيانات | delete recored
             notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف| Success delete message
            return response(['message' => 'Deleted Successfully'], 200); // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Course Reviwes Error >> " .$e);// تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);   // إرجاع استجابة بفشل العملية | Faild message
        }
    }
}
