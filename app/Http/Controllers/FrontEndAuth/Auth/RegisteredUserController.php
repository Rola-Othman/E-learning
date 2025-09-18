<?php

namespace App\Http\Controllers\FrontEndAuth\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\FileUpload;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    use FileUpload; // استدعاء التريت الخاص برفع الملفات
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        if($request->type==="student"){ //  التحقق من نوع اليوزر واذا كان طالبا ستكون الحالة الموافقة بشكل مباشر تمت الموافقة
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student', // تعيين نوع اليوزر
                'approve_status' => 'approved', // تعيين حالة الموافقة
            ]);
        }
        else if($request->type ==="instructor"){ 
            $request->validate([
                'document' => ['required', 'mimes:pdf,doc,docx,jpg,png', 'max:12000']
            ]);
            $filePath = $this->uploadFile($request->file('document')); // رفع الملف
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student', // في حال تمت الموافقة راح يصير مدرب
                'approve_status' => 'pending', // في حال تمت الموافقة راح تتغير الحالة تمت الموافقة
                'document' => $filePath, // مسار الملف
            ]);
        }
        else{
            return abort(404); // في حالة عدم تطابق نوع اليوزر
        }
        

        event(new Registered($user));

        Auth::login($user);

        //توجيه اليوزر إلى الصفحة المناسبة بناءً على نوعه
        if($request->user()->role==='student'){ // التحقق من نوع اليوزر
            return redirect()->intended(route('student.dashboard', absolute: false));
        }
        else if($request->user()->role==='instructor'){ // التحقق من نوع اليوزر
            return redirect()->intended(route('instructor.dashboard', absolute: false));
        }else{
            return abort(404); // في حالة عدم تطابق نوع اليوزر
        }

        // توجيه اليوزر إلى الصفحة المناسبة بناءً على نوعه
        // if ($user->role === 'student') { // التحقق من نوع اليوزر
        //     return redirect()->intended(route('student.dashboard', absolute: false));
        // } else if ($user->role === 'instructor') { // التحقق من نوع اليوزر
        //     return redirect()->intended(route('instructor.dashboard', absolute: false));
        // }

       // return abort(404); // في حالة عدم تطابق نوع اليوزر
        //return redirect(route('dashboard', absolute: false));
    }
}
