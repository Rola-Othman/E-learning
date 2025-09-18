<?php

namespace App\Http\Controllers\Admin\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('admin.auth.login');
    }// عرض صفحة الدخول للادمين


    /**
     * Handle an incoming authentication request.
     */
    public function store(AdminLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
    
        return redirect()->intended(route('admin.dashboard', absolute: false));
    } // التحقق من تسجيل الدخول وتوجيه اليوزر الى صفحة معينة

    /**
     * Destroy an authenticated session.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            Log::info('Admin is still logged in');
        }
    
        if (Auth::guard('web')->check()) {
            Log::info('User is still logged in');
        }

        Auth::guard('admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
      
        return redirect('/');
    } // تسجيل الخروج وتوجيه اليوزر الى صفحة معينة
}
