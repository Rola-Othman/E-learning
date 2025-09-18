<?php

use App\Http\Controllers\Admin\AboutUsSectionController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Admin\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Admin\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\Auth\VerifyEmailController;
use App\Http\Controllers\Admin\BecomeInstructorSectionController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BrandSectionController;
use App\Http\Controllers\Admin\CertificateBuilderController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContactSettingController;
use App\Http\Controllers\Admin\CourseCategoryController;
use App\Http\Controllers\Admin\CourseContentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseLanguageController;
use App\Http\Controllers\Admin\CourseLevelsController;
use App\Http\Controllers\Admin\CourseSubCategoryController;
use App\Http\Controllers\Admin\CustomPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DatabaseClearController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\FeaturedInstructorController;
use App\Http\Controllers\Admin\FooterColumnOneController;
use App\Http\Controllers\Admin\FooterColumnTwoController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\InstructorRequestController;
use App\Http\Controllers\Admin\LatestCoursesSectionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\PayoutGatewayController;
use App\Http\Controllers\Admin\ProfileUpdateController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\VideoSectionController;
use App\Http\Controllers\Admin\WithdrawRequestController;
use App\Http\Controllers\FrontEnd\HeroController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TopBarController;
use App\Http\Controllers\CounterController;
use Illuminate\Support\Facades\Route;
//'middleware'=> 'guest:admin' عشان اذا اليوزر مسوي لوجين امنعه انه يروح لصفحة اللوجين مرة ثانية 

// الروابط الخاصة بالادمن
Route::group(['middleware' => 'guest:admin', 'prefix' => 'admin', 'as' => 'admin.'], function () {
    // Route::get('register', [RegisteredUserController::class, 'create'])
    //     ->name('register');

    // Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login'); // عرض صفحة تسجيل الدخول

    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store'); // تنفيذ عملية تسجيل الدخول

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request'); // عرض صفحة استعادة كلمة المرور

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email'); // تنفيذ عملية إرسال رابط استعادة كلمة المرور

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset'); // عرض صفحة إعادة تعيين كلمة المرور

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store'); // تنفيذ عملية إعادة تعيين كلمة المرور
});

Route::group(['middleware' => 'auth:admin', 'prefix' => 'admin', 'as' => 'admin.'], function () {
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

    Route::post('logout', [AuthenticatedSessionController::class, 'logout'])
        ->name('logout'); // تنفيذ عملية تسجيل الخروج

    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // profile routes
    Route::get('profile', [ProfileUpdateController::class, 'index'])
        ->name('profile.index');

    Route::post('profile', [ProfileUpdateController::class, 'profileUpdate'])
        ->name('profile.update');
    Route::post('update-password', [ProfileUpdateController::class, 'updatePassword'])->name('password.update');

    /** Instructor Requests Route */
    Route::get('instructor-doc-download/{user}', [InstructorRequestController::class, 'download'])
        ->name('instructor-doc-download'); // تحميل مرفقات المدرب
    Route::resource('instructor-request', InstructorRequestController::class);  // عرض الطلبات للمدربين

    /** Course Languages Routes */
    Route::resource('course-language', CourseLanguageController::class); // عرض اللغات الخاصة بالدورات

    /** Course Levels Routes */
    Route::resource('course-level', CourseLevelsController::class); // عرض المستويات الخاصة بالدورات

    /** Course Categories Routes */
    Route::resource('course-categories', CourseCategoryController::class); // عرض الفئات الخاصة بالدورات

    /** Course SUB Categories Routes */
    Route::get('/{course_category}/sub-categories', [CourseSubCategoryController::class, 'index'])->name('course-sub-categories.index'); // عرض الفئات الفرعية الخاصة بالدورات
    Route::get('/{course_category}/sub-categories/create', [CourseSubCategoryController::class, 'create'])->name('course-sub-categories.create'); // عرض فورم الاضافة للفئات الفرعية
    Route::post('/{course_category}/sub-categories', [CourseSubCategoryController::class, 'store'])->name('course-sub-categories.store'); // حفظ الفئة الفرعية الجديدة
    Route::get('/{course_category}/sub-categories/{course_sub_category}/edit', [CourseSubCategoryController::class, 'edit'])->name('course-sub-categories.edit'); // عرض فورم التعديل للفئات الفرعية
    Route::put('/{course_category}/sub-categories/{course_sub_category}', [CourseSubCategoryController::class, 'update'])->name('course-sub-categories.update'); //حفظ التعديل للفئة الفرعية
    Route::delete('/{course_category}/sub-categories/{course_sub_category}', [CourseSubCategoryController::class, 'destroy'])->name('course-sub-categories.destroy'); //حفظ التعديل للفئة الفرعية

    // Course Modules Routes
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index'); // عرض صفحة الدروات
    Route::put('/courses/{course}/update-approval', [CourseController::class, 'updateApproval'])->name('courses.update-approval'); // تغيير حالة الموافقة للدورة
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create'); // عرض فورم الاضافة للدورات
    Route::post('/courses/create', [CourseController::class, 'storeBasicInfo'])->name('courses.store-basic-info'); //حفظ البيانات الأساسية
    Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit'); //عرض ثاني تاب وهي مور انفو
    Route::post('/courses/update', [CourseController::class, 'update'])->name('courses.update');

    Route::get('/course-content/{course}/create-chapter', [CourseContentController::class, 'createChapterModal'])->name('course-content.create-chapter'); // عرض مودال اضافة شابتر جديد
    Route::post('/course-content/{course}/create-chapter', [CourseContentController::class, 'storeChapter'])->name('course-content.store-chapter'); // حفظ الشابتر الجديد
    Route::get('/course-content/{chapter}/edit-chapter', [CourseContentController::class, 'editChapterModal'])->name('course-content.edit-chapter'); // عرض مودال للتعديل
    Route::post('/course-content/{chapter}/edit-chapter', [CourseContentController::class, 'updateChapter'])->name('course-content.update-chapter'); // حفظ التغييرات ع الشابتر
    Route::delete('/course-content/{chapter}/chapter', [CourseContentController::class, 'destroyChapter'])->name('course-content.destroy-chapter'); // حذف الشابتر

    Route::get('/course-content/create-lesson', [CourseContentController::class, 'createLesson'])->name('course-content.create-lesson'); // عرض مودال اضافة درس جديد 
    Route::post('/course-content/create-lesson', [CourseContentController::class, 'storeLesson'])->name('course-content.store-lesson'); // حفظ درس
    Route::get('/course-content/edit-lesson', [CourseContentController::class, 'editLesson'])->name('course-content.edit-lesson'); // تعديل درس
    Route::post('/course-content/{id}/update-lesson', [CourseContentController::class, 'updateLesson'])->name('course-content.update-lesson'); // حفظ التغييرات ع الدرس
    Route::delete('/course-content/{id}/lesson', [CourseContentController::class, 'destroyLesson'])->name('course-content.destroy-lesson'); // حذف الدرس
    Route::post('/course-chapter/{chapter}/sort-lesson', [CourseContentController::class, 'sortLesson'])->name('course-chapter.sort-lesson'); // تغيير ترتيب الدروس
    Route::get('/course-content/{course}/sort-chapter', [CourseContentController::class, 'sortChapter'])->name('course-content.sort-chapter'); //تغيير ترتيب الشابتر
    Route::post('/course-content/{course}/sort-chapter', [CourseContentController::class, 'updatesortChapter'])->name('course-chapter.update-sort-lesson'); //حفظ تغيير الترتيب للشابترات
    /** Payment Setting Routes */
    Route::get('/payment-setting', [PaymentSettingController::class, 'index'])->name('payment-setting.index'); // عرض صفحة اعدادات الدفع
    Route::post('/paypal-setting', [PaymentSettingController::class, 'paypalSetting'])->name('paypal-setting.update'); // حفظ اعدادات بايبال
    Route::post('/stripe-setting', [PaymentSettingController::class, 'stripeSetting'])->name('stripe-setting.update'); // حفظ اعدادات سترايب
    /** Order Routes */
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); // عرض صفحة الطلبات
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show'); // عرض صفحة تفاصيل الطلب

    /** Site Setting Routes */
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index'); // عرض صفحة الاعدادات العامة
    Route::post('/general-setting', [SettingController::class, 'updateGeneralSetting'])->name('general-setting.update'); // حفظ اعدادات العامة
    Route::get('/commission-settings', [SettingController::class, 'commissionSettingIndex'])->name('commission-settings.index'); // عرض صفحة  العمولات
    Route::post('/commission-setting', [SettingController::class, 'updateCommissionSetting'])->name('commission-setting.update'); // حفظ العمولات
    Route::get('/smtp-settings', [SettingController::class, 'smtpSetting'])->name('smtp-settings.index'); // عرض صفحة  اعدادت smtp
    Route::post('/smtp-settings', [SettingController::class, 'updateSmtpSetting'])->name('smtp-settings.update'); // تحديث معلومات اعدادت smtp
    Route::get('/logo-settings', [SettingController::class, 'LogoSettingIndex'])->name('logo-settings.index'); // عرض صفحة  اعدادت smtp
    Route::post('/logo-settings', [SettingController::class, 'updateLogoSetting'])->name('logo-settings.update'); // تحديث معلومات اعدادت smtp

    //** Payout gateway routes */
    Route::resource('payout-gateway', PayoutGatewayController::class);
    /** Wirhdraw Requests Routes */
    Route::get('/withdraw-requests', [WithdrawRequestController::class, 'index'])->name('withdraw-request.index'); // عرض صفحة الموافقة ع طلبات السحب للمدربين
    Route::get('/withdraw-requests/{withdraw}/details', [WithdrawRequestController::class, 'show'])->name('withdraw-request.show'); // عرض صفحة تفاصيل طلب السحب للمدرب
    Route::post('/withdraw-requests/{withdraw}/status', [WithdrawRequestController::class, 'updateStatus'])->name('withdraw-request.status.update'); // تحديث الحالة لطلب السحب
    /** Certificate Builder Routes*/
    Route::get('/certificate-builder', [CertificateBuilderController::class, 'index'])->name('certificate-builder.index'); // عرض صفحة الشهادات 
    Route::post('/certificate-builder', [CertificateBuilderController::class, 'update'])->name('certificate-builder.update'); // حفظ الشهادات
    Route::post('/certificate-item', [CertificateBuilderController::class, 'itemUpdate'])->name('certificate-item.update'); // حفظ الشهادات
    /** Hero routes */
    Route::resource('hero', HeroController::class); // عرض صفحة الهيرو | Show hero page
    /** Feature Routes */
    Route::resource('feature', FeatureController::class); // عرض صفحة الفيتشرز | Show feature page
    /** About Us Routes */
    Route::resource('about-section', AboutUsSectionController::class); // عرض صفحة الابوت يز | Show about us section page
    /** Latest Courses Routes */
    Route::resource('latest-courses-section', LatestCoursesSectionController::class); // عرض صفحة اضافة اخر الدورات | Show latest courses section page
    /** Become instructor routes */
    Route::resource('become-instructor-section', BecomeInstructorSectionController::class); // عرض صفحة اضافة قسم انضم كمدرب | Show become instructor section page
    /** Video instructor routes */
    Route::resource('video-section', VideoSectionController::class); // عرض صفحة اضافة قسم الفيديو | Show video section page
    /** Brand routes */
    Route::resource('brand-section', BrandSectionController::class); // عرض صفحة اضافة قسم البراند | Show brand section page
    /** Featured Instructor routes */
    Route::get('get-instructors-courses/{id}', [FeaturedInstructorController::class, 'getInstructorsCourses'])->name('get-instructors-courses'); // جلب المدربين 
    Route::resource('featured-instructor-section', FeaturedInstructorController::class);  // عرض صفحة اضافة قسم المدرب المميز | Show featured instructor section page
    /** testimonial routes */
    Route::resource('testimonial-section', TestimonialController::class); // عرض صفحة اضافة قسم testimonial | Show testimonial section page
    /** counter routes */
    Route::resource('counter-section', CounterController::class);  // عرض صفحة اضافة قسم الكونتر | Show counter section page
    /** Contact routes */
    Route::resource('contact', ContactController::class);  // عرض اضافة معلومات لصفحة اتصل بنا | Show the contact page
    /** Contact Setting routes */
    Route::resource('contact-setting', ContactSettingController::class); // عرض اضافة اعدادت اتصل بنا | Show the contact setting page 
    /** Course Reviews routes */
    Route::resource('reviwes', ReviewController::class); // عرض المراجعات والموافقة عليها | Display Reviews and approved it
    /** top bar routes */
    Route::resource('top-bar', TopBarController::class);
    /** footer routes */
    Route::resource('footer', FooterController::class);
    /** social links routes */
    Route::resource('social-link', SocialLinkController::class);
    /** footer-column-one routes */
    Route::resource('footer-column-one', FooterColumnOneController::class);
    /** footer-column-two routes */
    Route::resource('footer-column-two', FooterColumnTwoController::class);
    /**  CustomPage routes */
    Route::resource('custom-page', CustomPageController::class);
    /**  Blog Category routes */
    Route::resource('blog-categories', BlogCategoryController::class);
    /**  Blog routes */
    Route::resource('blogs', BlogController::class);
    /**  DataBase Clear routes */
    Route::get('/database-clear', [DatabaseClearController::class, 'index'])->name('database-clear.index');
    Route::delete('/database-clear', [DatabaseClearController::class, 'destroy'])->name('database-clear.destroy');
    /** laravel file manager routes */
    Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth:admin']], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });
}); // انشاء مجموعة من الروابط
//footer-column-one