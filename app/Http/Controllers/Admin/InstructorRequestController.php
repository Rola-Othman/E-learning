<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InstructorRequestApprovedMail;
use App\Mail\InstructorRequestRejectMail;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class InstructorRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $instructorRequests = User::where('approve_status', 'pending')->orWhere('approve_status', 'rejected')->get(); // استرجاع جميع الطلبات المعلقة
        return view('admin.instructor-request.index', compact('instructorRequests')); // تمرير البيانات إلى الصفحة
    } // عرض جميع الطلبات المعلقة والمرفوضة

    /**
     * Update the specified resource in storage.
     * تحديث حالة الطلب
     */
    public function update(Request $request, User $instructor_request): RedirectResponse
    {
        //dd($request->all()); // عرض جميع البيانات المرسلة من النموذج
        $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'], // التحقق من صحة البيانات
        ]);

        $instructor_request->approve_status = $request->status; // تحديث حالة الموافقة
        $request->status == 'approved' ? $instructor_request->role = 'instructor' : ''; // تغيير الرول من طالب الى مدرب
        $instructor_request->save(); // حفظ التعديلات
        
       self::sendNotifications($instructor_request); // ارسال رسالة القبول او الرفض للمدرب

        return redirect()->back(); // إعادة توجيه المستخدم إلى الصفحة السابقة
    }

    public static function sendNotifications(User $instructor_request):void // ارسال رسالة القبول او الرفض للمدرب
    {
        switch ($instructor_request->approve_status) {
            case 'approved': // في حالة الموافقة
                if (config('mail_queue.is_queue')) {
                    Mail::to($instructor_request->email)->queue(new InstructorRequestApprovedMail()); // ارسال الايميل باستخدام الكيو
                } else {
                    Mail::to($instructor_request->email)->send(new InstructorRequestApprovedMail()); // ارسال الايميل بدون الكيو
                }
                break;
            case 'rejected': // في حالة الرفض
                if (config('mail_queue.is_queue')) {
                    Mail::to($instructor_request->email)->queue(new InstructorRequestRejectMail()); // ارسال الايميل باستخدام الكيو
                } else {
                    Mail::to($instructor_request->email)->send(new InstructorRequestRejectMail()); // ارسال الايميل بدون الكيو
                }
                break;
        }
    } public function download(User $user)
    {
        return response()->download(public_path($user->document)); // تحميل الملف
    }
}
