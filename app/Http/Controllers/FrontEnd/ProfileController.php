<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Http\Requests\FrontEnd\PasswordUpdateRequest;
use App\Http\Requests\FrontEnd\ProfileUpdateRequest;
use App\Http\Requests\FrontEnd\SocialUpdateRequest;
use App\Models\InstructorPayoutInformation;
use App\Models\PayoutGateway;
use App\Models\User;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    use FileUpload; // استخدام الترايت الخاص برفع الملفات
    function index(): View
    {
        return view('frontend.student-dashboard.profile.index');
    } // عرض صفحة الملف الشخصي


    /** 
     * حفظ معلومات السحب للمدرب
     */
    function updateGatewayInfo(Request $request)
    {
        InstructorPayoutInformation::updateOrCreate(
            ['instructor_id' => user()->id],
            [
                'gateway' => $request->gateway,
                'information' => $request->information
            ]
        );

        notyf()->success('Updated Successfully');

        return redirect()->back();
    }
    function instructorIndex(): View
    {
        $gateways =  PayoutGateway::where('status', 1)->get();
        return view('frontend.instructor-dashboard.profile.index', compact('gateways'));
    } // عرض صفحة الملف الشخصي للمدرب

    function profileUpdate(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = Auth::user(); //استرجاع اليوزر الحالي

        if ($request->hasFile('avatar')) { // التحقق من ان الصورة ليست فارغة
            $avatarPath = $this->uploadFile($request->file('avatar')); // رفع الملف
            $this->deleteFile($user->image); // حذف الصورة القديمة
            $user->image =  $avatarPath;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->bio = $request->about;
        $user->headline = $request->heading;
        $user->gender = $request->gender;

        $user->save(); // حفظ المعلومات في قاعدة البيانات

        notyf()->success('Updated Successfully'); // رسالة نجاح التحديث

        return redirect()->back();
    } // تحديث معلومات المستخدم

    function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $user = Auth::user(); //استرجاع اليوزر الحالي
        $user->password = bcrypt($request->password);

        $user->save(); // حفظ المعلومات في قاعدة البيانات

        notyf()->success('Updated Successfully'); // رسالة نجاح التحديث

        return redirect()->back();
    } // تحديث الباسورد للمستخدم

    function updateSocial(SocialUpdateRequest $request): RedirectResponse
    {
        $user = Auth::user(); //استرجاع اليوزر الحالي
        $user->x = $request->x;
        $user->facebook = $request->facebook;
        $user->linkedin = $request->linkedin;
        $user->website = $request->website;

        $user->save(); // حفظ المعلومات في قاعدة البيانات

        notyf()->success('Updated Successfully'); // رسالة نجاح التحديث

        return redirect()->back();
    } // تحديث وسائل االتواصل الاجتماعي للمستخدم
}
