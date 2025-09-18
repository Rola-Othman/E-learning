<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Handle the incoming request.
     * عرض صفحة الدفع
     * Display the checkout page.
     * @param Request  $request
     * @return View
     */
    public function __invoke(Request $request)
    {
        return view('frontend.pages.checkout-page');
    }
}
