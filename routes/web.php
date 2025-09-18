<?php

use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\FrontEnd\CartController;
use App\Http\Controllers\FrontEnd\CheckoutController;
use App\Http\Controllers\FrontEnd\CourseContentController;
use App\Http\Controllers\FrontEnd\CourseController;
use App\Http\Controllers\FrontEnd\CoursePageController;
use App\Http\Controllers\FrontEnd\EnrolledCourseController;
use App\Http\Controllers\FrontEnd\FrontendConcactController;
use App\Http\Controllers\FrontEnd\FrontendController;
use App\Http\Controllers\FrontEnd\HeroController;
use App\Http\Controllers\FrontEnd\InstructorDashboardController;
use App\Http\Controllers\FrontEnd\OrderController;
use App\Http\Controllers\FrontEnd\PaymentController;
use App\Http\Controllers\FrontEnd\ProfileController;
use App\Http\Controllers\FrontEnd\StudentDashboardController;
use App\Http\Controllers\Frontend\StudentOrderController;
use App\Http\Controllers\FrontEnd\WithdrawController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/courses', [CoursePageController::class, 'index'])->name('courses.index'); // عرض صفحة الكورسات للزوار | Show courses page for visitors
Route::get('/Mycourses/{slug}', [CoursePageController::class, 'show'])->name('courses.show'); // عرض صفحة تفاصيل الكورسات للزوار | Show courses details page for visitors

/**Cart routes */
Route::get('/cart', [CartController::class, 'index'])->name('cart.index')->middleware('auth'); // عرض صفحة السلة | Show cart page
Route::post('/add-to-cart/{course}', [CartController::class, 'addToCart'])->name('add-to-cart')->middleware('auth'); // اضافة الدورة الى السلة| Add course to cart
Route::get('/remove-from-cart/{id}', [CartController::class, 'removeFromCart'])->name('remove-from-cart')->middleware('auth'); // حذف الدورة من السلة| Remove course from cart

//** Payment Routes */
Route::get('checkout', CheckoutController::class)->name('checkout.index'); // عرض صفحة الدفع | Show checkout page
Route::get('/paypal/payment', [PaymentController::class, 'payWithPaypal'])->name('paypal.payment'); // الدفع عن طريق باي بال | Pay with PayPal
Route::get('/paypal/success', [PaymentController::class, 'paypalSuccess'])->name('paypal.success'); // نجاح الدفع عن طريق باي بال | PayPal payment success
Route::get('/paypal/cancel', [PaymentController::class, 'paypalCancel'])->name('paypal.cancel'); // الغاء الدفع عن طريق باي بال | PayPal payment cancel
/**Stripe Routes */
Route::get('/stripe/payment', [PaymentController::class, 'payWithStripe'])->name('stripe.payment'); // الدفع عن طريق سترايب | Pay with stripe
Route::get('/stripe/success', [PaymentController::class, 'stripeSuccess'])->name('stripe.success'); // نجاح الدفع عن طريق سترايب | stripe payment success
Route::get('/stripe/cancel', [PaymentController::class, 'stripeCancel'])->name('stripe.cancel'); // الغاء الدفع عن طريق سترايب | stripe payment cancel


Route::get('/order/success', [PaymentController::class, 'orderSuccess'])->name('order.success'); //عرض صفحة نجاح الدفع|  Order success page
Route::get('/order/failed', [PaymentController::class, 'orderFailed'])->name('order.failed'); //عرض صفحة فشل الدفع|  Order failed page
/** NewsLetter Routes */
Route::post('/newsletter-subscribe', [FrontendController::class, 'subscribe'])->name('newsletter.subscribe'); // الاشتراك في النشرة البريدية | Subscribe to newsletter
/** About Routes */
Route::get('/about', [FrontendController::class, 'about'])->name('about.index'); // عرض صفحة من نحن | Show about page
/**Contact Routes */
Route::get('contact', [FrontendConcactController::class, 'index'])->name('contact.index'); // عرض صفحة اتصل بنا | Show contact page
Route::post('contact', [FrontendConcactController::class, 'sendMail'])->name('send.contact'); // ارسال الرسالة التواصل | Send mail
/** Review Routes */
Route::post('review', [CoursePageController::class, 'storeReview'])->name('review.store'); // تخزين المراجعات | Store Reviews
/** Custom page Routes */
Route::get('pages/{slug}', [FrontendController::class, 'customPage'])->name('custom-page');
/** blog page Routes */
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/comment/{id}', [BlogController::class, 'storeComment'])->name('blog.comment.store');
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');// تم انشاء هذه الروابط تلقائيا من بريز لارافل


// Route::get('/admin/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth:admin', 'verified'])->name('admin.dashboard'); // تم انشاء هذه الروابط تلقائيا من بريز لارافل
// تمرير اسم الجارد


/**
 * -------------------------------------------------
 * Student Routes
 * -------------------------------------------------
 */
Route::group(['middleware' => ['auth:web', 'verified', 'check_role:student'], 'prefix' => 'student', 'as' => 'student.'], function () {
  Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
  Route::get('/become-instructor', [StudentDashboardController::class, 'becomeInstructor'])->name('become-instructor');
  Route::post('/become-instructor/{user}', [StudentDashboardController::class, 'becomeInstructorUpdate'])->name('become-instructor.update');
  /** Profile Routes */
  Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index'); // عرض صفحة البروفايل
  Route::post('/profile/update', [ProfileController::class, 'profileUpdate'])->name('profile.update'); // تحديث البيانات الاساسية في البروفايل
  Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password'); // تحديث كلمة المرور
  Route::post('/profile/update-social', [ProfileController::class, 'updateSocial'])->name('profile.update-social'); // تحديث بيانات السوشيال ميديا

  /** Enroll Courses Routes */
  Route::get('/enrolled-courses', [EnrolledCourseController::class, 'index'])->name('enrolled-courses.index'); // عرض صفحة  الكورسات التي تم شرائها
  Route::get('/course-player/{slug}', [EnrolledCourseController::class, 'playerIndex'])->name('course-player.index'); // استعراض تفاصيل الكورس 
  Route::get('/get-lesson-content', [EnrolledCourseController::class, 'getLessonContent'])->name('get-lesson-content'); // استعراض تفاصيل الكورس 
  Route::post('/update-watch-history', [EnrolledCourseController::class, 'updateWatchHistory'])->name('update-watch-history'); // تحديث سجل المشاهدة للطالب
  Route::post('/update-lesson-completion', [EnrolledCourseController::class, 'updateLessonCompletion'])->name('update-lesson-completion'); // تحديث دروس الطالب التي كملها
  Route::get('/file-download/{id}', [EnrolledCourseController::class, 'fileDownload'])->name('file-download'); //تحميل ملف الدرس
  /** Certificate routes */
  Route::get('/certificate/{course}/download', [CertificateController::class, 'download'])->name('certificate.download'); //تحميل الشهادة
  /**Reviews Route */
  Route::get('/reviews', [StudentDashboardController::class, 'review'])->name('reviews.index'); // عرض المراجعات
  Route::delete('/reviews/{id}', [StudentDashboardController::class, 'reviewDestroy'])->name('reviews.destroy'); // عرض المراجعات
  /**Student Order routes */
  Route::get('orders', [StudentOrderController::class, 'index'])->name('orders.index');
  Route::get('orders/{order}', [StudentOrderController::class, 'show'])->name('orders.show');
});
/**
 *  -------------------------------------------------
 * Instructor Routes
 * -------------------------------------------------
 */
Route::group(['middleware' => ['auth:web', 'verified', 'check_role:instructor'], 'prefix' => 'instructor', 'as' => 'instructor.'], function () {
  Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');
  /** Profile Routes */
  Route::get('/profile', [ProfileController::class, 'instructorIndex'])->name('profile.index'); // عرض صفحة البروفايل
  Route::post('/profile/update', [ProfileController::class, 'profileUpdate'])->name('profile.update');  // تحديث البيانات الاساسية في البروفايل
  Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password'); // تحديث كلمة المرور
  Route::post('/profile/update-social', [ProfileController::class, 'updateSocial'])->name('profile.update-social'); // تحديث بيانات السوشيال ميديا
  Route::post('profile/update-gateway-info', [ProfileController::class, 'updateGatewayInfo'])->name('profile.update-gateway-info');

  /** Course Routes */
  Route::get('/courses', [CourseController::class, 'index'])->name('courses.index'); // عرض صفحة الدروات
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

  /** Orders Routes */
  Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); // عرض صفحة الطلبات
  /** Withdraw Routes */
  Route::get('/withdraws', [WithdrawController::class, 'index'])->name('withdraw.index'); // عرض صفحة السحب
  Route::get('/withdraws/request-payout', [WithdrawController::class, 'requestPayoutIndex'])->name('withdraw.request-payout.index'); // عرض صفحة طلب سحب المبلغ
  Route::post('/withdraws/request-payout', [WithdrawController::class, 'requestPayout'])->name('withdraw.request-payout.create'); // عرض صفحة طلب سحب المبلغ


});

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// }); // تم انشاء هذه الروابط تلقائيا من بريز لارافل

require __DIR__ . '/auth.php'; // تم انشاء هذه الملف تلقائيا من بريز لارافل وهو يحتوي ع مجموعة من الرواتات

require __DIR__ . '/admin.php'; // تم انشائه لتحديد الروابط للادمين
