<?php
use App\Http\Controllers\FrontEndAuth\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FrontEndAuth\Auth\ConfirmablePasswordController;
use App\Http\Controllers\FrontEndAuth\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\FrontEndAuth\Auth\EmailVerificationPromptController;
use App\Http\Controllers\FrontEndAuth\Auth\NewPasswordController;
use App\Http\Controllers\FrontEndAuth\Auth\PasswordController;
use App\Http\Controllers\FrontEndAuth\Auth\PasswordResetLinkController;
use App\Http\Controllers\FrontEndAuth\Auth\RegisteredUserController;
use App\Http\Controllers\FrontEndAuth\Auth\VerifyEmailController;

use Illuminate\Support\Facades\Route;

// روابط تلقائية من breeze
Route::middleware('guest:web')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register'); // عرض صفحة التسجيل

     Route::post('register', [RegisteredUserController::class, 'store']);// تخزين بيانات التسجيل

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login'); // عرض صفحة تسجيل الدخول

    Route::post('login', [AuthenticatedSessionController::class, 'store']);//التحقق من اليوزر 

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request'); // عرض صفحة استعادة كلمة المرور

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');// ارسال رابط استعادة كلمة المرور

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');// عرض صفحة استعادة كلمة المرور

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');// تخزين كلمة المرور الجديدة
});

Route::middleware('auth:web')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout'); // تسجيل الخروج
});// انشاء مجموعة من الروابط
