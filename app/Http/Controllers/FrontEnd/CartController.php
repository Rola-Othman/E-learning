<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * عرض صفحة السلة
     * Show cart page
     * @return View
     */
    function index(): View
    {
        // لاني بحاجة لمعلومات الكورس فقط استخدمت with, وماسويت لليوزر لاني ما احتاج معلوماته
        $carts = Cart::with(['course'])->where(['user_id' =>  Auth::id()])->paginate();
        return view('frontend.pages.cart', compact('carts'));
    }

    /**
     * اضافة الدورة الى السلة
     * Add course to cart
     * @param int $course_id
     * @return Response
     */
    function addToCart(int $course_id): Response
    {
        $userId = Auth::guard('web')->user()->id;
        if (!Auth::guard('web')->check()) {
            return response(['message' => 'Please login first'], 401);
        }

        if (user()->enrollments()->where('course_id', $course_id)->exists()) {
            return response(['message' => 'Already Enrolled'], 401);
        }
        if (Cart::where(['course_id' => $course_id, 'user_id' => $userId])->exists()) {
            return response(['message' => 'Already Added'], 401);
        }
        if (user()?->role=='instructor') {
            return response(['message' => 'Please use a user account for add to cart'], 401);
        }

        $course = Course::findOrFail($course_id);
        $cart = new Cart();
        $cart->user_id = $userId;
        $cart->course_id = $course->id;
        $cart->save();
        $cart_count = cartCount();
        return response(['message' => 'Added to cart successfully', 'cart_count' => $cart_count], 200);
    }

    /**
     * حذف الدورة من السلة
     * Remove course from cart
     * @param int $course_id
     * @return RedirectResponse
     */
    function removeFromCart(int $cart_id): RedirectResponse
    {
        $cart = Cart::where(['id' => $cart_id, 'user_id' => Auth::id()])->firstOrFail();
        $cart->delete();
        notyf()->success('Removed successfully');
        return redirect()->back();
    }
}
