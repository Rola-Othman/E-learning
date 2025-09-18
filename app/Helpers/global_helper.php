<?php

//** Convert Min to Hour | تحويل الدقيقة الى ساعة  */

use App\Models\Cart;


if (!function_exists('ConvertMinutesToHours')) {
    function ConvertMinutesToHours(int $min): string
    {
        $hour = floor($min / 60); // حساب الساعات
        $minutes = $min % 60; // حساب الدقائق المتبقية 
        return sprintf("%dh %02dm", $hour, $minutes); // تنسيق النتيجة على شكل ساعة:دقيقة
    }
}

if (!function_exists('user')) {
    function user()
    {
        return auth('web')->user();
    }
}


if (!function_exists('adminUser')) {
    function adminUser()
    {
        return auth('admin')->user();
    }
}
/** calculate cart total */
if (!function_exists('cartTotal')) {
    function cartTotalold()
    {
        $total = 0;
        $cart = Cart::where('user_id', user()->id)->get();
        foreach ($cart as $item) {
            if ($item->course->discount > 0) {
                $total += $item->course->discount;
            } else {
                $total += $item->course->price;
            }
        }
        return $total;
    }

    function cartTotal()
    {
        return Cart::with('course')
            ->where('user_id', user()->id)
            ->get()
            ->map(function ($item) {
                return $item->course->discount > 0
                    ? $item->course->calacPriceDiscount()
                    : $item->course->price;
            })
            ->sum();
    }
}

/** calculate cart total */
if (!function_exists('cartCount')) {
    function cartCount()
    {
        return Cart::where('user_id', user()?->id)->count();
    }
}

/** calculate Commissions */
if (!function_exists('calculateCommission')) {
    function calculateCommission($amount, $commission)
    {
        return $amount == 0 ? 0 : ($amount * $commission) / 100;
    }
}

/** Sidebar Item Active */
if (!function_exists('sidebarItemActive')) {
    function sidebarItemActive(array $routes)
    {
        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return 'active';
            }
        }
    }
}
