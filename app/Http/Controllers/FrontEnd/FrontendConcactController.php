<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Models\Contact;
use App\Models\ContactSetting;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FrontendConcactController extends Controller
{
    /** عرض الفروند اند - اتصل بنا */
    function index(): View
    {
        $contactCards = Contact::where('status', 1)->get();
        $contactSetting = ContactSetting::first();
        return view('frontend.pages.contact', compact('contactCards', 'contactSetting'));
    }

    /** ارسال البريد عن طريق اتصل بنا */
    function sendMail(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        if (config('mail_queue.is_queue')) {
            Mail::to(config('settings.receiver_email'))->queue(new ContactMail(
                $request->name,
                $request->email,
                $request->subject,
                $request->message
            ));
        } else {
            Mail::to(config('settings.receiver_email'))->send(new ContactMail(
                $request->name,
                $request->email,
                $request->subject,
                $request->message
            )); // ارسال الايميل بدون الكيو
        }
        return redirect()->back()->with('success', 'Sent Successfully');
    }
}
