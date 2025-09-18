<?php

namespace App\Http\Controllers\FrontEndAuth\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
       // توجيه اليوزر الى الصفحة المناسبة حسب نوعه
        if($request->user()->role==='student'){ // التحقق من نوع اليوزر
            return redirect()->intended(route('student.dashboard', absolute: false));
        }
        else if($request->user()->role==='instructor'){ // التحقق من نوع اليوزر
            return redirect()->intended(route('instructor.dashboard', absolute: false));
        }
        return abort(404); // في حالة عدم تطابق نوع اليوزر
    }// التحقق من تسجيل الدخول وتوجيه اليوزر الى صفحة معينة

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        // if (Auth::guard('admin')->check()) {
        //     Log::info('Admin is still logged in');
        // }
    
        // if (Auth::guard('web')->check()) {
        //     Log::info('User is still logged in');
        // }
        return redirect('/');
    }//تسجيل الخروج وتوجيه اليوزر الى صفحة معينة
}
